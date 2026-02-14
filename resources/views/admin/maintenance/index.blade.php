@extends('layouts.adminLayout')

@section('content')
    <div class="content-card">
        <div class="container-fluid p-0">
            <div class="page-title">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <div class="content">
                            <h3>Maintenance Management</h3>
                            <p>Manage Maintenance.</p>
                        </div>
                    </div>
                    <div class="col-md-5 text-center text-md-end">
                        {{-- <a href="javascript:;" class="btn btn-white btn-icon"><i class="fal fa-file-import"></i> Import</a> --}}
                        <a href="{{ route('admin.maintenance.create') }}" class="btn btn-dark btn-icon"><i class="fal fa-plus">
                            </i> Create Maintenance</a>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="primary-card">
                        <div class="orderTable table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Property</th>
                                        <th>Unit</th>
                                        <th>Tenant</th>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Priority</th>
                                        <th>Status</th>
                                        <th>Vendor</th>
                                        <th>Est. Cost</th>
                                        <th>Actual Cost</th>
                                        <th>Created</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($requests as $request)
                                        <tr>
                                            <td>{{ $request->id }}</td>

                                            <td>
                                                {{ $request->property->name ?? '-' }}
                                            </td>

                                            <td>
                                                {{ $request->unit->unit_no ?? '-' }}
                                            </td>

                                            <td>
                                                {{ $request->tenant->name ?? '-' }}
                                            </td>

                                            <td>{{ $request->title }}</td>

                                            <td>
                                                <span class="badge bg-secondary">
                                                    {{ ucfirst($request->category) }}
                                                </span>
                                            </td>

                                            <td>
                                                @if ($request->priority == 'urgent')
                                                    <span class="badge bg-danger">Urgent</span>
                                                @elseif($request->priority == 'medium')
                                                    <span class="badge bg-warning text-dark">Medium</span>
                                                @else
                                                    <span class="badge bg-info text-dark">Low</span>
                                                @endif
                                            </td>

                                            <td>
                                                @if ($request->status == 'completed')
                                                    <span class="badge bg-success">Completed</span>
                                                @elseif($request->status == 'in_progress')
                                                    <span class="badge bg-primary">In Progress</span>
                                                @elseif($request->status == 'cancelled')
                                                    <span class="badge bg-dark">Cancelled</span>
                                                @else
                                                    <span class="badge bg-warning text-dark">Open</span>
                                                @endif
                                            </td>

                                            <td>
                                                {{ $request->assignment->vendor->name ?? 'Unassigned' }}
                                            </td>

                                            <td>
                                                ${{ number_format($request->estimated_cost, 2) }}
                                            </td>

                                            <td>
                                                ${{ number_format($request->actual_cost, 2) }}
                                            </td>

                                            <td>
                                                {{ $request->created_at->format('d M Y') }}
                                            </td>

                                            <td>
                                                <div class="d-flex gap-2">

                                                    <a href="#" class="btn btn-sm btn-outline-primary">
                                                        View
                                                    </a>

                                                    @if (!$request->assignment)
                                                        <button class="btn btn-sm btn-outline-warning"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#assignVendorModal{{ $request->id }}">
                                                            Assign
                                                        </button>

                                                        <div class="modal fade" id="assignVendorModal{{ $request->id }}"
                                                            tabindex="-1" role="dialog"
                                                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                            <div class="modal-dialog" role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title" id="exampleModalLabel">
                                                                            Assign job to Vendor</h5>
                                                                        <button type="button" class="close"
                                                                            data-dismiss="modal" aria-label="Close">
                                                                            <span aria-hidden="true">&times;</span>
                                                                        </button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <form
                                                                            action="{{ route('admin.maintenance.assignVendor', $request->id) }}"
                                                                            method="get">
                                                                            <select name="vendor_id" class="form-select">
                                                                                @foreach ($vendors as $vendor)
                                                                                    <option value="{{ $vendor->id }}">
                                                                                        {{ $vendor->name }}
                                                                                        ({{ $vendor->specialization }})
                                                                                    </option>
                                                                                @endforeach
                                                                            </select>

                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary"
                                                                            data-dismiss="modal">Close</button>
                                                                        <button type="submit" class="btn btn-primary">Save
                                                                            changes</button>
                                                                    </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif

                                                </div>
                                            </td>
                                        </tr>

                                    @empty
                                        <tr>
                                            <td colspan="13" class="text-center text-muted">
                                                No maintenance requests found.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>

                            <div class="mt-3">
                                {{ $requests->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
