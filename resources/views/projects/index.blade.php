@extends('layouts.admin')

@section('header', 'Projects / Sites')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title">Project List</h3>
        <div class="card-tools">
            <a href="{{ route('projects.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus mr-1"></i> Add Project
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="projects-table" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Labours</th>
                        <th>Start Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($projects as $project)
                    <tr>
                        <td>{{ $project->name }}</td>
                        <td>{{ $project->location ?? 'N/A' }}</td>
                        <td>
                            @if($project->status == 'Active')
                                <span class="badge badge-success">Active</span>
                            @elseif($project->status == 'Completed')
                                <span class="badge badge-info">Completed</span>
                            @else
                                <span class="badge badge-warning">On Hold</span>
                            @endif
                        </td>
                        <td>{{ $project->labours_count }}</td>
                        <td>{{ $project->start_date ? date('d M Y', strtotime($project->start_date)) : 'N/A' }}</td>
                        <td>
                            <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-warning btn-xs"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('projects.destroy', $project->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Are you sure you want to delete this project?')"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            {{ $projects->links() }}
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
        $('#projects-table').DataTable({
            "responsive": true,
            "autoWidth": false,
            "paging": false, // Disable DataTables paging since we use Laravel pagination
            "info": false,
            "searching": true
        });
    });
</script>
@endsection
