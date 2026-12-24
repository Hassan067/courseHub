@extends('layouts.app')

@section('title', 'الدورات')

@section('content')
    <h1 class="h3">قائمة الدورات</h1>

    <div class="my-3 d-flex flex-wrap gap-2">
        <a class="btn btn-sm btn-outline-primary" href="{{ route('courses.index') }}">الكل</a>
        <a class="btn btn-sm btn-outline-primary" href="{{ route('courses.category', ['name' => 'web']) }}">الويب</a>
        <a class="btn btn-sm btn-outline-primary" href="{{ route('courses.category', ['name' => 'mobile']) }}">الهاتف</a>
        <a class="btn btn-sm btn-outline-primary" href="{{ route('courses.category', ['name' => 'design']) }}">التصميم</a>
    </div>

    @if($category)
        <p>التصنيف المختار: {{ $category }}</p>
    @endif

    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>اسم الدورة</th>
                <th class="d-none d-md-table-cell">التصنيف</th>
                <th>السعر</th>
                <th>التفاصيل</th>
            </tr>
        </thead>
        <tbody>
            @forelse($courses as $course)
                <tr @class(['table-primary' => $loop->first])>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        {{ $course['title'] }}
                        @if($course['price'] < 50)
                            <span class="badge bg-success">عرض خاص</span>
                        @endif
                    </td>
                    <td class="d-none d-md-table-cell">{{ $course['category'] }}</td>
                    <td>{{ $course['price'] }} $</td>
                    <td>
                        <a class="btn btn-primary btn-sm" href="{{ route('courses.show', ['course' => $course['id']]) }}">
                            التفاصيل
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">لا توجد دورات حاليًا.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
