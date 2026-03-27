@extends('layouts.admin')

@section('header', 'Labour Attendance')

@section('content')
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('attendance.index') }}" method="GET" class="form-inline">
            <div class="form-group mr-3">
                <label for="date" class="mr-2">Date:</label>
                <input type="date" name="date" id="date" class="form-control" value="{{ $date }}" onchange="this.form.submit()">
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title">Attendance Marking for {{ date('d M Y', strtotime($date)) }}</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('attendance.bulk') }}" method="POST">
            @csrf
            <input type="hidden" name="date" value="{{ $date }}">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Labour Name</th>
                            <th>Category</th>
                            <th>Attendance</th>
                            <th style="width: 150px;">OT (Hours)</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($labours as $index => $labour)
                        @php
                            $attendance = $labour->attendances->first();
                            $status = $attendance ? $attendance->status : 'Present';
                        @endphp
                        <tr>
                            <td>{{ $labour->name }}</td>
                            <td><span class="badge badge-primary">{{ $labour->category->name ?? 'N/A' }}</span></td>
                            <td>
                                <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                    <label class="btn btn-outline-success btn-sm {{ $status == 'Present' ? 'active' : '' }}">
                                        <input type="radio" name="attendance[{{ $index }}][status]" value="Present" {{ $status == 'Present' ? 'checked' : '' }} onchange="markAttendance({{ $labour->id }}, 'Present')"> P
                                    </label>
                                    <label class="btn btn-outline-danger btn-sm {{ $status == 'Absent' ? 'active' : '' }}">
                                        <input type="radio" name="attendance[{{ $index }}][status]" value="Absent" {{ $status == 'Absent' ? 'checked' : '' }} onchange="markAttendance({{ $labour->id }}, 'Absent')"> A
                                    </label>
                                </div>
                                <input type="hidden" name="attendance[{{ $index }}][labour_id]" value="{{ $labour->id }}">
                            </td>
                            <td>
                                <input type="number" step="0.5" name="attendance[{{ $index }}][overtime_hours]" class="form-control form-control-sm ot-input" data-labour-id="{{ $labour->id }}" value="{{ $attendance ? $attendance->overtime_hours : 0 }}" min="0" max="24" onchange="markAttendance({{ $labour->id }}, null)">
                            </td>
                            <td>
                                <input type="text" name="attendance[{{ $index }}][remarks]" class="form-control form-control-sm" value="{{ $attendance ? $attendance->remarks : '' }}" placeholder="Optional remarks">
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center">No labours found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if(Auth::user()->isAdmin())
            <div class="mt-3">
                <button type="submit" class="btn btn-success">Save All Attendance</button>
            </div>
            @else
            <div class="mt-3 alert alert-info py-2">
                <i class="fas fa-info-circle mr-1"></i> Attendance once marked can only be edited by an Admin.
            </div>
            @endif
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function markAttendance(labourId, status) {
    const date = $('#date').val();
    const otValue = $(`.ot-input[data-labour-id="${labourId}"]`).val();
    
    // If status is null, it means only OT was changed, fetch current status
    if (status === null) {
        status = $(`input[name="attendance[${$(`.ot-input[data-labour-id="${labourId}"]`).attr('name').split('[')[1].split(']')[0]}][status]"]:checked`).val();
    }

    $.ajax({
        url: "{{ route('attendance.mark') }}",
        method: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            labour_id: labourId,
            date: date,
            status: status,
            overtime_hours: otValue
        },
        success: function(response) {
            console.log(response.message);
        },
        error: function(xhr) {
            alert('Error marking attendance.');
        }
    });
}
</script>
@endsection
