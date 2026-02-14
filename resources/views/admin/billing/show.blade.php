@extends('layouts.adminLayout')

@section('content')
    @php
        $paidAmount = $invoice->payments->sum('amount');
        $totalAmount = $invoice->amount;
        $balance = $totalAmount - $paidAmount;
        $percentage = $totalAmount > 0 ? ($paidAmount / $totalAmount) * 100 : 0;
        $isOverdue = \Carbon\Carbon::parse($invoice->due_date)->isPast() && $invoice->status != 'paid';
        $overdueDays = $isOverdue ? \Carbon\Carbon::parse($invoice->due_date)->diffInDays(now()) : 0;
    @endphp

    <div class="card shadow border-0 rounded-4">
        <div class="card-body p-4">

            <!-- TOP HEADER -->
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

                <div>
                    <h3 class="fw-bold mb-1">
                        Invoice #{{ $invoice->invoice_number }}
                    </h3>
                    <small class="text-muted">
                        Issued on {{ \Carbon\Carbon::parse($invoice->issue_date)->format('d M Y') }}
                    </small>
                </div>

                <div class="text-end">
                    <span
                        class="badge px-3 py-2 fs-6
                    @if ($invoice->status == 'paid') bg-success
                    @elseif($isOverdue) bg-danger
                    @else bg-warning text-dark @endif">
                        {{ ucfirst($invoice->status) }}
                    </span>

                    @if ($isOverdue)
                        <div class="text-danger small mt-1">
                            {{ $overdueDays }} days overdue
                        </div>
                    @endif
                </div>

            </div>

            <!-- SUMMARY CARDS -->
            <div class="row g-3 mb-4">

                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-light border">
                        <small class="text-muted">Total Amount</small>
                        <h4 class="fw-bold mb-0">${{ number_format($totalAmount, 2) }}</h4>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-success bg-opacity-10 border border-success">
                        <small class="text-white">Paid</small>
                        <h4 class="fw-bold text-success mb-0 text-white">
                            ${{ number_format($paidAmount, 2) }}
                        </h4>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-danger bg-opacity-10 border border-danger">
                        <small class="text-danger text-white">Remaining Balance</small>
                        <h4 class="fw-bold text-danger mb-0 text-white">
                            ${{ number_format($balance, 2) }}
                        </h4>
                    </div>
                </div>

            </div>

            <!-- PAYMENT PROGRESS -->
            <div class="mb-4">
                <label class="small text-muted">Payment Progress</label>
                <div class="progress" style="height:10px;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ $percentage }}%">
                    </div>
                </div>
                <small class="text-muted">{{ round($percentage) }}% paid</small>
            </div>

            <hr>

            <!-- TENANT & PROPERTY -->
            <div class="row mb-4">

                <div class="col-md-6">
                    <h6 class="fw-semibold mb-3">Tenant Information</h6>
                    <div class="bg-light p-3 rounded-3">
                        <p class="mb-1 fw-semibold">
                            <i class="fa fa-user me-2"></i>
                            {{ $invoice->tenancy->tenant->name ?? '' }}
                        </p>
                        <p class="mb-1 text-muted">
                            <i class="fa fa-envelope me-2"></i>
                            {{ $invoice->tenancy->tenant->email ?? '' }}
                        </p>
                        <p class="mb-0 text-muted">
                            <i class="fa fa-phone me-2"></i>
                            {{ $invoice->tenancy->tenant->phone ?? '' }}
                        </p>
                    </div>
                </div>

                <div class="col-md-6">
                    <h6 class="fw-semibold mb-3">Property Information</h6>
                    <div class="bg-light p-3 rounded-3">
                        <p class="mb-1 fw-semibold">
                            <i class="fa fa-building me-2"></i>
                            {{ $invoice->tenancy->property->name ?? '' }}
                        </p>
                        <p class="mb-1 text-muted">
                            <i class="fa fa-map-marker me-2"></i>
                            {{ $invoice->tenancy->property->address ?? '' }}
                        </p>
                        <p class="mb-0 text-muted">
                            Lease:
                            {{ $invoice->lease->start_date ?? '' }}
                            -
                            {{ $invoice->lease->end_date ?? '' }}
                        </p>
                    </div>
                </div>

            </div>

            <!-- INVOICE DETAILS TABLE -->
            <div class="table-responsive mb-4">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Description</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Monthly Rent</td>
                            <td class="text-end fw-semibold">
                                ${{ number_format($invoice->amount, 2) }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- DUE DATE -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h6 class="fw-semibold mb-1">Due Date</h6>
                    <span class="{{ $isOverdue ? 'text-danger fw-bold' : 'fw-semibold' }}">
                        {{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}
                    </span>
                </div>
            </div>

            <hr>

            <!-- ACTION BUTTONS -->
            <div class="d-flex justify-content-end gap-2 flex-wrap">

                <a href="{{ route('admin.invoices.pdf', $invoice->id) }}"
                    class="btn btn-outline-primary rounded-pill px-4">
                    <i class="fa fa-download me-1"></i> Download PDF
                </a>

               {{-- @if ($invoice->status != 'paid')
                    <a href="{{ route('admin.invoices.markPaid', $invoice->id) }}"
                        class="btn btn-success rounded-pill px-4">
                        <i class="fa fa-check-circle me-1"></i> Mark as Paid
                    </a>
                @endif

               <a href="{{ route('admin.invoices.index') }}" class="btn btn-dark rounded-pill px-4">
                    Back
                </a> --}}

            </div>

        </div>
    </div>
@endsection
