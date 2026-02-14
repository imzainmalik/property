@extends('layouts.adminLayout')
@section('content')
    <div class="content-card">
        <div class="container-fluid p-0">
            <div class="page-title">
                <div class="row align-items-center">
                    <div class="col-md-5">
                        <div class="content">
                            <h3>Overview</h3>
                            <p>Your tenancy summary, invoices, and requests.</p>
                        </div>
                    </div>

                </div>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <div class="total-cards">
                        <p>Total Properties</p>
                        <h6>15</h6>
                        <span>Across your portfolio</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="total-cards">
                        <p>Occupied</p>
                        <h6>12</h6>
                        <span>3 vacant </span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="total-cards">
                        <p>Rent Collected (MTD)</p>
                        <h6>US$8,900.00</h6>
                        <span>vs last month -16%</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="total-cards">
                        <p>Open Work Orders</p>
                        <h6>1</h6>
                        <span>Urgent items need attention</span>
                    </div>
                </div>

            </div>

            <div class="row">
                <div class="col-md-5">
                    <div class="col-md-12">
                        <div class="primary-card">
                            <div class="primary-card-header">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h5>Monthly Collections</h5>
                                        <p>Track rent collected across the portfolio</p>
                                    </div>

                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-12">
                                    <canvas id="customerChart" width="534" height="267"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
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
                                    <div class="row">
                                        <div class="col-md-8">
                                            <h6>Joseph Stephen</h6>
                                            <p>Maple Residency • ends 2026-03-01</p>
                                        </div>

                                        <div class="col-md-4 text-md-end">
                                            <a href="javascript:;" class="btn btn-white">Send reminder</a>

                                        </div>
                                    </div>
                                </div>
                                <div class="notes">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <h6>Christina White</h6>
                                            <p>Cedar Heights • ends 2026-02-15</p>
                                        </div>

                                        <div class="col-md-4 text-md-end">
                                            <a href="javascript:;" class="btn btn-white">Send reminder</a>

                                        </div>
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>

                </div>

                <div class="col-md-7">
                    <div class="primary-card">
                        <div class="primary-card-header">
                            <div class="row">
                                <div class="col-md-9">
                                    <h5>Tenants</h5>
                                    <p>Profiles, property mapping, move dates, documents, and audit trails.</p>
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
                                        <th>Tenant</th>
                                        <th>Property/Unit</th>
                                        <th>Move-in</th>
                                        <th>Status</th>
                                        <th>Balance</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Jocoph Stephon</td>
                                        <td>Mople Residency-A-12</td>
                                        <td><span class="date">2025-03-01</span></td>
                                        <td><span class="badge-table badge-green">Active</span></td>
                                        <td>US$600.00</td>
                                        <td class="text-center">
                                            <div class="btn-group btnIconDetail">
                                                <button type="button" class="dropdown-toggle" data-bs-toggle="dropdown"
                                                    data-bs-display="static" aria-expanded="false">
                                                    <i class="fas fa-ellipsis-h"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                                    <li><a class="dropdown-item" href="#">Delete</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>Chvistino Whte</td>
                                        <td>Cedor Heights-C-02</td>
                                        <td><span class="date">2024-11-15</span></td>
                                        <td><span class="badge-table badge-yellow">Notice</span></td>
                                        <td>US$300.00</td>
                                        <td class="text-center">
                                            <div class="btn-group btnIconDetail">
                                                <button type="button" class="dropdown-toggle" data-bs-toggle="dropdown"
                                                    data-bs-display="static" aria-expanded="false">
                                                    <i class="fas fa-ellipsis-h"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                                    <li><a class="dropdown-item" href="#">Delete</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>Chonce Rhiel</td>
                                        <td>Mople Residency-A-12</td>
                                        <td><span class="date">2025-03-01</span></td>
                                        <td><span class="badge-table badge-green">Active</span></td>
                                        <td>US$600.00</td>
                                        <td class="text-center">
                                            <div class="btn-group btnIconDetail">
                                                <button type="button" class="dropdown-toggle" data-bs-toggle="dropdown"
                                                    data-bs-display="static" aria-expanded="false">
                                                    <i class="fas fa-ellipsis-h"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                                    <li><a class="dropdown-item" href="#">Delete</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>Soroh Botor</td>
                                        <td>Cedor Heights-C-02</td>
                                        <td><span class="date">2024-11-15</span></td>
                                        <td><span class="badge-table badge-yellow">Notice</span></td>
                                        <td>US$300.00</td>
                                        <td class="text-center">
                                            <div class="btn-group btnIconDetail">
                                                <button type="button" class="dropdown-toggle" data-bs-toggle="dropdown"
                                                    data-bs-display="static" aria-expanded="false">
                                                    <i class="fas fa-ellipsis-h"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                                    <li><a class="dropdown-item" href="#">Delete</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>Corto Siphvon</td>
                                        <td>Maple Residency-A-12</td>
                                        <td><span class="date">2025-03-01</span></td>
                                        <td><span class="badge-table badge-green">Active</span></td>
                                        <td>US$600.00</td>
                                        <td class="text-center">
                                            <div class="btn-group btnIconDetail">
                                                <button type="button" class="dropdown-toggle" data-bs-toggle="dropdown"
                                                    data-bs-display="static" aria-expanded="false">
                                                    <i class="fas fa-ellipsis-h"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                                    <li><a class="dropdown-item" href="#">Delete</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>Rondy Botor</td>
                                        <td>Cedor Heights-C-02</td>
                                        <td><span class="date">2024-11-15</span></td>
                                        <td><span class="badge-table badge-yellow">Notice</span></td>
                                        <td>US$300.00</td>
                                        <td class="text-center">
                                            <div class="btn-group btnIconDetail">
                                                <button type="button" class="dropdown-toggle" data-bs-toggle="dropdown"
                                                    data-bs-display="static" aria-expanded="false">
                                                    <i class="fas fa-ellipsis-h"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                                    <li><a class="dropdown-item" href="#">Delete</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

                <div class="col-md-5">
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
                                        <th>Request</th>
                                        <th>Priority</th>
                                        <th>Status</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <h5>Leaking kitchen sink</h5>
                                            <p>WO-1101 • Plumbing</p>
                                        </td>
                                        <td><span class="badge-table badge-red">Urgent</span></td>
                                        <td><span class="badge-table badge-green">Open</span></td>
                                        <td class="text-end">
                                            <div class="btn-group btnIconDetail">
                                                <button type="button" class="dropdown-toggle" data-bs-toggle="dropdown"
                                                    data-bs-display="static">
                                                    <i class="fas fa-ellipsis-h"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="#">View</a></li>
                                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>
                                            <h5>Power outage in hallway</h5>
                                            <p>WO-1102 • Electrical</p>
                                        </td>
                                        <td><span class="badge-table badge-yellow">Medium</span></td>
                                        <td><span class="badge-table badge-purple">In Progress</span></td>
                                        <td class="text-end">
                                            <div class="btn-group btnIconDetail">
                                                <button type="button" class="dropdown-toggle" data-bs-toggle="dropdown"
                                                    data-bs-display="static">
                                                    <i class="fas fa-ellipsis-h"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="#">View</a></li>
                                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>
                                            <h5>Door lock jammed</h5>
                                            <p>WO-1103 • Structural</p>
                                        </td>
                                        <td><span class="badge-table badge-gray">Low</span></td>
                                        <td><span class="badge-table badge-green">Completed</span></td>
                                        <td class="text-end">
                                            <div class="btn-group btnIconDetail">
                                                <button type="button" class="dropdown-toggle" data-bs-toggle="dropdown"
                                                    data-bs-display="static">
                                                    <i class="fas fa-ellipsis-h"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="#">View</a></li>
                                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

                <div class="col-md-7">
                    <div class="primary-card">
                        <div class="primary-card-header">
                            <div class="row">
                                <div class="col-md-9">
                                    <h5>Properties</h5>
                                    <p>Manage property profiles, occupancy, tenants, notes, and history.</p>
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
                                        <th style="width: 160px">Property</th>
                                        <th>Type</th>
                                        <th>Occupancy</th>
                                        <th>Tenants</th>
                                        <th>Balance</th>
                                        <th>Open Maint.</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <h5>Maple Residency</h5>
                                            <p>12 Maple St</p>
                                        </td>
                                        <td>Apartment</td>
                                        <td><span class="badge-table badge-green">Occupied</span></td>
                                        <td>3</td>
                                        <td>US$1,200.00</td>
                                        <td>2</td>
                                        <td class="text-end">
                                            <div class="btn-group btnIconDetail">
                                                <button type="button" class="dropdown-toggle" data-bs-toggle="dropdown">
                                                    <i class="fas fa-ellipsis-h"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="#">View</a></li>
                                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>
                                            <h5>Oak Villas</h5>
                                            <p>88 Oak Ave</p>
                                        </td>
                                        <td>House</td>
                                        <td><span class="badge-table badge-gray">Vacant</span></td>
                                        <td>0</td>
                                        <td>US$0.00</td>
                                        <td>0</td>
                                        <td class="text-end">
                                            <div class="btn-group btnIconDetail">
                                                <button type="button" class="dropdown-toggle" data-bs-toggle="dropdown">
                                                    <i class="fas fa-ellipsis-h"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="#">View</a></li>
                                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>
                                            <h5>Cedar Heights</h5>
                                            <p>5 Cedar Rd</p>
                                        </td>
                                        <td>Apartment</td>
                                        <td><span class="badge-table badge-green">Occupied</span></td>
                                        <td>2</td>
                                        <td>US$300.00</td>
                                        <td>1</td>
                                        <td class="text-end">
                                            <div class="btn-group btnIconDetail">
                                                <button type="button" class="dropdown-toggle" data-bs-toggle="dropdown">
                                                    <i class="fas fa-ellipsis-h"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="#">View</a></li>
                                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
    // Get the context of the canvas element
    const ctx4 = document.getElementById('customerChart').getContext('2d');

    // Create a new chart instance
    const customerChart = new Chart(ctx4, {
        type: 'bar', // Type of chart: 'bar' for vertical columns
        data: {
            labels: ['Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Jan', 'Feb'],
            datasets: [{
                    label: 'Collections',
                    data: [65, 59, 80, 81, 56, 55, 40], // Data for the Sales column
                    backgroundColor: 'rgba(151, 29, 8, 0.9)', // Light red color for Sales
                    barThickness: 60, // Set the thickness of the Sales bars to 10 pixels
                },

            ]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true // Start the y-axis at 0
                }
            },
            responsive: true, // Make the chart responsive
            plugins: {
                legend: {
                    display: true, // Show the legend
                    position: 'top', // Position of the legend
                }
            }
        }
    });
</script>
@endpush
