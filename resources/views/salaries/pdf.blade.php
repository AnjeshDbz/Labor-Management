<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Salary Slip - {{ $labour->name }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; margin: 0; padding: 20px; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 20px; }
        .title { font-size: 20px; font-weight: bold; margin-bottom: 5px; }
        .subtitle { color: #666; }
        .info-table { width: 100%; margin-bottom: 20px; }
        .info-table td { padding: 5px 0; }
        .salary-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .salary-table th, .salary-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .salary-table th { background-color: #f8f9fa; }
        .text-right { text-align: right; }
        .footer { margin-top: 50px; }
        .signature { text-align: right; margin-top: 30px; border-top: 1px solid #333; display: inline-block; width: 200px; float: right; }
        .net-payable { font-size: 18px; font-weight: bold; background-color: #eee; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">LABOUR MANAGEMENT SYSTEM</div>
        <div class="subtitle">Salary Slip for {{ date('F Y', strtotime($month)) }}</div>
    </div>

    <table class="info-table">
        <tr>
            <td width="20%"><strong>Worker Name:</strong></td>
            <td width="30%">{{ $labour->name }}</td>
            <td width="20%"><strong>Worker ID:</strong></td>
            <td width="30%">{{ str_pad($labour->id, 5, '0', STR_PAD_LEFT) }}</td>
        </tr>
        <tr>
            <td><strong>Category:</strong></td>
            <td>{{ $labour->category->name ?? 'N/A' }}</td>
            <td><strong>Phone:</strong></td>
            <td>{{ $labour->phone }}</td>
        </tr>
        <tr>
            <td><strong>Daily Wage:</strong></td>
            <td>&#8377; {{ number_format($perDaySalary, 2) }}</td>
            <td><strong>Reporting Period:</strong></td>
            <td>{{ $startDate->format('d/m/Y') }} - {{ $endDate->format('d/m/Y') }}</td>
        </tr>
    </table>

    <table class="salary-table">
        <thead>
            <tr>
                <th>Earnings / Deductions</th>
                <th class="text-right">Unit / Hours</th>
                <th class="text-right">Rate</th>
                <th class="text-right">Amount (&#8377;)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Working Days (Present)</td>
                <td class="text-right">{{ $workingDays }}</td>
                <td class="text-right">{{ number_format($perDaySalary, 2) }}</td>
                <td class="text-right">{{ number_format($workingDays * $perDaySalary, 2) }}</td>
            </tr>
            <tr>
                <td>Overtime (OT) Days</td>
                <td class="text-right">{{ number_format($otDays, 2) }}</td>
                <td class="text-right">{{ number_format($perDaySalary, 2) }}</td>
                <td class="text-right">{{ number_format($otDays * $perDaySalary, 2) }}</td>
            </tr>
            <tr style="font-weight: bold;">
                <td colspan="3">Gross Total Earnings ({{ number_format($totalDays, 2) }} Days)</td>
                <td class="text-right">{{ number_format($grossSalary, 2) }}</td>
            </tr>
            <tr style="color: red;">
                <td>Advance Payment Deductions</td>
                <td colspan="2"></td>
                <td class="text-right">-{{ number_format($totalAdvances, 2) }}</td>
            </tr>
        </tbody>
        <tfoot>
            <tr class="net-payable">
                <td colspan="3">NET PAYABLE AMOUNT</td>
                <td class="text-right">{{ number_format($netSalary, 2) }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p><strong>Note:</strong> OT Days = Total OT Hours ({{ number_format($totalOtHours, 1) }}h) divided by 8.</p>
        <div class="signature">
            Authorized Signatory
        </div>
    </div>
</body>
</html>
