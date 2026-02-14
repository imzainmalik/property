@extends('layouts.adminLayout')
@section('content')
    <div class="content-card">
        <div class="container-fluid p-0">
            <div class="page-title">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <div class="content">
                            <h3>Documents</h3>
                            <p>Manage Documents of tenant identification, agreements, Check-in and check-out, Check-in and
                                check-out etc.</p>
                        </div>
                    </div>
                    <div class="col-md-5 text-center text-md-end">
                        {{-- <a href="javascript:;" class="btn btn-white btn-icon"><i class="fal fa-file-import"></i> Import</a> --}}
                        <a href="{{ route('admin.documents.create') }}" class="btn btn-dark btn-icon"><i class="fal fa-plus">
                            </i> Add Document</a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="primary-card">
                        <div class="orderTable table-responsive" bis_skin_checked="1">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Category</th>
                                        <th>Tenant</th>
                                        <th>Property</th>
                                        <th>Uploaded</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($documents as $doc)
                                        <tr>
                                            <td>{{ $doc->name }}</td>
                                            <td>{{ ucfirst(str_replace('_', ' ', $doc->category)) }}</td>
                                            <td><a href="{{route('admin.tenants.show', $doc->tenant->id)}}"style="color: blue;">{{ $doc->tenant->name ?? '-' }}</a></td>
                                            <td>{{ $doc->property->name ?? '-' }}</td>
                                            <td>{{ $doc->created_at->format('d M Y') }}</td>
                                            <td>
                                                <a href="{{ route('admin.documents.download', $doc) }}"
                                                    class="btn btn-sm btn-primary">
                                                    Download
                                                </a>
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
    </div>
@endsection
