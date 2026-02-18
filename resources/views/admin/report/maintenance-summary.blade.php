@extends('layouts.adminLayout')
@section('content')
    <div class="content-card">
        <div class="container-fluid p-0">
            <div class="page-title">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <div class="content">
                            <h3>Maintenance Cost Summary</h3>
                            <p>Maintenance Cost Summary.</p>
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
                                        <th>Property</th>
                                        <th>Cost</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($propertyWise as $propertyId => $cost)
                                        <tr>
                                            <td>{{ \App\Models\Property::find($propertyId)->name }}</td>
                                            <td>${{ $cost }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>


                            <h5>Total Maintenance Cost: ${{ $totalMaintenanceCost }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
