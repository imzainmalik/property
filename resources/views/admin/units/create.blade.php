@extends('layouts.adminLayout')

@section('content')
    <div class="content-card">
        <div class="container-fluid p-0">
            <div class="page-title">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <div class="content">
                            <h3>Add Units</h3>
                        </div>
                    </div>
                    <div class="col-md-5 text-center text-md-end">
                        {{-- <a href="javascript:;" class="btn btn-white btn-icon"><i class="fal fa-file-import"></i> Import</a> --}}
                        <a href="{{ route('admin.units.create') }}" class="btn btn-dark btn-icon"><i class="fal fa-plus">
                            </i> Add Unit</a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="primary-card">
                        <form method="POST" action="{{ route('admin.units.store') }}">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <label>Property</label>
                                    <select name="property_id" class="form-control" required>
                                        @foreach ($properties as $property)
                                            <option value="{{ $property->id }}"
                                                {{ old('property_id', $unit->property_id ?? '') == $property->id ? 'selected' : '' }}>
                                                {{ $property->name }} - {{ $property->address }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label>Unit No</label>
                                    <input type="text" name="unit_no" class="form-control"
                                        value="{{ old('unit_no', $unit->unit_no ?? '') }}" required>
                                </div>

                                <div class="col-md-4 mt-2">
                                    <label>Bedrooms</label>
                                    <input type="number" name="bedrooms" class="form-control"
                                        value="{{ old('bedrooms', $unit->bedrooms ?? 0) }}">
                                </div>

                                <div class="col-md-4 mt-2">
                                    <label>Bathrooms</label>
                                    <input type="number" name="bathrooms" class="form-control"
                                        value="{{ old('bathrooms', $unit->bathrooms ?? 0) }}">
                                </div>

                                <div class="col-md-4 mt-2">
                                    <label>Rent</label>
                                    <input type="number" name="rent" step="0.01" class="form-control"
                                        value="{{ old('rent', $unit->rent ?? '') }}" required>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label>Status</label>
                                    <select name="status" class="form-control" required>
                                        <option value="">Select Status</option>
                                        <option value="vacant" {{ old('status') == 'vacant' ? 'selected' : '' }}>Vacant
                                        </option>
                                        <option value="occupied" {{ old('status') == 'occupied' ? 'selected' : '' }}>
                                            Occupied</option>
                                        <option value="inactive"
                                            {{ old('status', 'inactive') == 'inactive' ? 'selected' : '' }}>Inactive
                                        </option>
                                    </select>
                                </div>
                            </div>


                            <button class="btn btn-primary mt-3">Save</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
