@extends('layouts.admin')

@section('header', 'Reports')

@section('content')
<div class="row">
    <!-- Attendance Report -->
    <div class="col-md-6">
        <div class="card card-outline card-primary shadow-sm">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-calendar-check mr-2"></i> Attendance Report</h3>
            </div>
            <form action="{{ route('reports.attendance') }}" method="GET">
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label>Start Date</label>
                                <input type="date" name="start_date" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label>End Date</label>
                                <input type="date" name="end_date" class="form-control" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary btn-sm">View Report</button>
                    <button type="submit" name="export" value="csv" class="btn btn-success btn-sm float-right">Export CSV</button>
                </div>
            </form>
        </div>
    </div>


    <!-- Wage Report -->
    <div class="col-md-6">
        <div class="card card-outline card-warning shadow-sm">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-money-check-alt mr-2"></i> Wage Payment Report</h3>
            </div>
            <form action="{{ route('reports.wages') }}" method="GET">
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label>Start Date</label>
                                <input type="date" name="start_date" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label>End Date</label>
                                <input type="date" name="end_date" class="form-control" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-warning btn-sm">View Report</button>
                    <button type="submit" name="export" value="csv" class="btn btn-success btn-sm float-right">Export CSV</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
