@extends('layouts.admin')

@section('header', 'Labour Profile')

@section('content')
<div class="row">
    <div class="col-md-4">
        <!-- Profile Image -->
        <div class="card card-primary card-outline shadow-sm">
            <div class="card-body box-profile">
                <div class="text-center mb-3">
                    @if($labour->profile_photo)
                        <img class="profile-user-img img-fluid img-circle" src="{{ $labour->profile_photo }}" alt="User profile picture" style="width: 150px; height: 150px; object-fit: cover;">
                    @else
                        <img class="profile-user-img img-fluid img-circle" src="https://ui-avatars.com/api/?name={{ urlencode($labour->name) }}&size=150" alt="User profile picture">
                    @endif
                </div>

                <h3 class="profile-username text-center">{{ $labour->name }}</h3>
                <p class="text-muted text-center">Labour</p>

                <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item">
                        <b>Category</b> <a class="float-right text-primary">{{ $labour->category->name ?? 'N/A' }}</a>
                    </li>
                    <li class="list-group-item">
                        <b>Phone</b> <a class="float-right">{{ $labour->phone }}</a>
                    </li>
                    <li class="list-group-item">
                        <b>Aadhaar</b> <a class="float-right">{{ $labour->aadhaar_number }}</a>
                    </li>
                    <li class="list-group-item">
                        <b>Project / Site</b> <a class="float-right">{{ $labour->project->name ?? 'N/A' }}</a>
                    </li>
                </ul>
                
                @if($labour->id_proof)
                    <a href="{{ $labour->id_proof }}" class="btn btn-info btn-block" target="_blank"><b><i class="fas fa-id-card mr-1"></i> View ID Proof</b></a>
                @endif
                <a href="{{ route('labours.edit', $labour->id) }}" class="btn btn-warning btn-block"><b><i class="fas fa-edit mr-1"></i> Edit Details</b></a>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header p-2">
                <ul class="nav nav-pills">
                    <li class="nav-item"><a class="nav-link active" href="#details" data-toggle="tab">General Info</a></li>
                    <li class="nav-item"><a class="nav-link" href="#attendance" data-toggle="tab">Recent Attendance</a></li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content">
                    <div class="active tab-pane" id="details">
                        <strong><i class="fas fa-map-marker-alt mr-1"></i> Address</strong>
                        <p class="text-muted">{{ $labour->address }}</p>
                        <hr>
                        <strong><i class="fas fa-hard-hat mr-1"></i> Category</strong>
                        <p class="text-muted">{{ $labour->category->name ?? 'N/A' }}</p>
                        <hr>
                        <strong><i class="fas fa-building mr-1"></i> Project / Site</strong>
                        <p class="text-muted">{{ $labour->project->name ?? 'N/A' }} ({{ $labour->project->location ?? 'N/A' }})</p>
                        <hr>
                        <strong><i class="fas fa-calendar-alt mr-1"></i> Joined On</strong>
                        <p class="text-muted">{{ $labour->created_at->format('d M Y') }}</p>
                    </div>

                    <div class="tab-pane" id="attendance">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($labour->attendances()->orderBy('date', 'desc')->take(10)->get() as $attendance)
                                <tr>
                                    <td>{{ date('d-m-Y', strtotime($attendance->date)) }}</td>
                                    <td>
                                        <span class="badge badge-{{ $attendance->status == 'Present' ? 'success' : 'danger' }}">
                                            {{ $attendance->status }}
                                        </span>
                                    </td>
                                    <td>{{ $attendance->remarks }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center">No attendance records found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
