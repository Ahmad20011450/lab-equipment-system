@extends('layouts.app')

@section('title', 'المعدات')

@section('content')
    <form class="inputs" method="POST"
        action="{{ $editing ? route('devices.update', $editing) : route('devices.store') }}">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <input type="text" name="code" placeholder="رمز الجهاز" value="{{ old('code', $editing?->code) }}" required>
        <input type="text" name="name" placeholder="اسم الجهاز" value="{{ old('name', $editing?->name) }}" required>
        <input type="text" name="category" placeholder="الفئة" value="{{ old('category', $editing?->category) }}">
        <input type="number" name="quantity" placeholder="الكمية" min="1"
            value="{{ old('quantity', $editing?->quantity) }}" required>
        <select name="status" aria-label="حالة الجهاز">
            @foreach (\App\Models\Device::STATUSES as $status)
                <option value="{{ $status }}" @selected(old('status', $editing?->status) === $status)>{{ $status }}</option>
            @endforeach
        </select>
        <input type="text" name="place" placeholder="المكان" value="{{ old('place', $editing?->place) }}">
        <button type="submit">{{ $editing ? 'حفظ التعديل' : 'إضافة جهاز' }}</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>الرمز</th>
                <th>اسم الجهاز</th>
                <th>الفئة</th>
                <th>الكمية</th>
                <th>الحالة</th>
                <th>المكان</th>
                <th>تعديل</th>
                <th>حذف</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($devices as $device)
                <tr>
                    <td>{{ $device->code }}</td>
                    <td>{{ $device->name }}</td>
                    <td>{{ $device->category }}</td>
                    <td>{{ $device->quantity }}</td>
                    <td>{{ $device->status }}</td>
                    <td>{{ $device->place }}</td>
                    <td>
                        <button type="button" onclick="location.href='{{ route('devices.edit', $device) }}'">تعديل</button>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('devices.destroy', $device) }}"
                            onsubmit="return confirm('هل تريد حذف هذا الجهاز؟')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">حذف</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">لا توجد أجهزة</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
