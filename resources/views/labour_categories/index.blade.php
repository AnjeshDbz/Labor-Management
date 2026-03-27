@extends('layouts.admin')

@section('header', 'Labour Categories')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title">Category List</h3>
        <div class="card-tools">
            <a href="{{ route('labour-categories.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus mr-1"></i> Add Category
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="categories-table" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Workers Count</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>{{ $category->name }}</td>
                        <td><span class="badge badge-info">{{ $category->labours_count }}</span></td>
                        <td>
                            <a href="{{ route('labour-categories.edit', $category->id) }}" class="btn btn-warning btn-xs"><i class="fas fa-edit"></i> Edit</a>
                            <form action="{{ route('labour-categories.destroy', $category->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Are you sure you want to delete this category?')"><i class="fas fa-trash"></i> Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $categories->links() }}
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#categories-table').DataTable({
            "responsive": true,
            "autoWidth": false,
            "paging": false,
            "searching": true,
            "info": false
        });
    });
</script>
@endsection
