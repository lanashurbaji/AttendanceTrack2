@extends('layouts.app')
@section('title', 'Sections')

@section('content')

<h1>Edit Section</h1>

{{-- Display validation errors --}}
@if($errors->any())
        @foreach($errors->all() as $error)
                <p style="color: red;">{{ $error }}</p>
        @endforeach
@endif

{{-- Form to update the selected section --}}
<form action="{{ route('sections.update', $sectionData->id) }}"
        method="POST">

        @csrf
        @method('PUT')

        {{-- Section name --}}
        <label>Section Name:</label>
        <input type="text"
                name="section_name"
                value="{{ old('section_name', $sectionData->section_name) }}"
                required>
        <br><br>

        {{-- Course ID --}}
        <label>Course ID:</label>
        <input type="number"
                name="course_id"
                value="{{ old('course_id', $sectionData->course_id) }}"
                min="1"
                required>
        <br><br>

        {{-- Instructor ID --}}
        <label>Instructor ID:</label>
        <input type="number"
                name="instructor_id"
                value="{{ old('instructor_id', $sectionData->instructor_id) }}"
                min="1"
                required>
        <br><br>

        {{-- Semester ID --}}
        <label>Semester ID:</label>
        <input type="number"
                name="semester_id"
                value="{{ old('semester_id', $sectionData->semester_id) }}"
                min="1"
                required>
        <br><br>

        {{-- Capacity --}}
        <label>Capacity:</label>
        <input type="number"
                name="capacity"
                value="{{ old('capacity', $sectionData->capacity) }}"
                min="1"
                required>
        <br><br>

        {{-- Save changes --}}
        <button type="submit">Update Section</button>
        </form>

        <br>

<a href="{{ route('sections.index') }}">Back to Sections</a>
@endsection>
