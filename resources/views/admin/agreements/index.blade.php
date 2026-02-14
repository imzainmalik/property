@extends('layouts.adminLayout')

@section('content')
    <div class="content-card">
        <div class="container-fluid p-0">
            <div class="page-title">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <div class="content">
                            <h3>Agreements</h3>
                            <p>Manage Agreements.</p>
                        </div>
                    </div>
                    <div class="col-md-5 text-center text-md-end">
                        {{-- <a href="javascript:;" class="btn btn-white btn-icon"><i class="fal fa-file-import"></i> Import</a> --}}
                        <a href="{{ route('admin.agreements.create') }}" class="btn btn-dark btn-icon"><i class="fal fa-plus">
                            </i> Create Agreement</a>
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
                                        <th>Tenant</th>
                                        <th>Title</th>
                                        <th>Version</th>
                                        <th>Status</th>
                                        <th>Signed</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($agreements as $agreement)
                                        <tr>
                                            <td>{{ $agreement->lease->tenancy->tenant->name }}</td>
                                            <td>{{ $agreement->title }}</td>
                                            <td>{{ $agreement->version }}</td>
                                            <td>{{ ucfirst($agreement->status) }}</td>
                                            <td>{{ $agreement->signed_at ?? '-' }}</td>
                                            <td>

                                                <div class="btn-group btnIconDetail">
                                                    <button type="button" class="dropdown-toggle"
                                                        data-bs-toggle="dropdown">
                                                        <i class="fas fa-ellipsis-h"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a href="{{ route('admin.agreements.renew', $agreement) }}"
                                                                class="dropdown-item">Renew</a></li>
                                                        <li><a href="{{ route('admin.agreements.download', $agreement) }}"
                                                                class="dropdown-item">Download</a></li>
                                                        <li><a href="{{ route('admin.agreements.edit', $agreement) }}"
                                                                class="dropdown-item">Edit</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            {{ $agreements->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
