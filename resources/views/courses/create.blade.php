                       @extends('layouts.app')

@section('title', $title)

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-plus-circle"></i> إضافة مادة جديدة</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('courses.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">اسم المادة <span class="text-danger">*</span></label>
                                <input type="text" name="course_name" class="form-control @error('course_name') is-invalid @enderror" value="{{ old('course_name') }}" required>
                                @error('course_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">رمز المادة <span class="text-danger">*</span></label>
                                <input type="text" name="course_code" class="form-control @error('course_code') is-invalid @enderror" placeholder="CS101" value="{{ old('course_code') }}" required>
                                @error('course_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">عدد الساعات <span class="text-danger">*</span></label>
                                <input type="number" name="credit_hours" class="form-control @error('credit_hours') is-invalid @enderror" value="{{ old('credit_hours') }}" min="1" required>
                                @error('credit_hours') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">القسم <span class="text-danger">*</span></label>
                                <select name="department_id" class="form-select @error('department_id') is-invalid @enderror" required>
                                    <option value="">اختر القسم...</option>
                                    @foreach($departments as $id => $name)
                                        <option value="{{ $id }}" {{ old('department_id') == $id ? 'selected' : '' }}>{{ $name }}</option>
                                    @endforeach
                                </select>
                                @error('department_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">الفصل <span class="text-danger">*</span></label>
                                <select name="semester_id" class="form-select @error('semester_id') is-invalid @enderror" required>
                                    <option value="">اختر الفصل...</option>
                                    @foreach($semesters as $id => $name)
                                        <option value="{{ $id }}" {{ old('semester_id') == $id ? 'selected' : '' }}>{{ $name }}</option>
                                    @endforeach
                                </select>
                                @error('semester_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                       <div class="col-md-4 mb-3">
                                <label class="form-label">المدرس <span class="text-danger">*</span></label>
                                <select name="instructor_id" class="form-select @error('instructor_id') is-invalid @enderror" required>
                                    <option value="">اختر المدرس...</option>
                                    @foreach($instructors as $id => $name)
                                        <option value="{{ $id }}" {{ old('instructor_id') == $id ? 'selected' : '' }}>{{ $name }}</option>
                                    @endforeach
                                </select>
                                @error('instructor_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">السنة الدراسية <span class="text-danger">*</span></label>
                                <input type="number" name="academic_year" class="form-control @error('academic_year') is-invalid @enderror" value="{{ old('academic_year') }}" min="1" max="4" required>
                                @error('academic_year') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">الوصف (اختياري)</label>
                                <input type="text" name="description" class="form-control @error('description') is-invalid @enderror" value="{{ old('description') }}">
                                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
    <label class="form-label">المتطلب السابق (اختياري)</label>
    <select name="prerequisite_id" class="form-select @error('prerequisite_id') is-invalid @enderror">
        <option value="">لا يوجد</option>
        @foreach($allCourses as $id => $name)
            <option value="{{ $id }}" {{ old('prerequisite_id') == $id ? 'selected' : '' }}>{{ $name }}</option>
        @endforeach
    </select>
    @error('prerequisite_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
                             </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('courses.index') }}" class="btn btn-secondary">إلغاء</a>
                            <button type="submit" class="btn btn-primary">حفظ المادة</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection