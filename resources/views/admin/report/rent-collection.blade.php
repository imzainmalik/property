@extends('layouts.adminLayout')
@section('content')
    <div class="content-card">
        <div class="container-fluid p-0">
            <div class="page-title">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <div class="content">
                            <h3>Rent Collection Report ({{ $month }}/{{ $year }})</h3>
                            <p>Manage Rent Collection Report.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="primary-card">

                        <div class="card">
                            <div class="orderTable table-responsive">

                                <table class="table table-bordered" id="rentCollectionTable" width="100%">
                                    <thead>
                                        <tr>
                                            <th>Property</th>
                                            <th>Tenant</th>
                                            <th>Amount</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                </table>

                                <br>
                                <h5 style="margin-left: 15px;">Total Collected: ${{ $totalCollected }}</h5>
                                <br>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('js')
    <script>
        $(document).ready(function() {
            $('.table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('admin.report.rent') }}",
                    data: function(d) {
                        d.month = "{{ $month ?? now()->month }}";
                        d.year = "{{ $year ?? now()->year }}";
                    }
                },
                columns: [{
                        data: 'property',
                        name: 'property'
                    },
                    {
                        data: 'tenant',
                        name: 'tenant'
                    },
                    {
                        data: 'amount',
                        name: 'amount'
                    },
                    {
                        data: 'payment_date',
                        name: 'payment_date'
                    }
                ],
                order: [
                    [3, 'desc']
                ]
            });
        });
    </script>
@endpush
