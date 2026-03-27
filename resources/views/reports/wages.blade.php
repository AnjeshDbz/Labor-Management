@extends('layouts.admin')

@section('header', 'Wage Payment Report')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title">Wage Payments from {{ request('start_date') }} to {{ request('end_date') }}</h3>
        <div class="card-tools">
            <a href="{{ url()->full() . (parse_url(url()->full(), PHP_URL_QUERY) ? '&' : '?') . 'export=csv' }}" class="btn btn-success btn-sm">
                <i class="fas fa-file-csv mr-1"></i> Export CSV
            </a>
            <a href="{{ route('reports.index') }}" class="btn btn-default btn-sm ml-2">Back</a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped datatable">
                <thead>
                    <tr>
                        <th>Labour Name</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($wages as $wage)
                    <tr>
                        <td>{{ $wage->labour->name }}</td>
                        <td>₹ {{ number_format($wage->amount, 2) }}</td>
                        <td>{{ date('d-m-Y', strtotime($wage->payment_date)) }}</td>
                        <td>
                            <span class="badge badge-{{ $wage->payment_status == 'Paid' ? 'success' : 'warning' }}">
                                {{ $wage->payment_status }}
                            </span>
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
        $('.datatable').DataTable({
            responsive: true
        });
    });
</script>
@endsection
