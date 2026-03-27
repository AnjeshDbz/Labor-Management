@extends('layouts.admin')

@section('header', 'Expense Management')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">Filter Expenses</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('expenses.index') }}" method="GET" class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Project / Site</label>
                            <select name="project_id" class="form-control">
                                <option value="">All Projects</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Category</label>
                            <select name="category" class="form-control">
                                <option value="">All Categories</option>
                                <option value="Material" {{ request('category') == 'Material' ? 'selected' : '' }}>Material</option>
                                <option value="Labour" {{ request('category') == 'Labour' ? 'selected' : '' }}>Labour</option>
                                <option value="Transport" {{ request('category') == 'Transport' ? 'selected' : '' }}>Transport</option>
                                <option value="Equipment" {{ request('category') == 'Equipment' ? 'selected' : '' }}>Equipment</option>
                                <option value="Miscellaneous" {{ request('category') == 'Miscellaneous' ? 'selected' : '' }}>Miscellaneous</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>From Date</label>
                            <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>To Date</label>
                            <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>&nbsp;</label><br>
                            <button type="submit" class="btn btn-primary">Filter</button>
                            <a href="{{ route('expenses.index') }}" class="btn btn-secondary">Reset</a>
                            <a href="{{ route('expenses.export', request()->all()) }}" class="btn btn-success"><i class="fas fa-file-csv"></i> Export</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header">
                <h3 class="card-title">Expense List</h3>
                <div class="card-tools">
                    <span class="mr-3 text-bold">Total Expense: ₹ {{ number_format($total_expense, 2) }}</span>
                    <a href="{{ route('expenses.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus mr-1"></i> Add Expense
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="expenses-table" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Project</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Amount</th>
                                <th>Receipt</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($expenses as $expense)
                            <tr>
                                <td>{{ date('d M Y', strtotime($expense->date)) }}</td>
                                <td>{{ $expense->project->name }}</td>
                                <td>{{ $expense->title }}</td>
                                <td><span class="badge badge-info">{{ $expense->category }}</span></td>
                                <td>₹ {{ number_format($expense->amount, 2) }}</td>
                                <td>
                                    @if($expense->receipt_path)
                                        <a href="{{ asset('storage/' . $expense->receipt_path) }}" target="_blank" class="btn btn-info btn-xs">View</a>
                                    @else
                                        <span class="text-muted">No Receipt</span>
                                    @endif
                                </td>
                                <td class="d-flex">
                                    @if(Auth::user()->isAdmin())
                                    <a href="{{ route('expenses.edit', $expense->id) }}" class="btn btn-warning btn-xs mr-1"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('expenses.destroy', $expense->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Are you sure you want to delete this expense?')"><i class="fas fa-trash"></i></button>
                                    </form>
                                    @else
                                    <span class="text-muted small">No Actions</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    {{ $expenses->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#expenses-table').DataTable({
            responsive: true,
            paging: false, // Since Laravel pagination is used
            searching: false,
            info: false
        });
    });
</script>
@endsection
