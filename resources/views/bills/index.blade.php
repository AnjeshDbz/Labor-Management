@extends('layouts.admin')

@section('header', 'Bill Management')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">Filter Bills</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('bills.index') }}" method="GET" class="row">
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
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="">All Statuses</option>
                                <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                                <option value="Partial" {{ request('status') == 'Partial' ? 'selected' : '' }}>Partial</option>
                                <option value="Paid" {{ request('status') == 'Paid' ? 'selected' : '' }}>Paid</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Search Bill No.</label>
                            <input type="text" name="bill_number" class="form-control" placeholder="Search Bill No." value="{{ request('bill_number') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>&nbsp;</label><br>
                            <button type="submit" class="btn btn-primary">Filter</button>
                            <a href="{{ route('bills.index') }}" class="btn btn-secondary">Reset</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3">
                <div class="small-box bg-info shadow-sm">
                    <div class="inner">
                        <h3>₹ {{ number_format($total_amount, 2) }}</h3>
                        <p>Total Bill Amount</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="small-box bg-blue shadow-sm text-white">
                    <div class="inner">
                        <h3>₹ {{ number_format($total_tds, 2) }}</h3>
                        <p>Total TDS (1%)</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-cut"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="small-box bg-success shadow-sm">
                    <div class="inner">
                        <h3>₹ {{ number_format($total_paid, 2) }}</h3>
                        <p>Total Paid Amount</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="small-box bg-danger shadow-sm">
                    <div class="inner">
                        <h3>₹ {{ number_format($total_pending, 2) }}</h3>
                        <p>Total Pending Amount</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header">
                <h3 class="card-title">Bill Record List</h3>
                <div class="card-tools">
                    <a href="{{ route('bills.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus mr-1"></i> Add Bill Record
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="bills-table" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Bill No.</th>
                                <th>Project</th>
                                <th>Total Amount</th>
                                <th>TDS (1%)</th>
                                <th>Paid</th>
                                <th>Pending</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bills as $bill)
                            <tr>
                                <td>{{ date('d M Y', strtotime($bill->bill_date)) }}</td>
                                <td>{{ $bill->bill_number }}</td>
                                <td>{{ $bill->project->name }}</td>
                                <td>₹ {{ number_format($bill->total_amount, 2) }}</td>
                                <td class="text-secondary">₹ {{ number_format($bill->tds_amount, 2) }}</td>
                                <td class="text-success">₹ {{ number_format($bill->paid_amount, 2) }}</td>
                                <td class="text-danger">₹ {{ number_format($bill->pending_amount, 2) }}</td>
                                <td>
                                    <span class="badge badge-{{ $bill->status == 'Paid' ? 'success' : ($bill->status == 'Partial' ? 'warning' : 'danger') }}">
                                        {{ $bill->status }}
                                    </span>
                                </td>
                                <td class="d-flex">
                                    <a href="{{ route('bills.edit', $bill->id) }}" class="btn btn-warning btn-xs mr-1"><i class="fas fa-edit"></i></a>
                                    @if(Auth::user()->isAdmin())
                                    <form action="{{ route('bills.destroy', $bill->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Are you sure you want to delete this bill record?')"><i class="fas fa-trash"></i></button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    {{ $bills->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#bills-table').DataTable({
            responsive: true,
            paging: false,
            searching: false,
            info: false,
            order: [[0, 'desc']]
        });
    });
</script>
@endsection
