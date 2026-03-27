@extends('layouts.admin')

@section('header', 'Edit Bill Record')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card shadow-sm">
            <div class="card-header">
                <h3 class="card-title">Edit Bill Details</h3>
                <div class="card-tools">
                    <a href="{{ route('bills.index') }}" class="btn btn-default btn-sm">Back</a>
                </div>
            </div>
            <form action="{{ route('bills.update', $bill->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="project_id">Project / Site <span class="text-danger">*</span></label>
                                <select name="project_id" id="project_id" class="form-control @error('project_id') is-invalid @enderror" required>
                                    <option value="">Select Project</option>
                                    @foreach($projects as $project)
                                        <option value="{{ $project->id }}" {{ old('project_id', $bill->project_id) == $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                                    @endforeach
                                </select>
                                @error('project_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="bill_number">Bill Number <span class="text-danger">*</span></label>
                                <input type="text" name="bill_number" id="bill_number" class="form-control @error('bill_number') is-invalid @enderror" value="{{ old('bill_number', $bill->bill_number) }}" required placeholder="Ex: BILL/2024/001">
                                @error('bill_number')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="bill_date">Bill Date <span class="text-danger">*</span></label>
                                <input type="date" name="bill_date" id="bill_date" class="form-control @error('bill_date') is-invalid @enderror" value="{{ old('bill_date', $bill->bill_date) }}" required>
                                @error('bill_date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="total_amount">Total Amount <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">₹</span>
                                    </div>
                                    <input type="number" step="0.01" name="total_amount" id="total_amount" class="form-control @error('total_amount') is-invalid @enderror" value="{{ old('total_amount', $bill->total_amount) }}" required>
                                </div>
                                @error('total_amount')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="paid_amount">Paid Amount <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">₹</span>
                                    </div>
                                    <input type="number" step="0.01" name="paid_amount" id="paid_amount" class="form-control @error('paid_amount') is-invalid @enderror" value="{{ old('paid_amount', $bill->paid_amount) }}" required>
                                </div>
                                @error('paid_amount')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>TDS (1%) Cut</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">₹</span>
                                    </div>
                                    <input type="text" id="tds_amount_display" class="form-control" readonly value="{{ number_format($bill->tds_amount, 2, '.', '') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Status Preview</label>
                                <div id="status-preview">
                                    <span class="badge badge-{{ $bill->status == 'Paid' ? 'success' : ($bill->status == 'Partial' ? 'warning' : 'danger') }}">{{ $bill->status }}</span>
                                </div>
                                <small class="text-muted">Auto-calculated.</small>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="remarks">Remarks (Optional)</label>
                        <textarea name="remarks" id="remarks" class="form-control @error('remarks') is-invalid @enderror" rows="3">{{ old('remarks', $bill->remarks) }}</textarea>
                        @error('remarks')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-warning">Update Bill Record</button>
                    <a href="{{ route('bills.index') }}" class="btn btn-default">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        function updateStatus() {
            var total = parseFloat($('#total_amount').val()) || 0;
            var paid = parseFloat($('#paid_amount').val()) || 0;
            var tds = total * 0.01;
            
            $('#tds_amount_display').val(tds.toFixed(2));
            
            var preview = $('#status-preview');

            if (total <= 0) {
                preview.html('<span class="badge badge-secondary">Pending</span>');
                return;
            }

            if ((paid + tds) >= total) {
                preview.html('<span class="badge badge-success">Paid</span>');
            } else if (paid > 0) {
                preview.html('<span class="badge badge-warning">Partial</span>');
            } else {
                preview.html('<span class="badge badge-danger">Pending</span>');
            }
        }

        $('#total_amount, #paid_amount').on('input', updateStatus);
    });
</script>
@endsection
