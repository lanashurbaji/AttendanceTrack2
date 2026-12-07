@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <h2>Dashboard</h2>

    <h3>Students Management</h3>
    <a href="{{ route('students.index') }}">View All Students</a>
    <br>
    <a href="{{ route('students.create') }}">Add New Student</a>

    <hr>

    <h3>Sections Management</h3>
    <a href="{{ route('sections.index') }}">View All Sections</a>
    <br>
    <a href="{{ route('sections.create') }}">Add New Section</a>

    <hr>

@endsection