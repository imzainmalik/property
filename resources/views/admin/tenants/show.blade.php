@extends('layouts.adminLayout')
@section('content')
    <div class="content-card">
        <div class="container-fluid p-0">
            <div class="page-title">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <div class="content">
                            <h3>{{ $tenant->name }} </h3>
                            <p>Manage Tenants profiles and history.</p>
                        </div>
                    </div>
                    <div class="col-md-5 text-center text-md-end">
                        {{-- <a href="javascript:;" class="btn btn-white btn-icon"><i class="fal fa-file-import"></i> Import</a> --}}
                        <a href="{{ route('admin.tenants.edit', $tenant->id) }}" class="btn btn-dark btn-icon"><i
                                class="fal fa-pencil">
                            </i> Edit Details</a>
                    </div>
                </div>
            </div>
            <div class="row">
                {{-- <div class="col-md-4">
                    <div class="total-cards total-cards-bg1">
                        <p>Property</p>
                        <h6>Maple Residency</h6>
                        <span>Across your portfolio</span>
                    </div>
                </div> --}}
                <div class="col-md-6">
                    <div class="total-cards total-cards-bg2">
                        <p>Lease Ends</p>
                        <h6>{{ $leaseEndDate ?? 'No lease found.' }}</h6>
                        @php
                            $endDate = \Carbon\Carbon::parse($leaseEndDate);
                            $daysRemaining = today()->diffInDays($endDate, false);
                        @endphp

                        {{-- Expiring Soon (0 to 30 days left) --}}
                        @if ($daysRemaining >= 0 && $daysRemaining <= 30)
                            <span class="badge badge-warning">Expiring Soon</span>
                        @endif

                        {{-- Already Expired --}}
                        @if ($daysRemaining < 0)
                            <span class="badge badge-danger">
                                Expired {{ abs($daysRemaining) }} days ago
                            </span>
                        @endif
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="total-cards total-cards-bg3">
                        <p>Next Due</p>
                        <h6>US${{ number_format($nextMonthDue ?? 0, 2) }}</h6>
                        <span>Due {{ $nextMonthDueDate->due_date ??'' }}</span>
                    </div>
                </div>
            </div>
            <div class="row">

                <div class="col-md-7">
                    <div class="primary-card">
                        <div class="primary-card-header">
                            <div class="row">
                                <div class="col-md-9">
                                    <h5>Recent Invoices</h5>
                                    <p>View status, download receipts, and stay ahead of due dates.</p>
                                </div>

                                <div class="col-md-3 text-md-end">
                                    <a href="javascript:;" class="btnsee">See All</a>
                                </div>

                            </div>
                        </div>
                        <div class="orderTable table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Month</th>
                                        <th>Amount</th>
                                        <th>Due</th>
                                        <th>Status</th>
                                        <th class="text-end">Download</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($tenancy?->invoices != null)
                                        @forelse($tenancy?->invoices ?? [] as $invoice)
                                            <tr>
                                                <td>{{ $invoice->due_date }}</td>
                                                <td>US${{ number_format($invoice->amount, 2) }}</td>
                                                <td><span class="date">2026-01-05</span></td>
                                                <td><span class="badge-table badge-red">{{ ucfirst($invoice->status) }}</span>
                                                </td>
                                                <td class="text-end">
                                                    <a href="javascript:;" class="btn btn-white btn-sm"><i
                                                            class="fal fa-download"></i> PDF</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="3">No data found.</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

                <div class="col-md-5">

                    <div class="primary-card family-card">
                        <div class="primary-card-header">
                            <div class="row">
                                <div class="col-md-11">
                                    <h5>Lease Expiring Soon </h5>
                                    <p>Renewal reminders and agreement actions.</p>
                                </div>

                            </div>
                        </div>

                        <div class="primary-card-body">
                            <div class="notes">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <div class="notiWrap">
                                            <i class="fal fa-receipt"></i>
                                            <div class="notiTxt">
                                                <h6>Rent due reminder</h6>
                                                <p>Invoice INV-9002 is due on 2026-01-05.</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4 text-md-end">
                                        <span class="badge-table badge-yellow">Attention</span>

                                    </div>
                                </div>
                            </div>
                            <div class="notes">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <div class="notiWrap">
                                            <i class="fal fa-wrench"></i>
                                            <div class="notiTxt">
                                                <h6>Maintenance update</h6>
                                                <p>WO-1102 is now In Progress.</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4 text-md-end">
                                        <span class="badge-table badge-purple">Update</span>

                                    </div>
                                </div>
                            </div>
                            <div class="notes">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <div class="notiWrap">
                                            <i class="fal fa-file-alt"></i>
                                            <div class="notiTxt">
                                                <h6>Lease reminder</h6>
                                                <p>Your lease ends on 2026-03-01. Renewal available.</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4 text-md-end">
                                        <span class="badge-table badge-yellow">Attention</span>

                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

                <div class="col-md-12">
                    <div class="primary-card">
                        <div class="primary-card-header">
                            <div class="row">
                                <div class="col-md-9">
                                    <h5>Maintenance</h5>
                                    <p>Raise a request, add details, and track status updates.</p>
                                </div>

                                <div class="col-md-3 text-md-end">
                                    <a href="javascript:;" class="btnsee">See All</a>
                                </div>

                            </div>
                        </div>

                        <div class="orderTable table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Property</th>
                                        <th>Category</th>
                                        <th>Status</th>
                                        <th>Priority</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($tenant->maintenanceRequests as $request)
                                        <tr>
                                            <td>{{ $request->property->name }}</td>
                                            <td>{{ ucfirst($request->category) }}</td>
                                            <td>{{ ucfirst($request->status) }}</td>
                                            <td>{{ ucfirst($request->priority) }}</td>
                                            <td>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="#">View</a></li>
                                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                                </ul>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4">No maintenance requests</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>




                    </div>
                </div>



                <div class="col-md-12">
                    <div class="primary-card">
                        <div class="primary-card-header">
                            <div class="row">
                                <div class="col-md-9">
                                    <h5>Tenant Audit logs</h5>
                                    {{-- <p>Raise a request, add details, and track status updates.</p> --}}
                                </div>

                                <div class="col-md-3 text-md-end">
                                    <a href="javascript:;" class="btnsee">See All</a>
                                </div>

                            </div>
                        </div>

                        <div class="orderTable table-responsive">
                            <div class="orderTable table-responsive">
                                <ul class="list-group">
                                    @foreach ($auditLogs as $log)
                                        <li class="list-group-item">
                                            <strong>{{ $log->action }}</strong>
                                            by {{ $log->user->name ?? 'System' }}
                                            on {{ $log->created_at->format('d M Y H:i') }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>




                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
