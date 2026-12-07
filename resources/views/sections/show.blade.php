
@extends('layouts.app')

@section('title', 'Sections')

@section('content')


    <h1>Section Details</h1>

    {{-- Display success message --}}
    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    {{-- Display section information --}}
    <h2>Basic Information</h2>

    <p>
        <strong>Section Name:</strong>
        {{ $sectionData->section_name }}
    </p>

    <p>
        <strong>Course ID:</strong>
        {{ $sectionData->course_id }}
    </p>

    <p>
        <strong>Instructor ID:</strong>
        {{ $sectionData->instructor_id }}
    </p>

    <p>
        <strong>Semester ID:</strong>
        {{ $sectionData->semester_id }}
    </p>

    <p>
        <strong>Capacity:</strong>
        {{ $sectionData->capacity }}
    </p>

    {{-- Display registered students --}}
    <h2>Registered Students</h2>

    @if($sectionData->students->isEmpty())

        <p>No students registered in this section.</p>

    @else

        <table border="1" cellpadding="10">

            <thead>
                <tr>
                    <th>Full Name</th>
                    <th>University ID</th>
                    <th>Registration Date</th>
                </tr>
            </thead>

            <tbody>

                {{-- Loop through students registered in this section --}}
                @foreach($sectionData->students as $student)

                    <tr>
                        <td>{{ $student->full_name }}</td>
                        <td>{{ $student->university_id }}</td>
                        <td>{{ $student->pivot->registration_date }}</td>
                    </tr>

                @endforeach

            </tbody>

        </table>

    @endif

    <br>

    {{-- Edit this section --}}
    <a href="{{ route('sections.edit', $sectionData->id) }}">
        Edit Section
    </a>

    <br><br>

    {{-- Return to all sections --}}
    <a href="{{ route('sections.index') }}">
        Back to Sections
    </a>

@endsection
