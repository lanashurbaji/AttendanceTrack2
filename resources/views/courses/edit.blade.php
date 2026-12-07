@extends('layouts.app')
@section('title', $title)

@section('content')
<div class="container py-4">
    <div class="card">
        <div class="card-header"><h4 class="mb-0">تعديل المادة</h4></div>
        <div class="card-body">
            <form action="{{ route('courses.update', $course['id']) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">اسم المادة *</label>
                        <input type="text" name="course_name" class="form-control @error('course_name') is-invalid @enderror"
                               value="{{ old('course_name', $course['course_name']) }}">
                        @error('course_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">رمز المادة *</label>
                        <input type="text" name="course_code" class="form-control @error('course_code') is-invalid @enderror"
                               value="{{ old('course_code', $course['course_code']) }}">
                        @error('course_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">عدد الساعات *</label>
                        <input type="number" name="credit_hours" class="form-control @error('credit_hours') is-invalid @enderror"
                               value="{{ old('credit_hours', $course['credit_hours']) }}">
                        @error('credit_hours') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">القسم *</label>
                        <select name="department_id" class="form-select @error('department_id') is-invalid @enderror">
                            <option value="">اختر القسم</option>
                            @foreach($departments as $id => $name)
                                <option value="{{ $id }}" {{ old('department_id', $course['department_id']) == $id ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                        @error('department_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">المدرس المسؤول *</label>
                        <select name="instructor_id" class="form-select @error('instructor_id') is-invalid @enderror">
                            <option value="">اختر المدرس</option>
                            @foreach($instructors as $id => $name)
                                <option value="{{ $id }}" {{ old('instructor_id', $course['instructor_id']) == $id ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                        @error('instructor_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">الفصل الدراسي *</label>
                        <select name="semester_id" class="form-select @error('semester_id') is-invalid @enderror">
                            <option value="">اختر الفصل</option>
                            @foreach($semesters as $id => $name)
                                <option value="{{ $id }}" {{ old('semester_id', $course['semester_id']) == $id ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                        @error('semester_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">السنة الدراسية *</label>
                        <input type="number" name="academic_year" class="form-control @error('academic_year') is-invalid @enderror"
                               value="{{ old('academic_year', $course['academic_year']) }}">
                        @error('academic_year') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">المتطلب السابق (اختياري)</label>
                        <select name="prerequisite_id" class="form-select @error('prerequisite_id') is-invalid @enderror">
                            <option value="">لا يوجد</option>
                            @foreach($allCourses as $id => $name)
                                <option value="{{ $id }}" {{ old('prerequisite_id', $course['prerequisite_id']) == $id ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                        @error('prerequisite_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">الوصف (اختياري)</label>
                        <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $course['description']) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                </div>

                <div class="mt-4 d-flex justify-content-between">
                    <a href="{{ route('courses.show', $course['id']) }}" class="btn btn-secondary">إلغاء</a>
                    <button type="submit" class="btn btn-primary">تحديث البيانات</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection