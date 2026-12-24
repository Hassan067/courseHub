@extends('layouts.app')

@section('title', 'تفاصيل الدورة')

@section('content')
    <h1 class="h3">تفاصيل الدورة</h1>
    <hr>
    <p>رقم الدورة: {{ $course['id'] }}</p>
    <p>اسم الدورة: {{ $course['title'] }}</p>
    <p>التصنيف: {{ $course['category'] }}</p>
    <p>المستوى: {{ $course['level'] }}</p>
    <p>المدة: {{ $course['hours'] }} ساعة</p>
    <p>السعر: {{ $course['price'] }} دولار</p>
    <p>الوصف: {{ $course['description'] }}</p>
    <a href="{{ route('courses.index') }}" class="btn btn-secondary">الرجوع إلى الدورات</a>
@endsection
