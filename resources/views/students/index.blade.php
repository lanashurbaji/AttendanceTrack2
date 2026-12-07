@extends('layouts.app')

@section('title', 'Students')

@section('content')


    <h1>Students List</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    @if($errors->any())
        @foreach($errors->all() as $error)
            <p style="color: red;">{{ $error }}</p>
        @endforeach
    @endif

    <a href="{{ route('students.create') }}">Add New Student</a>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Full Name</th>
                <th>University ID</th>
                <th>National ID</th>
                <th>Department</th>
                <th>Phone</th>
                <th>Academic Year</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @if($students->isEmpty())
                <tr>
                    <td colspan="8">No students found.</td>
                </tr>
            @else

                @foreach($students as $student)
                    <tr>
                        <td>{{ $student->full_name }}</td>
                        <td>{{ $student->university_id }}</td>
                        <td>{{ $student->national_id }}</td>
                        <td>{{ $student->department?->department_name ?? 'N/A' }}</td>
                        <td>{{ $student->phone }}</td>
                        <td>{{ $student->academic_year }}</td>
                        <td>{{ $student->status }}</td>

                        <td>
                            <a href="{{ route('students.show', $student->id) }}">View</a>

                            <a href="{{ route('students.edit', $student->id) }}">Edit</a>
                @if(auth()->user()->role === 'manager')
                            <form action="{{ route('students.destroy', $student->id) }}"
                                    method="POST"
                                    style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    onclick="return confirm('Are you sure you want to delete this student?')">
                                    Delete
                                </button>
                            </form>
                @endif
                        </td>
                    </tr>
                @endforeach

            @endif
        </tbody>
    </table>

    {{-- Keep your old Session-based code below if it was previously commented out. --}}


@endsection