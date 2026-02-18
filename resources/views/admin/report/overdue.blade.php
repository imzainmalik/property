@extends('layouts.adminLayout')
@section('content')
    <div class="content-card">
        <div class="container-fluid p-0">
            <div class="page-title">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <div class="content">
                            <h3>Overdue Report ({{ $month }}/{{ $year }})</h3>
                            <p>Manage Overdue Report.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="primary-card">

                        <div class="card">
                            <div class="orderTable table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Property</th>
                                            <th>Tenant</th>
                                            <th>Invoice</th>
                                            <th>Outstanding</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($overdues as $inv)
                                            <tr>
                                                <td>{{ $inv->lease->tenancy->unit->property->name }}</td>
                                                <td>{{ $inv->lease->tenancy->tenant->name }}</td>
                                                <td>{{ $inv->invoice_number }}</td>
                                                <td>${{ $inv->amount - $inv->paid_amount }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <h5>Total Overdue: ${{ $totalOverdue }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
