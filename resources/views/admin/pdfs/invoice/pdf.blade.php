<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Invoice PDF</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
            color: #333;
        }

        .container {
            width: 100%;
        }

        .header {
            width: 100%;
            margin-bottom: 20px;
        }

        .company-info {
            float: left;
        }

        .invoice-info {
            float: right;
            text-align: right;
        }

        .clear {
            clear: both;
        }

        .section {
            margin-top: 25px;
        }

        .box {
            border: 1px solid #ddd;
            padding: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table th {
            background: #f2f2f2;
            text-align: left;
            padding: 8px;
            border: 1px solid #ddd;
        }

        table td {
            padding: 8px;
            border: 1px solid #ddd;
        }

        .text-right {
            text-align: right;
        }

        .total-box {
            margin-top: 20px;
            float: right;
            width: 40%;
        }

        .status-paid {
            color: green;
            font-weight: bold;
        }

        .status-overdue {
            color: red;
            font-weight: bold;
        }

        .footer {
            margin-top: 60px;
            font-size: 11px;
            text-align: center;
            color: #888;
        }
    </style>
</head>

<body>

    @php
        $paidAmount = $invoice->payments->sum('amount');
        $balance = $invoice->amount - $paidAmount;
    @endphp

    <div class="container">

        <!-- HEADER -->
        <div class="header">
            <div class="company-info">
                <h2>Your Company Name</h2>
                <p>
                    123 Business Street<br>
                    City, Country<br>
                    Phone: +123456789
                </p>
            </div>

            <div class="invoice-info">
                <h2>INVOICE</h2>
                <p>
                    Invoice #: {{ $invoice->invoice_number }}<br>
                    Issue Date: {{ \Carbon\Carbon::parse($invoice->issue_date)->format('d M Y') }}<br>
                    Due Date: {{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}<br>

                    Status:
                    <span class="{{ $invoice->status == 'paid' ? 'status-paid' : 'status-overdue' }}">
                        {{ ucfirst($invoice->status) }}
                    </span>
                </p>
            </div>

            <div class="clear"></div>
        </div>

        <!-- TENANT -->
        <div class="section">
            <h4>Billed To:</h4>
            <div class="box">
                <strong>{{ $invoice->tenancy->tenant->name ?? '' }}</strong><br>
                {{ $invoice->tenancy->tenant->email ?? '' }}<br>
                {{ $invoice->tenancy->tenant->phone ?? '' }}
            </div>
        </div>

        <!-- PROPERTY -->
        <div class="section">
            <h4>Property Details:</h4>
            <div class="box">
                {{ $invoice->tenancy->property->name ?? '' }}<br>
                {{ $invoice->tenancy->property->address ?? '' }}<br>
                Lease:
                {{ $invoice->lease->start_date ?? '' }}
                -
                {{ $invoice->lease->end_date ?? '' }}
            </div>
        </div>

        <!-- INVOICE TABLE -->
        <div class="section">
            <table>
                <thead>
                    <tr>
                        <th>Description</th>
                        <th width="120" class="text-right">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Monthly Rent</td>
                        <td class="text-right">
                            ${{ number_format($invoice->amount, 2) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- TOTALS -->
        <div class="total-box">
            <table>
                <tr>
                    <td>Total:</td>
                    <td class="text-right">${{ number_format($invoice->amount, 2) }}</td>
                </tr>
                <tr>
                    <td>Paid:</td>
                    <td class="text-right">${{ number_format($paidAmount, 2) }}</td>
                </tr>
                <tr>
                    <td><strong>Balance:</strong></td>
                    <td class="text-right">
                        <strong>${{ number_format($balance, 2) }}</strong>
                    </td>
                </tr>
            </table>
        </div>

        <div class="clear"></div>

        <!-- FOOTER -->
        <div class="footer">
            This is a computer-generated invoice. No signature required.
        </div>

    </div>

</body>

</html>
