@extends('layouts.adminLayout')

@section('content')
    <div class="content-card">
        <div class="container-fluid p-0">
            <div class="page-title">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <div class="content">
                            <h3>Billing Management</h3>
                            <p>Manage Billing.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="primary-card">
                        <div class="orderTable table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Invoice #</th>
                                        <th>Tenant</th>
                                        <th>Property</th>
                                        <th>Amount</th>
                                        <th>Balance</th>
                                        <th>Status</th>
                                        <th>Due</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($invoices as $invoice) 
                                        <tr>
                                            <td>#{{ $invoice->invoice_number }}</td>
                                            <td>{{ $invoice->lease->tenancy->tenant->name ?? '--' }}</td>
                                            <td>{{ $invoice->lease->tenancy->unit->property->name ?? '--' }}</td>
                                            <td>${{ $invoice->amount }}</td>
                                            <td>${{ $invoice->balance }}</td>
                                            <td>
                                                <span
                                                    class="badge bg-{{ $invoice->status == 'paid' ? 'success' : ($invoice->status == 'overdue' ? 'danger' : 'warning') }}">
                                                    {{ ucfirst($invoice->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $invoice->due_date->format('d M Y') }}</td>
                                            <td>
                                                <a href="{{ route('admin.billing.show', $invoice) }}"
                                                    class="btn btn-sm btn-primary">View</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{ $invoices->links() }}
@endsection
