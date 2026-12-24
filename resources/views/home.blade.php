@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')
    <h1 class="h3">مرحبًا بكم في موقع الدورات</h1>
    <p>يمكنك تصفح الدورات ومعرفة سعر كل دورة ومدتها ومستواها.</p>

    <h2 class="h5 mt-4">التصنيفات المتوفرة</h2>
    <ul>
        <li>تطوير الويب</li>
        <li>تطبيقات الهاتف</li>
        <li>التصميم</li>
    </ul>

    <a href="{{ route('courses.index') }}" class="btn btn-primary">عرض الدورات</a>
@endsection
