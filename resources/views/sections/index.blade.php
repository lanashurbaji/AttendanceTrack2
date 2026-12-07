
@extends('layouts.app')

@section('title', 'Sections')

@section('content')


    <h1>Sections List</h1>

    {{-- Display success message after an operation --}}
    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    {{-- Display error message --}}
    @if(session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    {{-- Display validation errors --}}
    @if($errors->any())
        @foreach($errors->all() as $error)
            <p style="color: red;">{{ $error }}</p>
        @endforeach
    @endif

    {{-- Link to create a new section --}}
    <a href="{{ route('sections.create') }}">Add New Section</a>

    <br><br>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Section Name</th>
                <th>Course ID</th>
                <th>Instructor ID</th>
                <th>Semester ID</th>
                <th>Capacity</th>
                <th>Registered Students</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            {{-- Check if there are no sections --}}
            @if($sections->isEmpty())
                <tr>
                    <td colspan="7">No sections found.</td>
                </tr>
            @else

                {{-- Display each section --}}
                @foreach($sections as $section)
                    <tr>
                        <td>{{ $section->section_name }}</td>
                        <td>{{ $section->course_id }}</td>
                        <td>{{ $section->instructor_id }}</td>
                        <td>{{ $section->semester_id }}</td>
                        <td>{{ $section->capacity }}</td>
                        <td>{{ $section->students()->count() }}</td>

                        <td>
                            {{-- View section details --}}
                            <a href="{{ route('sections.show', $section->id) }}">
                                View
                            </a>

                            {{-- Edit section --}}
                            <a href="{{ route('sections.edit', $section->id) }}">
                                Edit
                            </a>

                            {{-- Delete section --}}
                            <form action="{{ route('sections.destroy', $section->id) }}"
                                    method="POST"
                                    style="display:inline;">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    onclick="return confirm('Are you sure you want to delete this section?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach

            @endif

        </tbody>
    </table>

    <br>

    {{-- Return to main page --}}
    <a href="{{ url('/') }}">Back to Home</a>

@endsection
