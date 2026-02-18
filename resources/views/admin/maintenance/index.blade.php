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
                     <div class="col-md-5 d-flex justify-content-left text-md-end py-4">

                       Filter: &nbsp; &nbsp;
                       <form type="get" action="{{route('admin.maintenance.index')}}">
                            <select name="property" id="property" class="form-control">
                                <option value="" selected disabled>Select property</option>
                                @foreach($allProperties as $property)
                                    <option value="{{$property->id}}">{{$property->name}} - {{$property->address}}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-primary">Search</button>
                            <a class="" href="{{route('admin.maintenance.index')}}">Clear</a>
                       </form>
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
                                                {{-- <scripconsole.log() --}}
                                            </td>

                                            <td>
                                                {{ $request->created_at->format('d M Y') }}
                                            </td>

                                            <td>
                                                <div class="btn-group btnIconDetail">
                                                    <button type="button" class="dropdown-toggle"
                                                        data-bs-toggle="dropdown">
                                                        <i class="fas fa-ellipsis-h"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        @if (!$request->assignment)
                                                            <li>
                                                                <a href="javascript:;" class="dropdown-item"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#assignVendorModal{{ $request->id }}">Assign</a>
                                                            </li>
                                                        @else
                                                            <li>
                                                                <a href="javascript:;" class="dropdown-item"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#assignVendorModal{{ $request->id }}">Re-Assign</a>
                                                            </li>
                                                        @endif

                                                        <li>
                                                            <a href="javascript:;" class="dropdown-item"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#updateStatusModal{{ $request->id }}">Update
                                                                status</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                        <div class="modal fade" id="assignVendorModal{{ $request->id }}" tabindex="-1"
                                            role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="exampleModalLabel">
                                                            Assign job to Vendor</h5>
                                                        <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <form
                                                            action="{{ route('admin.maintenance.assignVendor', $request->id) }}"
                                                            method="post">
                                                            @csrf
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

                                        <div class="modal fade" id="updateStatusModal{{ $request->id }}" tabindex="-1"
                                            role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="exampleModalLabel">
                                                            Update status </h5>
                                                        <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <form
                                                            action="{{ route('admin.maintenance.updateStatus', $request->id) }}"
                                                            method="post">
                                                            @csrf
                                                            <select name="status" class="form-select">
                                                                <option value="">Select status</option>
                                                                <option value="open"
                                                                    @if ($request->status == 'open') selected @endif>Open
                                                                </option>
                                                                <option value="in_progress"
                                                                    @if ($request->status == 'in_progress') selected @endif>In
                                                                    Progress</option>
                                                                <option value="completed"
                                                                    @if ($request->status == 'completed') selected @endif>
                                                                    Completed</option>
                                                                <option value="cancelled"
                                                                    @if ($request->status == 'cancelled') selected @endif>
                                                                    Cancelled</option>
                                                            </select>
                                                            <br>
                                                            <input type="number" placeholder="Actual cost"
                                                                class="form-control" name="actual_cost">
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
