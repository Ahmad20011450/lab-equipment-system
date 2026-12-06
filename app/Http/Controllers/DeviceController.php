<?php

namespace App\Http\Controllers;

use App\Models\Device;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DeviceController extends Controller
{
    public function index()
    {
        return $this->page();
    }

    public function edit(Device $device)
    {
        return $this->page($device);
    }

    public function store(Request $request)
    {
        Device::create($this->validated($request));

        return redirect()->route('devices.index')->with('success', 'تمت إضافة الجهاز');
    }

    public function update(Request $request, Device $device)
    {
        $data = $this->validated($request, $device);

        DB::transaction(function () use ($device, $data) {
            $device = Device::lockForUpdate()->findOrFail($device->id);
            $loaned = $device->loanedQuantity();

            if ($data['quantity'] < $loaned || ($loaned > 0 && $data['status'] !== Device::OK)) {
                throw ValidationException::withMessages([
                    'quantity' => "لا يمكن التعديل، لأن من هذا الجهاز {$loaned} قطعة معارة",
                ]);
            }

            $device->update($data);
        });

        return redirect()->route('devices.index')->with('success', 'تم حفظ التعديل');
    }

    public function destroy(Device $device)
    {
        if ($device->loans()->exists()) {
            return back()->withErrors(['device' => 'لا يمكن حذف جهاز له سجلات إعارة']);
        }

        $device->delete();

        return redirect()->route('devices.index')->with('success', 'تم حذف الجهاز');
    }

    private function page(?Device $editing = null)
    {
        return view('devices.index', [
            'devices' => Device::orderBy('id')->get(),
            'editing' => $editing,
        ]);
    }

    private function validated(Request $request, ?Device $device = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('devices')->ignore($device?->id)],
            'name' => ['required', 'string', 'max:100', Rule::unique('devices')->ignore($device?->id)],
            'category' => ['nullable', 'string', 'max:100'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100000'],
            'status' => ['required', Rule::in(Device::STATUSES)],
            'place' => ['nullable', 'string', 'max:100'],
        ], [
            'required' => 'حقل :attribute مطلوب',
            'unique' => ':attribute موجود من قبل',
            'integer' => ':attribute يجب أن يكون رقماً صحيحاً',
            'min' => ':attribute يجب ألا يقل عن :min',
            'max' => ':attribute أكبر من الحد المسموح',
            'in' => ':attribute غير صحيحة',
        ], [
            'code' => 'رمز الجهاز',
            'name' => 'اسم الجهاز',
            'category' => 'الفئة',
            'quantity' => 'الكمية',
            'status' => 'الحالة',
            'place' => 'المكان',
        ]);
    }
}
