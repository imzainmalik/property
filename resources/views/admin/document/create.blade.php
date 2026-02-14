@extends('layouts.adminLayout')
@section('content')
    <link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css">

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
                        <a href="{{ route('admin.documents.index') }}" class="btn btn-dark btn-icon"><i class="fal fa-plus">
                            </i> All Documents</a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="primary-card">
                        <div class="container-fluid">
                            <form action="{{ route('admin.documents.store') }}" method="POST" enctype="multipart/form-data"
                                id="documentMetaForm">
                                @csrf

                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label>Document Name</label>
                                        <input type="text" name="name" class="form-control" required>
                                    </div>

                                    <div class="col-md-4">
                                        <label>Category</label>
                                        <select name="category" class="form-control" required>
                                            <option value="">-- Select --</option>
                                            <option value="agreement">Agreement</option>
                                            <option value="invoice">Invoice</option>
                                            <option value="id">Tenant ID</option>
                                            <option value="check_in">Check-in</option>
                                            <option value="check_out">Check-out</option>
                                            <option value="maintenance">Maintenance</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label>Tenant (optional)</label>
                                        <select name="tenant_id" class="form-control">
                                            <option value="">-- None --</option>
                                            @foreach ($tenants as $tenant)
                                                <option value="{{ $tenant->id }}">{{ $tenant->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label>Property (optional)</label>
                                        <select name="property_id" class="form-control">
                                            <option value="">-- None --</option>
                                            @foreach ($properties as $property)
                                                <option value="{{ $property->id }}">{{ $property->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label>Tenancy (optional)</label>
                                        <select name="tenancy_id" class="form-control">
                                            <option value="">-- None --</option>
                                            @foreach ($tenancies as $tenancy)
                                                <option value="{{ $tenancy->id }}">
                                                    {{ $tenancy->tenant->name }} – {{ $tenancy->property->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </form>

                            {{-- Dropzone ONLY --}}
                            <form action="{{ route('admin.documents.store') }}" class="dropzone border rounded p-4"
                                id="documentDropzone">
                                @csrf
                                <div class="dz-message">
                                    <h5>Drop files here or click to upload</h5>
                                    <span class="text-muted">(PDF, JPG, PNG – Max 5MB)</span>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>

    <script>
        Dropzone.autoDiscover = false;

        const dz = new Dropzone("#documentDropzone", {
            paramName: "file",
            maxFilesize: 5,
            acceptedFiles: ".pdf,.jpg,.jpeg,.png",

            init: function() {
                this.on("sending", function(file, xhr, formData) {
                    document
                        .querySelectorAll('#documentMetaForm input, #documentMetaForm select')
                        .forEach(el => {
                            formData.append(el.name, el.value);
                        });
                });

                this.on("success", function(file, response) {
                    toastr.success('Document saved successfuly!', 'Success!');

                    Swal.fire({
                        title: 'Success!',
                        text: 'Document saved successfuly!',
                        icon: 'success',
                        confirmButtonText: 'Ok'
                    })

                    window.location.href = "{{ route('admin.documents.index') }}";

                });
            }
        });
    </script>
@endpush
