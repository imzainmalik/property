@extends('layouts.adminLayout')
@section('content')
    <div class="content-card">
        <div class="container-fluid p-0">
            <div class="page-title">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <div class="content">
                            <h3>Financial Report - {{ $year }}</h3>
                            <p>Financial Year Report.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="primary-card">
                        <div class="orderTable table-responsive">

                            <table class="table table-bordered" id="rentCollectionTable" width="100%">
                                <thead>
                                    <tr>
                                        <th>Month</th>
                                        <th>Income</th>
                                        <th>Maintenance</th>
                                        <th>Net</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @for ($i = 1; $i <= 12; $i++)
                                        <tr>
                                            <td>{{ $i }}</td>
                                            <td>${{ $monthlyIncome[$i] ?? 0 }}</td>
                                            <td>${{ $monthlyMaintenance[$i] ?? 0 }}</td>
                                            <td>
                                                ${{ ($monthlyIncome[$i] ?? 0) - ($monthlyMaintenance[$i] ?? 0) }}
                                            </td>
                                        </tr>
                                    @endfor
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
