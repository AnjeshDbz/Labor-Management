@extends('layouts.admin')

@section('header', 'Edit Wage Payment')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card card-warning shadow-sm">
            <div class="card-header">
                <h3 class="card-title">Update Payment Details</h3>
            </div>
            <form action="{{ route('wages.update', $wage->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label for="labour_id">Select Labour <span class="text-danger">*</span></label>
                        <select name="labour_id" id="labour_id" class="form-control select2 @error('labour_id') is-invalid @enderror" required>
                            @foreach($labours as $labour)
                                <option value="{{ $labour->id }}" {{ old('labour_id', $wage->labour_id) == $labour->id ? 'selected' : '' }}>
                                    {{ $labour->name }} ({{ $labour->category->name ?? 'No Category' }})
                                </option>
                            @endforeach
                        </select>
                        @error('labour_id') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label for="amount">Amount (₹) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="amount" class="form-control @error('amount') is-invalid @enderror" id="amount" value="{{ old('amount', $wage->amount) }}" required>
                        @error('amount') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label for="payment_date">Payment Date <span class="text-danger">*</span></label>
                        <input type="date" name="payment_date" class="form-control @error('payment_date') is-invalid @enderror" id="payment_date" value="{{ old('payment_date', $wage->payment_date) }}" required>
                        @error('payment_date') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label for="payment_status">Status <span class="text-danger">*</span></label>
                        <select name="payment_status" id="payment_status" class="form-control @error('payment_status') is-invalid @enderror" required>
                            <option value="Pending" {{ old('payment_status', $wage->payment_status) == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Paid" {{ old('payment_status', $wage->payment_status) == 'Paid' ? 'selected' : '' }}>Paid</option>
                        </select>
                        @error('payment_status') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label for="remarks">Remarks</label>
                        <textarea name="remarks" class="form-control @error('remarks') is-invalid @enderror" id="remarks" rows="2">{{ old('remarks', $wage->remarks) }}</textarea>
                        @error('remarks') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-warning">Update Payment</button>
                    <a href="{{ route('wages.index') }}" class="btn btn-default float-right">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container .select2-selection--single {
        height: 38px !important;
    }
</style>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('.select2').select2({
            theme: 'bootstrap4',
            width: '100%'
        });
    });
</script>
@endsection
