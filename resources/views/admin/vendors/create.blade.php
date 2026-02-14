@extends('layouts.adminLayout')

@section('content')
    <div class="content-card">
        <div class="container-fluid p-0">
            <div class="page-title">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <div class="content">
                            <h3>Maintenance Vendors Management</h3>
                            <p>Manage Maintenance Vendors.</p>
                        </div>

                    </div>
                    <div class="col-md-5 text-center text-md-end">
                        {{-- <a href="javascript:;" class="btn btn-white btn-icon"><i class="fal fa-file-import"></i> Import</a> --}}
                        <a href="{{ route('admin.vendors.index') }}" class="btn btn-dark btn-icon"><i class="fal fa-plus">
                            </i> All Vendor</a>
                    </div>

                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="primary-card">
                        <form method="POST" action="{{ route('admin.vendors.store') }}">
                            @csrf

                            <div class="mb-3">
                                <label>Name *</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Phone</label>
                                <input type="text" name="phone" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label>Specialization</label>
                                <input type="text" name="specialization" class="form-control"
                                    placeholder="Plumbing, Electrical, HVAC">
                            </div>

                            <button class="btn btn-primary">
                                Save Vendor
                            </button>

                        </form>


                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
