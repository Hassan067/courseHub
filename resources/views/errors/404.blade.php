@extends('layouts.app')

@section('title', 'الصفحة غير موجودة')

@section('content')
    <div class="text-center mt-5">
        <h1 class="h3"><span class="text-danger">404</span> - الصفحة غير موجودة</h1>
        <p>تأكد من الرابط ثم حاول مرة أخرى.</p>
        <a class="btn btn-primary" href="{{ route('home') }}">العودة إلى الرئيسية</a>
    </div>
@endsection
