@extends('layouts.admin')

@section('header', 'Salary Management')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title">Worker Payroll Overview</h3>
        <div class="card-tools">
            <form action="{{ route('salaries.index') }}" method="GET" class="form-inline">
                <input type="month" name="month" class="form-control form-control-sm mr-2" value="{{ $month }}" onchange="this.form.submit()">
            </form>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped datatable">
                <thead>
                    <tr>
                        <th>Labour Name</th>
                        <th>Category</th>
                        <th>Per Day Salary</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($labours as $labour)
                    <tr>
                        <td>{{ $labour->name }}</td>
                        <td><span class="badge badge-info">{{ $labour->category->name ?? 'N/A' }}</span></td>
                        <td>₹ {{ number_format($labour->per_day_salary, 2) }}</td>
                        <td>
                            <a href="{{ route('salaries.show', ['labour' => $labour->id, 'month' => $month]) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-calculator mr-1"></i> Calculate Salary
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('.datatable').DataTable({
            responsive: true
        });
    });
</script>
@endsection
