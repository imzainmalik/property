@extends('layouts.adminLayout')
@section('content')
    <div class="content-card">
        <div class="container-fluid p-0">
            <div class="page-title">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <div class="content">
                            <h3>Tenants</h3>
                            <p>Manage Tenants profiles and history.</p>
                        </div>
                    </div>
                    <div class="col-md-5 text-center text-md-end">
                        {{-- <a href="javascript:;" class="btn btn-white btn-icon"><i class="fal fa-file-import"></i> Import</a> --}}
                        <a href="{{ route('admin.tenants.create') }}" class="btn btn-dark btn-icon"><i class="fal fa-plus">
                            </i> Add Tenant</a>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="primary-card">
                        <div class="orderTable table-responsive">
                            <table class="table table-bordered" cellpadding="8" width="100%">
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                                @if ($tenants->count() > 0)
                                    @foreach ($tenants as $tenant)
                                        <tr>
                                            <td>{{ $tenant->name }}</td>
                                            <td>{{ $tenant->email }}</td>
                                            <td>{{ $tenant->phone }}</td>
                                            <td>{{ $tenant->is_active ? 'Active' : 'Inactive' }}</td>


                                            <td class="text-end">
                                                <div class="btn-group btnIconDetail">
                                                    <button type="button" class="dropdown-toggle"
                                                        data-bs-toggle="dropdown">
                                                        <i class="fas fa-ellipsis-h"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a href="{{ route('admin.tenants.show', $tenant) }}"
                                                                class="dropdown-item">View</a></li>
                                                        <li><a href="{{ route('admin.tenants.edit', $tenant) }}"
                                                                class="dropdown-item">Edit</a></li>
                                                        <li><a href="javascript:;"
                                                                class="dropdown-item"onclick=" return confirm('Delete tenant?')">Delete</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <form method="POST" action="{{ route('admin.tenants.destroy', $tenant) }}"
                                                    style="display:inline">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </td>


                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td>No data found.</td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                        {{ $tenants->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
