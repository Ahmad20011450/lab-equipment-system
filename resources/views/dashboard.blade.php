@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')
    <div class="stats">
        <p>إجمالي المعدات: <strong>{{ $total }}</strong></p>
        <p>المتاحة: <strong>{{ $available }}</strong></p>
        <p>المعارة: <strong>{{ $loaned }}</strong></p>
        <p>قيد الصيانة: <strong>{{ $repair }}</strong></p>
    </div>

    <h3>الإعارات الحالية</h3>
    <table>
        <thead>
            <tr>
                <th>اسم الجهاز</th>
                <th>اسم المستعير</th>
                <th>الرقم الجامعي</th>
                <th>الكمية</th>
                <th>تاريخ الإرجاع</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($overdue as $loan)
                <tr>
                    <td>{{ $loan->device->name }}</td>
                    <td>{{ $loan->borrower_name }}</td>
                    <td>{{ $loan->student_id }}</td>
                    <td>{{ $loan->quantity }}</td>
                    <td>{{ $loan->due_date->format('Y-m-d') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">لا توجد إعارات حالية</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
