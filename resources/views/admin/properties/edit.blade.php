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
                        <form method="POST" action="{{ route('admin.properties.update', $property) }}">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-6">
                                    <label>Name</label>
                                    <input name="name" class="form-control" value="{{ $property->name }}" required>
                                </div>

                                <div class="col-6">
                                    <label>Address</label>
                                    <textarea name="address" class="form-control" required>{{ $property->address }}</textarea>
                                </div>

                                <div class="col-6">
                                    <label>Type</label>
                                    <select name="type" class="form-control" required>
                                        <option value="Apartment" @if($property->type == "Apartment") selected @endif>Apartment</option>
                                        <option value="House" @if($property->type == "House") selected @endif>House</option>
                                        <option value="shop" @if($property->type == "shop") selected @endif>Shop</option>
                                    </select>
                                    {{-- <input name="type" class="form-control" value="{{ $property->type }}"> --}}
                                </div>

                                <div class="col-6">
                                    <label>Occupancy</label>
                                    <select name="status" class="form-control">
                                        <option value="vacant" @selected($property->status == 'vacant')>Vacant</option>
                                        <option value="occupied" @selected($property->status == 'occupied')>Occupied</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label>Description</label>
                                    <textarea class="form-control" name="description">{{ $property->description }}</textarea>
                                </div>
                                {{-- <div class="col-6"> --}}
                                {{-- </div> --}}
                            </div>
                             <button type="submit" class="btn btn-primary">Update</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
