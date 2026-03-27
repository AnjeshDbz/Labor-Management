@extends('layouts.admin')

@section('header', 'Wage Payments')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title">Payment History</h3>
        <div class="card-tools">
            <a href="{{ route('wages.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus mr-1"></i> Add Payment
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="wages-table" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Labour Name</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($wages as $wage)
                    <tr>
                        <td>{{ $wage->labour->name }}</td>
                        <td>₹ {{ number_format($wage->amount, 2) }}</td>
                        <td>{{ date('d M Y', strtotime($wage->payment_date)) }}</td>
                        <td>
                            <span class="badge badge-{{ $wage->payment_status == 'Paid' ? 'success' : 'warning' }}">
                                {{ $wage->payment_status }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('wages.edit', $wage->id) }}" class="btn btn-warning btn-xs"><i class="fas fa-edit"></i></a>
                            @if(Auth::user()->isAdmin())
                            <form action="{{ route('wages.destroy', $wage->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Are you sure you want to delete this payment record?')"><i class="fas fa-trash"></i></button>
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
        $('#wages-table').DataTable({
            "responsive": true,
            "autoWidth": false,
        });
    });
</script>
@endsection
