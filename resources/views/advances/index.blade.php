@extends('layouts.admin')

@section('header', 'Advance Payments')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title">Advance Payment Records</h3>
        <div class="card-tools">
            <a href="{{ route('advances.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus mr-1"></i> record Advance
            </a>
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
                        <th>Remarks</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($advances as $advance)
                    <tr>
                        <td>{{ $advance->labour->name }}</td>
                        <td>₹ {{ number_format($advance->amount, 2) }}</td>
                        <td>{{ date('d-m-Y', strtotime($advance->date)) }}</td>
                        <td>{{ $advance->remarks }}</td>
                        <td>
                            <a href="{{ route('advances.edit', $advance->id) }}" class="btn btn-warning btn-xs"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('advances.destroy', $advance->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Are you sure you want to delete this record?')"><i class="fas fa-trash"></i></button>
                            </form>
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
