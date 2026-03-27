@extends('layouts.admin')

@section('header', 'Salary Details')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title">
                    <i class="fas fa-file-invoice-dollar mr-2"></i>
                    Salary Calculation for {{ $labour->name }}
                </h3>
                <div class="card-tools">
                    <span class="badge badge-light p-2">{{ date('F Y', strtotime($month)) }}</span>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6 border-right">
                        <h5>Worker Information</h5>
                        <p class="mb-1"><strong>Name:</strong> {{ $labour->name }}</p>
                        <p class="mb-1"><strong>Category:</strong> {{ $labour->category->name ?? 'N/A' }}</p>
                        <p class="mb-1"><strong>Phone:</strong> {{ $labour->phone }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5>Calculation Basis</h5>
                        <p class="mb-1"><strong>Per Day Salary:</strong> ₹ {{ number_format($perDaySalary, 2) }}</p>
                        <p class="mb-1"><strong>OT Rule:</strong> 8 Hours = 1 Day</p>
                    </div>
                </div>

                <hr>

                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th class="text-right">Quantity / Hours</th>
                            <th class="text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Total Working Days (Present)</td>
                            <td class="text-right">{{ $workingDays }} Days</td>
                            <td class="text-right">₹ {{ number_format($workingDays * $perDaySalary, 2) }}</td>
                        </tr>
                        <tr>
                            <td>Overtime (OT) Hours</td>
                            <td class="text-right">{{ number_format($totalOtHours, 1) }} Hours</td>
                            <td class="text-right">/</td>
                        </tr>
                        <tr>
                            <td>Converted OT Days (Hours / 8)</td>
                            <td class="text-right">{{ number_format($otDays, 2) }} Days</td>
                            <td class="text-right">₹ {{ number_format($otDays * $perDaySalary, 2) }}</td>
                        </tr>
                        <tr class="font-weight-bold">
                            <td>Gross Total ({{ number_format($totalDays, 2) }} Days)</td>
                            <td class="text-right"></td>
                            <td class="text-right">₹ {{ number_format($grossSalary, 2) }}</td>
                        </tr>
                        <tr class="text-danger">
                            <td>Advance Payment Deductions</td>
                            <td class="text-right"></td>
                            <td class="text-right">- ₹ {{ number_format($totalAdvances, 2) }}</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr class="h5 bg-light">
                            <th>Net Payable Amount</th>
                            <th></th>
                            <th class="text-right text-success">₹ {{ number_format($netSalary, 2) }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div class="card-footer">
                <a href="{{ route('salaries.pdf', ['labour' => $labour->id, 'month' => $month]) }}" class="btn btn-success">
                    <i class="fas fa-file-pdf mr-1"></i> Download PDF Slip
                </a>
                
                <button onclick="shareSalary()" class="btn btn-info float-right">
                    <i class="fas fa-share-alt mr-1"></i> Share Details
                </button>
                
                <a href="{{ route('salaries.index', ['month' => $month]) }}" class="btn btn-default mr-2 float-right">Back</a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function shareSalary() {
    const text = `Salary for {{ $labour->name }} - {{ date('M Y', strtotime($month)) }}
-----------------------------------
Working Days: {{ $workingDays }}
OT Days: {{ number_format($otDays, 2) }}
Total Days: {{ number_format($totalDays, 2) }}
Per Day Wage: ₹ {{ number_format($perDaySalary, 2) }}
Gross: ₹ {{ number_format($grossSalary, 2) }}
Advances: -₹ {{ number_format($totalAdvances, 2) }}
-----------------------------------
Net Payable: ₹ {{ number_format($netSalary, 2) }}`;

    if (navigator.share) {
        navigator.share({
            title: 'Salary Slip Details',
            text: text
        }).catch(err => {
            alert('Sharing failed: ' + err);
        });
    } else {
        // Fallback: Copy to clipboard
        navigator.clipboard.writeText(text).then(() => {
            alert('Salary details copied to clipboard!');
        });
    }
}
</script>
@endsection
