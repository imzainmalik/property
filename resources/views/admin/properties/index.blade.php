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
                                    @foreach ($properties as $property)
                                        <tr>
                                            <td>
                                                {{ $property->name }}
                                                <p>{{ $property->address }}</p>
                                            </td>
                                            <td>{{ $property->type }}</td>
                                            <td>{{ ucfirst($property->occupancy) }}</td>
                                            <td>{{ $property->tenants_count }}</td>
                                            <td>
                                                ${{ number_format($property->balance_amount ?? 0, 2) }}
                                            </td>
                                            <td>0</td>
                                            <td class="text-end">
                                                <div class="btn-group btnIconDetail">
                                                    <button type="button" class="dropdown-toggle"
                                                        data-bs-toggle="dropdown">
                                                        <i class="fas fa-ellipsis-h"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item"
                                                                href="{{ route('admin.units.index', ['id' => $property->id]) }}">Units</a>
                                                        <li><a class="dropdown-item"
                                                                href="{{ route('admin.properties.edit', $property) }}">Edit</a>
                                                        </li>
                                                        <li><a href="javascript:;" class="dropdown-item"
                                                                onclick="return confirm('Delete property?')">Delete</a></li>
                                                    </ul>
                                                </div>
                                                <form method="POST"
                                                    action="{{ route('admin.properties.destroy', $property) }}"
                                                    style="display:inline">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach

                                    {{-- <tr>
                                        <td>
                                            <h5>Oak Villas</h5>
                                            <p>88 Oak Ave</p>
                                        </td>
                                        <td>House</td>
                                        <td><span class="badge-table badge-yellow">Vacant</span></td>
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
                                    </tr> --}}
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>
@endsection
