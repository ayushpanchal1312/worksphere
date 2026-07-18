@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <h1 class="text-primary">
        Welcome to WorkSphere
    </h1>

    <p class="lead">
        This is Home Page.
    </p>

    <x-input
        label="Employee Name"
        name="employee_name"
        placeholder="Enter Employee Name"/>

    <button class="btn btn-primary mt-3">
        Save
    </button>

</div>

@endsection