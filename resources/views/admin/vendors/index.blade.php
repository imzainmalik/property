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
                        <a href="{{ route('admin.vendors.create') }}" class="btn btn-dark btn-icon"><i class="fal fa-plus">
                            </i> Create Vendor</a>
                    </div>

                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="primary-card">
                        <div class="orderTable table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Specialization</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($vendors as $vendor)
                                        <tr>
                                            <td>{{ $vendor->name }}</td>
                                            <td>{{ $vendor->phone }}</td>
                                            <td>{{ $vendor->email }}</td>
                                            <td>{{ $vendor->specialization }}</td>
                                            <td>
                                                <a href="{{ route('admin.vendors.edit', $vendor) }}"
                                                    class="btn btn-sm btn-warning">Edit</a>

                                                <form method="POST" action="{{ route('admin.vendors.destroy', $vendor) }}"
                                                    style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-danger">
                                                        Delete
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            {{ $vendors->links() }}

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
