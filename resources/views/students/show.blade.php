@extends('layouts.app')

@section('title', 'Students')

@section('content')

    <h1>Student Details</h1>

    {{-- <p><strong>Full Name:</strong> {{ $studentData['full_name'] }}</p>
    <p><strong>University ID:</strong> {{ $studentData['university_id'] }}</p>
    <p><strong>National ID:</strong> {{ $studentData['national_id'] }}</p>
    <p><strong>Major:</strong> {{ $studentData['major'] }}</p>
    <p><strong>Year:</strong> {{ $studentData['year'] }}</p> --}}

    {{-- عرض بيانات الطالب الأساسية --}}
<p><strong>Full Name:</strong> {{ $studentData->full_name }}</p>

<p><strong>University ID:</strong> {{ $studentData->university_id }}</p>

<p><strong>National ID:</strong> {{ $studentData->national_id }}</p>


{{-- الحقول الجديدة القادمة من قاعدة البيانات --}}
<p><strong>Birth Date:</strong> {{ $studentData->birth_date }}</p>

<p><strong>Phone:</strong> {{ $studentData->phone }}</p>

<p><strong>Email:</strong> {{ $studentData->email }}</p>

<p><strong>Academic Year:</strong> {{ $studentData->academic_year }}</p>

<p><strong>Status:</strong> {{ $studentData->status }}</p>

<p><strong>Department:</strong> {{ $studentData->department?->department_name ?? 'N/A' }}</p>

    {{-- <a href="{{ route('students.edit', $studentData['university_id']) }}">Edit Student</a> --}}

    {{-- الرابط الجديد يعتمد على id من قاعدة البيانات --}}
<a href="{{ route('students.edit', $studentData->id) }}">Edit Student</a>
    <br><br>

    <a href="{{ route('students.index') }}">Back to Students</a>
<hr>

<h3>Registered Sections</h3>

@if($studentData->sections->count() > 0)
    @foreach($studentData->sections as $section)
        <p>{{ $section->section_name }}</p>
    @endforeach
@else
    <p>Student is not registered in any section.</p>
@endif

<hr>

<h3>Register Student in a Section</h3>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

@if(session('error'))
    <p style="color: red;">{{ session('error') }}</p>
@endif

<form action="{{ route('students.enroll', $studentData->id) }}" method="POST">
    @csrf

    <label>Select Section:</label>

    {{-- اختيار الشعبة مع الاحتفاظ بالقيمة السابقة عند فشل التحقق --}}
<select name="section_id" required>
        <option value="">Choose a Section</option>

        @foreach(\App\Models\Section::all() as $section)
            <option value="{{ $section->id }}"
    {{ old('section_id') == $section->id ? 'selected' : '' }}>
                {{ $section->section_name }} - Capacity: {{ $section->capacity }}
            </option>
        @endforeach
    </select>

    <button type="submit">Register Student</button>
</form>

@error('section_id')
    <p style="color: red;">{{ $message }}</p>
@enderror


<hr>

@if(auth()->user()->role === 'manager')
<h3>Update Student Status</h3>
<form action="{{ route('students.updateStatus', $studentData->id) }}" method="POST">
    @csrf
    @method('PUT')

    <select name="status">
        <option value="active" {{ $studentData->status == 'active' ? 'selected' : '' }}>
            Active - مستمر
        </option>

        <option value="suspended" {{ $studentData->status == 'suspended' ? 'selected' : '' }}>
            Suspended - منقطع
        </option>

        <option value="graduated" {{ $studentData->status == 'graduated' ? 'selected' : '' }}>
            Graduated - متخرج
        </option>
    </select>

    <button type="submit">Update Status</button>
</form>
@endif
@endsection
{{-- عرض رسالة الخطأ إذا كانت حالة الطالب غير صحيحة --}}
@error('status')
    <p style="color: red;">{{ $message }}</p>
@enderror