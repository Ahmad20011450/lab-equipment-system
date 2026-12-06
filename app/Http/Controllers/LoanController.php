<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        return $this->page($request);
    }

    public function edit(Request $request, Loan $loan)
    {
        abort_if($loan->returned_at !== null, 403);

        return $this->page($request, $loan);
    }

    public function store(Request $request)
    {
        $this->save($request);

        return redirect()->route('loans.index')->with('success', 'تم حفظ الإعارة');
    }

    public function update(Request $request, Loan $loan)
    {
        abort_if($loan->returned_at !== null, 403);

        $this->save($request, $loan);

        return redirect()->route('loans.index')->with('success', 'تم حفظ التعديل');
    }

    public function giveBack(Loan $loan)
    {
        if ($loan->returned_at === null) {
            $loan->update(['returned_at' => today()]);
        }

        return back()->with('success', 'تم إرجاع الجهاز');
    }

    public function destroy(Loan $loan)
    {
        $loan->delete();

        return redirect()->route('loans.index')->with('success', 'تم حذف السجل');
    }

    public function destroyAll()
    {
        Loan::query()->delete();

        return redirect()->route('loans.index')->with('success', 'تم حذف كل الإعارات');
    }

    private function page(Request $request, ?Loan $editing = null)
    {
        $search = trim((string) $request->query('q'));
        $by = $request->query('by') === 'date' ? 'date' : 'device';

        $loans = Loan::with('device')
            ->when($search !== '', function ($query) use ($search, $by) {
                if ($by === 'date') {
                    $query->where('due_date', 'like', "%{$search}%");
                } else {
                    $query->whereHas('device', fn ($q) => $q->where('name', 'like', "%{$search}%"));
                }
            })
            ->orderBy('id')
            ->get();

        return view('loans.index', [
            'loans' => $loans,
            'devices' => Device::orderBy('name')->get(),
            'editing' => $editing,
            'search' => $search,
            'count' => Loan::count(),
        ]);
    }

    // إضافة إعارة جديدة أو تعديل إعارة موجودة
    private function save(Request $request, ?Loan $loan = null): void
    {
        $data = $request->validate([
            'device_id' => ['required', 'integer', 'exists:devices,id'],
            'borrower_name' => ['required', 'string', 'max:100'],
            'student_id' => ['required', 'string', 'max:50'],
            'quantity' => ['required', 'integer', 'min:1'],
            'loan_date' => ['required', 'date_format:Y-m-d'],
            'due_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:loan_date'],
        ], [
            'required' => 'حقل :attribute مطلوب',
            'integer' => ':attribute يجب أن يكون رقماً صحيحاً',
            'min' => ':attribute يجب ألا تقل عن :min',
            'max' => ':attribute أطول من المسموح',
            'exists' => 'الجهاز غير مسجل',
            'date_format' => ':attribute غير صحيح',
            'after_or_equal' => 'تاريخ الإرجاع قبل تاريخ الإعارة',
        ], [
            'device_id' => 'الجهاز',
            'borrower_name' => 'اسم المستعير',
            'student_id' => 'الرقم الجامعي',
            'quantity' => 'الكمية',
            'loan_date' => 'تاريخ الإعارة',
            'due_date' => 'تاريخ الإرجاع',
        ]);

        DB::transaction(function () use ($data, $loan) {
            // قفل سطر الجهاز حتى لا تُعار نفس القطعة مرتين بنفس اللحظة
            $device = Device::lockForUpdate()->findOrFail($data['device_id']);

            if ($device->status !== Device::OK) {
                throw ValidationException::withMessages([
                    'device_id' => "لا يمكن إعارة هذا الجهاز، حالته: {$device->status}",
                ]);
            }

            $available = $device->quantity - $device->loanedQuantity($loan?->id);

            if ($data['quantity'] > $available) {
                throw ValidationException::withMessages([
                    'quantity' => "الكمية المطلوبة غير متوفرة، المتاح: {$available}",
                ]);
            }

            $repeated = Loan::active()
                ->where('device_id', $device->id)
                ->where('student_id', $data['student_id'])
                ->whereDate('loan_date', $data['loan_date'])
                ->whereDate('due_date', $data['due_date'])
                ->when($loan, fn ($query) => $query->whereKeyNot($loan->id))
                ->exists();

            if ($repeated) {
                throw ValidationException::withMessages([
                    'student_id' => 'هذه الإعارة مسجلة من قبل، عدّل الكمية من زر تعديل',
                ]);
            }

            $loan ? $loan->update($data) : Loan::create($data);
        });
    }
}
