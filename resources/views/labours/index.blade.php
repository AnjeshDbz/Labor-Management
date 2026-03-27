@extends('layouts.admin')

@section('header', 'Labours')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title">Labour List</h3>
        <div class="card-tools">
            <a href="{{ route('labours.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus mr-1"></i> Add Labour
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="labours-table" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Site / Project</th>
                        <th>Wage / Day</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($labours as $labour)
                    <tr>
                        <td>
                            @if($labour->profile_photo)
                                <img src="{{ $labour->profile_photo }}" alt="Photo" class="img-circle elevation-2" style="width: 40px; height: 40px; object-fit: cover;">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($labour->name) }}&color=7F9CF5&background=EBF4FF" alt="Photo" class="img-circle elevation-2" style="width: 40px; height: 40px;">
                            @endif
                        </td>
                        <td>{{ $labour->name }}</td>
                        <td>
                            <span class="badge badge-primary">{{ $labour->category->name ?? 'N/A' }}</span>
                        </td>
                        <td>
                            @if($labour->project)
                                <span class="badge badge-info">{{ $labour->project->name }}</span>
                            @else
                                <span class="text-muted">No Site Linked</span>
                            @endif
                        </td>
                        <td>₹ {{ number_format($labour->per_day_salary, 2) }}</td>
                        <td>{{ $labour->phone }}</td>
                        <td>
                            <a href="{{ route('labours.show', $labour->id) }}" class="btn btn-info btn-xs"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('labours.edit', $labour->id) }}" class="btn btn-warning btn-xs"><i class="fas fa-edit"></i></a>
                            @if(Auth::user()->isAdmin())
                            <form action="{{ route('labours.destroy', $labour->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Are you sure you want to delete this labour?')"><i class="fas fa-trash"></i></button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css">
@endsection

@section('scripts')
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>
<script>
    $(document).ready(function() {
        $('#labours-table').DataTable({
            "responsive": true,
            "autoWidth": false,
        });
    });
</script>
@endsection
