@extends('layouts.app')

@section('title', $title)

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0"><i class="bi bi-info-circle"></i> {{ $title }}</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 30%;">اسم المادة</th>
                            <td>{{ $course->course_name }}</td>
                        </tr>
                        <tr>
                            <th>رمز المادة</th>
                            <td>{{ $course->course_code }}</td>
                        </tr>
                        <tr>
                            <th>عدد الساعات</th>
                            <td>{{ $course->credit_hours }}</td>
                        </tr>
                        <tr>
                            <th>القسم</th>
                            <td>{{ $course->department->department_name ?? 'غير محدد' }}</td>
                        </tr>
                        <tr>
                            <th>الفصل</th>
                            <!-- التعديل هنا: استخدام السهم -> والعمود الصحيح -->
                            <td>{{ $course->semester->semester_name ?? 'غير محدد' }}</td>
                        </tr>
                        <tr>
                            <th>المدرس</th>
                            <!-- التعديل هنا: استخدام السهم -> والعمود الصحيح -->
                            <td>{{ $course->instructor->name ?? 'غير محدد' }}</td>
                        </tr>
                        <tr>
                            <th>السنة الدراسية</th>
                            <td>{{ $course->academic_year ?? 'غير محدد' }}</td>
                        </tr>
                        <tr>
                            <th>الوصف</th>
                            <td>{{ $course->description ?? 'لا يوجد وصف' }}</td>
                        </tr>
                    </table>
                </div>
                <div class="card-footer">
                    <a href="{{ route('courses.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-right"></i> العودة للقائمة</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection