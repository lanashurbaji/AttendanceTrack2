@extends('layouts.app')

@section('title', $title)

@section('content')
<div class="container py-4">
    
    {{-- العنوان وزر الإضافة --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-journal-text"></i> {{ $title }}</h2>
        <a href="{{ route('courses.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> إضافة مادة
        </a>
    </div>

    {{-- نموذج البحث --}}
    <form method="GET" action="{{ route('courses.index') }}" class="card card-body mb-4">
        <div class="row g-2">
            <div class="col-md-10">
                <input type="text" name="search" class="form-control" placeholder="ابحث باسم المادة أو الكود..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <button class="btn btn-dark w-100" type="submit"><i class="bi bi-search"></i> بحث</button>
            </div>
        </div>
    </form>

    {{-- عرض المواد --}}
    <div class="row">
        @forelse($courses as $course)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title text-primary">
                            <i class="bi bi-book"></i> {{ $course->course_name }}
                        </h5>
                        <p class="card-text mt-3">
                            <strong>الكود:</strong> {{ $course->course_code }}<br>
                            <strong>الساعات:</strong> {{ $course->credit_hours }}<br>
                            <strong>القسم:</strong> {{ $course->department->department_name ?? 'غير محدد' }}<br>
                            <strong>الفصل:</strong> {{ $course->semester->semester_name ?? 'غير محدد' }}<br>
                            <strong>المدرس:</strong> {{ $course->instructor->name ?? 'غير محدد' }}<br>
                            <strong>السنة:</strong> {{ $course->academic_year ?? 'غير محدد' }}
                        </p>
                        
                        {{-- عرض الحالة كشارة ملونة --}}
                        <span class="badge {{ $course->status == 'active' ? 'bg-success' : 'bg-secondary' }}">
                            {{ $course->status == 'active' ? 'مفعلة' : 'معطلة' }}
                        </span>
                    </div>
                    
                    <div class="card-footer bg-transparent d-flex justify-content-between">
                        {{-- زر العرض متاح للجميع --}}
                        <a href="{{ route('courses.show', $course->id) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> عرض
                        </a>

                        {{-- زر التعديل متاح للمدير والموظف --}}
                        @if(session('role') == 'manager' || session('role') == 'employee')
                            <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i> تعديل
                            </a>
                        @endif

                        {{-- أزرار الحالة والحذف للمدير فقط --}}
                        @if(session('role') == 'manager')
                            <form action="{{ route('courses.status', $course->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-outline-warning">
                                    <i class="bi bi-arrow-repeat"></i> الحالة
                                </button>
                            </form>
                         <form action="{{ route('courses.destroy', $course->id) }}" method="POST" class="d-inline">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-outline-danger">
        <i class="bi bi-trash"></i> حذف
    </button>
</form>
                           
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">لا توجد مواد مضافة حالياً.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection