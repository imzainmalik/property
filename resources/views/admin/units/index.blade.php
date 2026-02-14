@extends('layouts.adminLayout')

@section('content')
    <div class="content-card">
        <div class="container-fluid p-0">
            <div class="page-title">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <div class="content">
                            <h3>Property Units</h3>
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
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Property</th>
                                    <th>Unit No</th>
                                    <th>Bed</th>
                                    <th>Bath</th>
                                    <th>Rent</th>
                                    <th>Status</th>
                                    <th width="120">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($units as $unit)
                                    <tr>
                                        <td>{{ $unit->property->name }}</td>
                                        <td>{{ $unit->unit_no }}</td>
                                        <td>{{ $unit->bedrooms }}</td>
                                        <td>{{ $unit->bathrooms }}</td>
                                        <td>${{ number_format($unit->rent, 2) }}</td>
                                        <td>
                                            <span
                                                class="badge-table badge-{{ $unit->status == 'available' ? 'success' : ($unit->status == 'occupied' ? 'yellow' : 'purple') }}">
                                                {{ ucfirst($unit->status) }}
                                            </span>
                                        </td>

                                        <td class="text-end">
                                            <div class="btn-group btnIconDetail">
                                                <button type="button" class="dropdown-toggle" data-bs-toggle="dropdown">
                                                    <i class="fas fa-ellipsis-h"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a href="{{ route('admin.units.edit', $unit) }}"
                                                            class="dropdown-item">Edit</a></li>
                                                    <li><a href="javascript:;"
                                                            class="dropdown-item"onclick=" return confirm('Delete this unit?')">Delete</a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <form method="POST" action="{{ route('admin.units.destroy', $unit) }}"
                                                style="display:inline">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{ $units->links() }}
@endsection
