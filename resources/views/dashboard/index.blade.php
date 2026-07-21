@extends('layouts.app')
@section('content')
<div class="container-fluid">
    <h2 class="mt-4">
        Dashboard
    </h2>
    <p>
        Welcome back, {{ $userName }} 👋
    </p>
    <div class="row g-4 mt-3">

        <div class="col-md-6 col-xl-3">
            <x-stat-card
                title="Employees"
                :value="$stats['employees']"
                icon="bi-people-fill"/>
        </div>

        <div class="col-md-6 col-xl-3">
            <x-stat-card
                title="Departments"
                :value="$stats['departments']"
                icon="bi-building"/>
        </div>

        <div class="col-md-6 col-xl-3">
            <x-stat-card
                title="Projects"
                :value="$stats['projects']"
                icon="bi-folder-fill"/>
        </div>

        <div class="col-md-6 col-xl-3">
            <x-stat-card
                title="Attendance"
                :value="$stats['attendance']"
                icon="bi-calendar-check"/>
        </div>

    </div>
<div class="d-flex justify-content-between align-items-center mt-4 mb-2">
    <form>
        <div class="input-group">
            <input
                type="text"
                class="form-control"
                placeholder="Search Employee">
            <button
                class="btn btn-primary"
                type="submit">
                <i class="bi bi-search"></i>
            </button>
        </div>
    </form>
</div>

    <div class="card mt-5 shadow-sm">
    <div class="card-header">
        <h5 class="mb-0">
            Recent Employees
        </h5>
    </div>

    <div class="card-body">
        <div class="table-responsive">

            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Department</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>

                    @forelse($employees as $employee)
                        <tr>
                            <td>
                                {{ $employee['name'] }}
                            </td>
                            <td>
                                {{ $employee['department'] }}
                            </td>
                            <td>
                                @if($employee['status'] == 'Active')
                                    <span class="badge bg-success">
                                        Active
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        Inactive
                                    </span>
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-primary btn-sm">
                                    View
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <h5>No Employees Found</h5>
                                <p class="text-muted">
                                    There are currently no employees.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

</div>
@endsection