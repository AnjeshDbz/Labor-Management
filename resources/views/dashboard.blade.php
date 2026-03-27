@extends('layouts.admin')

@section('header', 'Dashboard')

@section('content')
<div class="row">
    @can('projects')
    <!-- Total Projects -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $stats['total_projects'] ?? 0 }}</h3>
                <p>Total Projects</p>
            </div>
            <div class="icon">
                <i class="fas fa-building"></i>
            </div>
            <a href="{{ route('projects.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    
    <!-- Active Sites -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>{{ $stats['active_projects'] ?? 0 }}</h3>
                <p>Active Sites</p>
            </div>
            <div class="icon">
                <i class="fas fa-tools"></i>
            </div>
            <a href="{{ route('projects.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    @endcan
    
    @can('labours')
    <!-- Total Labours -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $stats['total_labours'] ?? 0 }}</h3>
                <p>Total Labours</p>
            </div>
            <div class="icon">
                <i class="fas fa-hard-hat"></i>
            </div>
            <a href="{{ route('labours.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    @endcan
    
    @can('attendance')
    <!-- Present Labour Today -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $stats['present_today'] ?? 0 }}</h3>
                <p>Present Labour Today</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-check"></i>
            </div>
            <a href="{{ route('attendance.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    
    <!-- Absent Labour -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $stats['absent_today'] ?? 0 }}</h3>
                <p>Absent Labour Today</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-times"></i>
            </div>
            <a href="{{ route('attendance.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <!-- Overtime Today -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-indigo">
            <div class="inner">
                <h3>{{ $stats['total_ot_today'] ?? 0 }} <small>Hrs</small></h3>
                <p>Total Overtime Today</p>
            </div>
            <div class="icon">
                <i class="fas fa-clock"></i>
            </div>
            <a href="{{ route('attendance.index') }}" class="small-box-footer">View Attendance <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    @endcan

    @can('bills')
    <!-- Total Bills -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-maroon">
            <div class="inner">
                <h3>₹ {{ number_format($stats['total_bills'] ?? 0, 2) }}</h3>
                <p>Total Bill Record</p>
            </div>
            <div class="icon">
                <i class="fas fa-file-invoice"></i>
            </div>
            <a href="{{ route('bills.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <!-- Pending Bills -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-fuchsia">
            <div class="inner">
                <h3>₹ {{ number_format($stats['pending_bills'] ?? 0, 2) }}</h3>
                <p>Total Pending Bill</p>
            </div>
            <div class="icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <a href="{{ route('bills.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <!-- Total TDS Cut -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-blue">
            <div class="inner">
                <h3 class="text-white">₹ {{ number_format($stats['total_tds'] ?? 0, 2) }}</h3>
                <p class="text-white">Total TDS (1%) Cut</p>
            </div>
            <div class="icon">
                <i class="fas fa-cut"></i>
            </div>
            <a href="{{ route('bills.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    @endcan
</div>

<div class="row">
    @can('projects')
    <div class="col-md-12">
        <!-- Project/Site Overview -->
        <div class="card card-outline card-primary shadow-sm">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-map-marker-alt mr-1"></i> Project / Site Overview</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-striped">
                        <thead>
                            <tr>
                                <th>Project Name</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th class="text-center">Labours Allocated</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($project_stats ?? [] as $project)
                            <tr>
                                <td>{{ $project->name }}</td>
                                <td>{{ $project->location }}</td>
                                <td>
                                    <span class="badge badge-{{ $project->status == 'Active' ? 'success' : ($project->status == 'Completed' ? 'info' : 'warning') }}">
                                        {{ $project->status }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-pill badge-dark">{{ $project->labours_count }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">No projects found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer text-right">
                <a href="{{ route('projects.index') }}" class="btn btn-xs btn-primary">View All Projects</a>
            </div>
        </div>
    </div>
    @endcan
</div>

<div class="row">
    @can('wages')
    <div class="col-md-6">
        <!-- Pending Payments -->
        <div class="card card-warning shadow-sm">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-money-bill-wave mr-1"></i> Pending Payments</h3>
            </div>
            <div class="card-body">
                <div class="text-center">
                    <h2 class="text-warning">₹ {{ number_format($stats['pending_wages'] ?? 0, 2) }}</h2>
                </div>
            </div>
            <div class="card-footer text-center">
                <a href="{{ route('wages.index') }}">Manage Payments <i class="fas fa-chevron-right ml-1"></i></a>
            </div>
        </div>
    </div>
    @endcan
    
    <div class="col-md-6">
        <!-- Recent Activities -->
        <div class="card shadow-sm">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-history mr-1"></i> Recent Activities</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Activity</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_activities ?? [] as $activity)
                            <tr>
                                <td>{{ $activity->description }}</td>
                                <td>{{ $activity->created_at->diffForHumans() }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-center">No recent activities found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
