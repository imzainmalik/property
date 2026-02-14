@extends('layouts.adminLayout')

@section('content')
    <div class="content-card">
        <div class="container-fluid p-0">
            <div class="page-title">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <div class="content">
                            <h3>Properties</h3>
                            <p>Manage property profiles, occupancy, tenants, notes, and history.</p>
                        </div>
                    </div>
                    <div class="col-md-5 text-center text-md-end">
                        <a href="javascript:;" class="btn btn-white btn-icon"><i class="fal fa-file-import"></i> Import</a>
                        <a href="{{ route('admin.properties.create') }}" class="btn btn-dark btn-icon"><i
                                class="fal fa-plus"> </i> Add Property</a>
                    </div>
                </div>
            </div>


            <div class="row">

                <div class="col-md-12">
                    <div class="primary-card">
                        <form method="POST" action="{{ route('admin.properties.store') }}">
                            @csrf
                             <div class="row">
                                <div class="col-6">
                                    <label>Name</label>
                                    <input name="name" type="text" class="form-control" >
                                </div>

                                <div class="col-6">
                                    <label>Address</label>
                                    <textarea name="address" type="address" class="form-control" required></textarea>
                                </div>

                                <div class="col-6">
                                    <label>Occupancy</label>
                                    <select name="occupancy" class="form-control">
                                        <option value="vacant">Vacant</option>
                                        <option value="occupied">Occupied</option>
                                    </select>
                                </div>

                                <div class="col-6">
                                    <label>Type</label>
                                    <select name="type" class="form-control" required>
                                         <option value="Apartment">Apartment</option>
                                        <option value="House">House</option>
                                        <option value="shop">Shop</option>
                                    </select>
                                </div>

                                <div class="col-6">
                                    <label>Description</label>
                                    <textarea name="description" class="form-control"></textarea>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Save</button>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
