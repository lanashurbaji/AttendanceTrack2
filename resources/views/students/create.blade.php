@extends('layouts.app')

@section('title', 'Students')

@section('content')




    <h1>Add New Student</h1>

    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <label>Full Name</label>
        <input type="text" name="full_name" value="{{ old('full_name') }}">
        @error('full_name')
            <p>{{ $message }}</p>
        @enderror

        <br><br>

        <label>University ID</label>
        <input type="text" name="university_id" value="{{ old('university_id') }}">
        @error('university_id')
            <p>{{ $message }}</p>
        @enderror

        <br><br>

        <label>National ID</label>
        <input type="text" name="national_id" value="{{ old('national_id') }}">
        @error('national_id')
            <p>{{ $message }}</p>
        @enderror

        <br><br>
{{-- تاريخ ميلاد الطالب --}}
<label>Birth Date</label>
<input type="date" name="birth_date" value="{{ old('birth_date') }}">

@error('birth_date')
    <p>{{ $message }}</p>
@enderror

<br><br>

{{-- رقم هاتف الطالب --}}
<label>Phone</label>
<input type="text" name="phone" value="{{ old('phone') }}">

@error('phone')
    <p>{{ $message }}</p>
@enderror

<br><br>

{{-- البريد الإلكتروني، وهو حقل اختياري --}}
<label>Email</label>
<input type="email" name="email" value="{{ old('email') }}">

@error('email')
    <p>{{ $message }}</p>
@enderror

<br><br>

{{-- مسار صورة الطالب، وهو حقل اختياري --}}
<label>Photo</label>
<input type="text" name="photo" value="{{ old('photo') }}">

@error('photo')
    <p>{{ $message }}</p>
@enderror

<br><br>
        {{-- <label>Major</label>
        <input type="text" name="major" value="{{ old('major') }}">
        @error('major')
            <p>{{ $message }}</p>
        @enderror --}}

{{--  اختيار القسم من جدول departments تم الاضافة بالوظيفة2 --}}
<label>Department</label>

<select name="department_id">
    <option value="">Choose Department</option>

    @foreach ($departments as $department)
        <option value="{{ $department->id }}"
            {{ old('department_id') == $department->id ? 'selected' : '' }}>
            {{ $department->department_name }}
        </option>
    @endforeach
</select>

@error('department_id')
    <p>{{ $message }}</p>
@enderror


        <br><br>

        {{-- <label>Year</label>
        <input type="text" name="year" value="{{ old('year') }}">
        @error('year')
            <p>{{ $message }}</p>
        @enderror --}}

        {{-- اختيار السنة الدراسية --}}
<label>Academic Year</label>

<select name="academic_year">
    <option value="">Choose Academic Year</option>

    <option value="1" {{ old('academic_year') == '1' ? 'selected' : '' }}>1</option>
    <option value="2" {{ old('academic_year') == '2' ? 'selected' : '' }}>2</option>
    <option value="3" {{ old('academic_year') == '3' ? 'selected' : '' }}>3</option>
    <option value="4" {{ old('academic_year') == '4' ? 'selected' : '' }}>4</option>
</select>

@error('academic_year')
    <p>{{ $message }}</p>
@enderror
        <br><br>

        <button type="submit">Add Student</button>
    </form>

    <a href="{{ route('students.index') }}">Back to Students</a>



@endsection