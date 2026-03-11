@extends('layouts.admin')

@section('header', 'Edit Advance Record')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card card-warning shadow-sm">
            <div class="card-header">
                <h3 class="card-title">Edit Advance Payment</h3>
            </div>
            <form action="{{ route('advances.update', $advance->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label for="labour_id">Labour</label>
                        <select name="labour_id" class="form-control @error('labour_id') is-invalid @enderror" id="labour_id" required>
                            @foreach($labours as $labour)
                                <option value="{{ $labour->id }}" {{ old('labour_id', $advance->labour_id) == $labour->id ? 'selected' : '' }}>{{ $labour->name }}</option>
                            @endforeach
                        </select>
                        @error('labour_id') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label for="amount">Amount</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">₹</span>
                            </div>
                            <input type="number" step="0.01" name="amount" class="form-control @error('amount') is-invalid @enderror" id="amount" value="{{ old('amount', $advance->amount) }}" required>
                        </div>
                        @error('amount') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label for="date">Date</label>
                        <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" id="date" value="{{ old('date', $advance->date) }}" required>
                        @error('date') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label for="remarks">Remarks</label>
                        <textarea name="remarks" class="form-control @error('remarks') is-invalid @enderror" id="remarks" rows="2">{{ old('remarks', $advance->remarks) }}</textarea>
                        @error('remarks') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-warning">Update Record</button>
                    <a href="{{ route('advances.index') }}" class="btn btn-default float-right">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
