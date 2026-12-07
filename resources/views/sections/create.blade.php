@extends('layouts.app')

@section('title', 'Sections')

@section('content')

        <h1>Add New Section</h1>

        {{-- Display validation errors --}}
        @if($errors->any())
        @foreach($errors->all() as $error)
        <p style="color: red;">{{ $error }}</p>
        @endforeach
        @endif

        {{-- Form to store a new section --}}
        <form action="{{ route('sections.store') }}" method="POST">

        @csrf

        {{-- Section name --}}
        <label>Section Name:</label>
        <input type="text"
                name="section_name"
                value="{{ old('section_name') }}"
                required>
        <br><br>

        {{-- Course ID: temporary until Course integration --}}
        <label>Course ID:</label>
        <input type="number"
                name="course_id"
                value="{{ old('course_id') }}"
                min="1"
                required>
        <br><br>

        {{-- Instructor ID: temporary until User integration --}}
        <label>Instructor ID:</label>
        <input type="number"
                name="instructor_id"
                value="{{ old('instructor_id') }}"
                min="1"
                required>
        <br><br>

        {{-- Semester ID: temporary until Semester integration --}}
        <label>Semester ID:</label>
        <input type="number"
                name="semester_id"
                value="{{ old('semester_id') }}"
                min="1"
                required>
        <br><br>

        {{-- Maximum number of students allowed in the section --}}
        <label>Capacity:</label>
        <input type="number"
                name="capacity"
                value="{{ old('capacity') }}"
                min="1"
                required>
        <br><br>

        {{-- Submit the form --}}
        <button type="submit">Save Section</button>

        </form>

        <br>

        <a href="{{ route('sections.index') }}">Back to Sections</a>

@endsection
