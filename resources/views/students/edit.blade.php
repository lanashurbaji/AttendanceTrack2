@extends('layouts.app')

@section('title', 'Students')

@section('content')



    <h1>Edit Student</h1>

    {{-- الفورم القديم كان يعتمد على university_id --}}
{{--
<form action="{{ route('students.update', $studentData['university_id']) }}" method="POST">
--}}
{{-- الفورم الجديد يعتمد على id الخاص بالطالب في قاعدة البيانات --}}
<form action="{{ route('students.update', $studentData->id) }}" method="POST">
    @csrf
    @method('PUT')


        {{-- <label>Full Name</label>
        <input type="text" name="full_name"
            value="{{ old('full_name', $studentData['full_name']) }}">
        @error('full_name')
            <p>{{ $message }}</p>
        @enderror --}}
        <label>Full Name</label>

        <input type="text" name="full_name"
            value="{{ old('full_name', $studentData->full_name) }}">
            @error('full_name')
                <p>{{ $message }}</p>
            @enderror

        {{-- <br><br>

        <label>University ID</label>
        <input type="text" name="university_id"
                value="{{ old('university_id', $studentData['university_id']) }}">
        @error('university_id')
            <p>{{ $message }}</p>
        @enderror

        <br><br>

        <label>National ID</label>
        <input type="text" name="national_id"
                value="{{ old('national_id', $studentData['national_id']) }}">
        @error('national_id')
            <p>{{ $message }}</p>
        @enderror --}}

        <br><br>

        <label>University ID</label>
        <input type="text" name="university_id"
            value="{{ old('university_id', $studentData->university_id) }}">
        @error('university_id')
            <p>{{ $message }}</p>
        @enderror

<br><br>

        <label>National ID</label>
        <input type="text" name="national_id"
            value="{{ old('national_id', $studentData->national_id) }}">
        @error('national_id')
            <p>{{ $message }}</p>
        @enderror 
        <br><br>

        {{-- <label>Major</label>
        <input type="text" name="major"
                value="{{ old('major', $studentData['major']) }}">
        @error('major')
            <p>{{ $message }}</p>
        @enderror --}}
{{-- اختيار القسم الجديد من جدول departments --}}
<label>Department</label>

<select name="department_id">
    <option value="">Choose Department</option>

    @foreach ($departments as $department)
        <option value="{{ $department->id }}"
            {{ old('department_id', $studentData->department_id) == $department->id ? 'selected' : '' }}>
            {{ $department->department_name }}
        </option>
    @endforeach
</select>

@error('department_id')
    <p>{{ $message }}</p>
@enderror
        <br><br>
<br><br>

{{-- تعديل تاريخ الميلاد --}}
<label>Birth Date</label>

<input type="date" name="birth_date"
       value="{{ old('birth_date', $studentData->birth_date->format('Y-m-d')) }}">

@error('birth_date')
    <p>{{ $message }}</p>
@enderror

<br><br>

{{-- تعديل رقم الهاتف --}}
<label>Phone</label>

<input type="text" name="phone"
       value="{{ old('phone', $studentData->phone) }}">

@error('phone')
    <p>{{ $message }}</p>
@enderror

<br><br>

{{-- تعديل البريد الإلكتروني --}}
<label>Email</label>

<input type="email" name="email"
       value="{{ old('email', $studentData->email) }}">

@error('email')
    <p>{{ $message }}</p>
@enderror

<br><br>

{{-- تعديل مسار الصورة --}}
<label>Photo</label>

<input type="text" name="photo"
       value="{{ old('photo', $studentData->photo) }}">

@error('photo')
    <p>{{ $message }}</p>
@enderror
        {{-- <label>Year</label>
        <input type="text" name="year"
                value="{{ old('year', $studentData['year']) }}">
        @error('year')
            <p>{{ $message }}</p>
        @enderror --}}
{{-- الحقل الجديد --}}
<label>Academic Year</label>

<select name="academic_year">
    <option value="">Choose Academic Year</option>

    <option value="1" {{ old('academic_year', $studentData->academic_year) == '1' ? 'selected' : '' }}>1</option>
    <option value="2" {{ old('academic_year', $studentData->academic_year) == '2' ? 'selected' : '' }}>2</option>
    <option value="3" {{ old('academic_year', $studentData->academic_year) == '3' ? 'selected' : '' }}>3</option>
    <option value="4" {{ old('academic_year', $studentData->academic_year) == '4' ? 'selected' : '' }}>4</option>
</select>

@error('academic_year')
    <p>{{ $message }}</p>
@enderror
        <br><br>

        <button type="submit">Update Student</button>
    </form>

    <a href="{{ route('students.index') }}">Back to Students</a>


@endsection