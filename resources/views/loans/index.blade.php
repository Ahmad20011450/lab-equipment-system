@extends('layouts.app')

@section('title', 'الإعارات')

@section('content')
    <form class="inputs" method="POST"
        action="{{ $editing ? route('loans.update', $editing) : route('loans.store') }}">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <select name="device_id" aria-label="الجهاز" required>
            <option value="">اختر الجهاز</option>
            @foreach ($devices as $device)
                <option value="{{ $device->id }}" @selected(old('device_id', $editing?->device_id) == $device->id)>
                    {{ $device->name }} ({{ $device->status }})
                </option>
            @endforeach
        </select>

        <div class="price">
            <input type="text" name="borrower_name" placeholder="اسم المستعير"
                value="{{ old('borrower_name', $editing?->borrower_name) }}" required>
            <input type="text" name="student_id" placeholder="الرقم الجامعي"
                value="{{ old('student_id', $editing?->student_id) }}" required>
            <label>تاريخ الإعارة
                <input type="date" name="loan_date"
                    value="{{ old('loan_date', $editing?->loan_date->format('Y-m-d')) }}" required>
            </label>
            <label>تاريخ الإرجاع
                <input type="date" name="due_date"
                    value="{{ old('due_date', $editing?->due_date->format('Y-m-d')) }}" required>
            </label>
        </div>

        <input type="number" name="quantity" placeholder="الكمية" min="1"
            value="{{ old('quantity', $editing?->quantity) }}" required>
        <button type="submit">{{ $editing ? 'حفظ التعديل' : 'حفظ' }}</button>
    </form>

    <form class="searchblock" method="GET" action="{{ route('loans.index') }}">
        <input type="text" name="q" value="{{ $search }}"
            placeholder="اسم الجهاز، أو تاريخ الإرجاع مثل 2026-11-30">
        <div class="btnsearch">
            <button type="submit" name="by" value="device">بحث باسم الجهاز</button>
            <button type="submit" name="by" value="date">بحث بتاريخ الإرجاع</button>
        </div>
    </form>

    @if ($count > 0)
        <form id="deleteAll" method="POST" action="{{ route('loans.destroyAll') }}"
            onsubmit="return confirm('هل تريد حذف كل الإعارات؟')">
            @csrf
            @method('DELETE')
            <button type="submit">حذف الكل ({{ $count }})</button>
        </form>
    @endif

    <table>
        <thead>
            <tr>
                <th>الرقم</th>
                <th>اسم الجهاز</th>
                <th>اسم المستعير</th>
                <th>الرقم الجامعي</th>
                <th>تاريخ الإعارة</th>
                <th>تاريخ الإرجاع</th>
                <th>الكمية</th>
                <th>الحالة</th>
                <th>إرجاع</th>
                <th>تعديل</th>
                <th>حذف</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($loans as $loan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $loan->device->name }}</td>
                    <td>{{ $loan->borrower_name }}</td>
                    <td>{{ $loan->student_id }}</td>
                    <td>{{ $loan->loan_date->format('Y-m-d') }}</td>
                    <td>{{ $loan->due_date->format('Y-m-d') }}</td>
                    <td>{{ $loan->quantity }}</td>
                    <td @class(['late' => $loan->status === 'متأخر'])>{{ $loan->status }}</td>
                    <td>
                        @if (! $loan->returned_at)
                            <form method="POST" action="{{ route('loans.return', $loan) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit">إرجاع</button>
                            </form>
                        @else
                            {{ $loan->returned_at->format('Y-m-d') }}
                        @endif
                    </td>
                    <td>
                        @if (! $loan->returned_at)
                            <button type="button" onclick="location.href='{{ route('loans.edit', $loan) }}'">تعديل</button>
                        @endif
                    </td>
                    <td>
                        <form method="POST" action="{{ route('loans.destroy', $loan) }}"
                            onsubmit="return confirm('هل تريد حذف هذا السجل؟')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">حذف</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="11">لا توجد نتائج</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
