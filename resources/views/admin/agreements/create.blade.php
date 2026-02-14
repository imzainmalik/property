@extends('layouts.adminLayout')

@section('content')
    <div class="content-card">
        <div class="container-fluid p-0">
            <div class="page-title">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <div class="content">
                            <h3>Create Agreement</h3>
                            <p>Manage Agreements.</p>
                        </div>
                    </div>
                    <div class="col-md-5 text-center text-md-end">
                        {{-- <a href="javascript:;" class="btn btn-white btn-icon"><i class="fal fa-file-import"></i> Import</a> --}}
                        <a href="{{ route('admin.agreements.index') }}" class="btn btn-dark btn-icon"><i class="fal fa-plus">
                            </i> All Agreement</a>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="primary-card">

                        <form method="POST" action="{{ route('admin.agreements.store') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="row mb-3">

                                <div class="col-md-6">
                                    <label class="form-label">Lease</label>
                                    <select name="lease_id" class="form-control" required>
                                        <option value="">Select Lease</option>
                                        @foreach ($leases as $lease)
                                            <option value="{{ $lease->id }}">
                                                {{ $lease->tenancy->tenant->name }}
                                                —
                                                {{ $lease->tenancy->property->name }}
                                                ({{ $lease->start_date }} → {{ $lease->end_date }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Agreement Title</label>
                                    <input type="text" name="title" class="form-control" required>
                                </div>

                            </div>

                            <div class="mb-3">
                                <label class="form-label">Upload Agreement File (PDF)</label>
                                <input type="file" name="file" class="form-control">
                            </div>

                            <button class="btn btn-primary">Create Agreement</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
