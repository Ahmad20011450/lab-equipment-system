@extends('layouts.app')

@section('title', 'تسجيل الدخول')

@section('content')
    <form class="inputs" method="POST" action="{{ route('login.store') }}">
        @csrf
        <input type="email" name="email" value="{{ old('email') }}" placeholder="البريد الإلكتروني" required>
        <input type="password" name="password" placeholder="كلمة المرور" required>
        <button type="submit">دخول</button>
    </form>
@endsection
