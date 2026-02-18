@extends('layouts.adminLayout')
@section('content')
    <div class="content-card">
        <div class="container-fluid p-0">
            <div class="page-title">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <div class="content">
                            <h3>Financial Reports</h3>
                            <p>Manage Reports.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="primary-card">

                        <div class="container-fluid">

                            <h3 class="mb-4">Analytics Dashboard</h3>

                            {{-- ROW 1 --}}
                            <div class="row">

                                <div class="col-md-8 mb-4">
                                    <div class="card shadow-sm">
                                        <div class="card-header bg-dark text-white">
                                            Monthly Income vs Maintenance
                                        </div>
                                        <div class="card-body">
                                            <canvas id="incomeMaintenanceChart"></canvas>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 mb-4">
                                    <div class="card shadow-sm">
                                        <div class="card-header bg-dark text-white">
                                            Occupancy Rate
                                        </div>
                                        <div class="card-body text-center" style="width: 445px;">
                                            <canvas id="occupancyChart"></canvas>
                                            <h4 class="mt-3">{{ $occupancyRate ?? 0 }}%</h4>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            {{-- ROW 2 --}}
                            <div class="row">

                                <div class="col-md-6 mb-4">
                                    <div class="card shadow-sm">
                                        <div class="card-header bg-dark text-white">
                                            Owner Profit Distribution
                                        </div>
                                        <div class="card-body">
                                            <canvas id="ownerProfitChart"></canvas>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <div class="card shadow-sm">
                                        <div class="card-header bg-dark text-white">
                                            Cash Flow Statement
                                        </div>
                                        <div class="card-body">
                                            <canvas id="cashFlowChart"></canvas>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            {{-- ROW 3 --}}
                            <div class="row">

                                <div class="col-md-12 mb-4">
                                    <div class="card shadow-sm">
                                        <div class="card-header bg-dark text-white">
                                            Balance Sheet Overview
                                        </div>
                                        <div class="card-body">
                                            <canvas id="balanceSheetChart"></canvas>
                                        </div>
                                    </div>
                                </div>

                            </div>

                        </div>


                        <div class="row">
                            <div class="col-6">
                                <div class="card">
                                    <div class="card-header">Rent collection Report</div>
                                    <div class="card-body">
                                        <a class="btn btn-default text-white bg-dark"
                                            href="{{ route('admin.report.rent') }}">View</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="card">
                                    <div class="card-header">Overdue Report</div>
                                    <div class="card-body">
                                        <a class="btn btn-default text-white bg-dark"
                                            href="{{ route('admin.report.overdue') }}">View</a>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <hr>
                            <div class="col-6">
                                <div class="card">
                                    <div class="card-header">Maintenance Report</div>
                                    <div class="card-body">
                                        <a class="btn btn-default text-white bg-dark"
                                            href="{{ route('admin.report.maintenance') }}">View</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="card">
                                    <div class="card-header">Property Financial Year Report</div>
                                    <div class="card-body">
                                        <a class="btn btn-default text-white bg-dark"
                                            href="{{ route('admin.report.financial') }}">View</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // ---------------- INCOME VS MAINTENANCE ----------------
        new Chart(document.getElementById('incomeMaintenanceChart'), {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                        label: 'Income',
                        data: @json($monthlyIncome ?? []),
                        borderColor: 'green',
                        fill: false,
                        tension: 0.3
                    },
                    {
                        label: 'Maintenance',
                        data: @json($monthlyMaintenance ?? []),
                        borderColor: 'red',
                        fill: false,
                        tension: 0.3
                    }
                ]
            }
        });


        // ---------------- OCCUPANCY ----------------
        new Chart(document.getElementById('occupancyChart'), {
            type: 'doughnut',
            data: {
                labels: ['Occupied', 'Vacant'],
                datasets: [{
                    data: [
                        {{ $occupancyRate ?? 0 }},
                        {{ 100 - ($occupancyRate ?? 0) }}
                    ],
                    backgroundColor: ['#28a745', '#dc3545']
                }]
            }
        });


        // ---------------- OWNER PROFIT ----------------
        new Chart(document.getElementById('ownerProfitChart'), {
            type: 'bar',
            data: {
                labels: @json($ownerProfitLabels ?? []),
                datasets: [{
                    label: 'Profit',
                    data: @json($ownerProfitValues ?? []),
                    backgroundColor: '#ffc107'
                }]
            }
        });


        // ---------------- CASH FLOW ----------------
        new Chart(document.getElementById('cashFlowChart'), {
            type: 'bar',
            data: {
                labels: ['`', 'Cash Out'],
                datasets: [{
                    data: [
                        {{ $cashIn ?? 0 }},
                        {{ $cashOut ?? 0 }}
                    ],
                    backgroundColor: ['#17a2b8', '#dc3545']
                }]
            }
        });


        // ---------------- BALANCE SHEET ----------------
        new Chart(document.getElementById('balanceSheetChart'), {
            type: 'bar',
            data: {
                labels: ['Cash', 'Receivables'],
                datasets: [{
                    data: [
                        {{ $cash ?? 0 }},
                        {{ $receivables ?? 0 }}
                    ],
                    backgroundColor: ['#007bff', '#6c757d']
                }]
            }
        });
    </script>
@endpush
