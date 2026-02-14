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

                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="primary-card">

                        <form method="POST" action="{{ route('admin.maintenance.store') }}">
                            @csrf

                            <div class="row">

                                <!-- Property -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Property *</label>
                                    <select name="property_id" id="property_id" class="form-select" required>
                                        <option value="">Select Property</option>
                                        @foreach ($properties as $property)
                                            <option value="{{ $property->id }}">
                                                {{ $property->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Unit -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Unit (Optional)</label>
                                    <select name="unit_id" id="units" class="form-select">
                                        <option value="">Select Unit</option> 
                                    </select>
                                </div>

                                <!-- Tenant -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tenant (Optional)</label>
                                    <select name="tenant_id" class="form-select">
                                        <option value="">Select Tenant</option>
                                        @foreach ($tenants as $tenant)
                                            <option value="{{ $tenant->id }}">
                                                {{ $tenant->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Category -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Category *</label>
                                    <select name="category" class="form-select" required>
                                        <option value="">Select Category</option>
                                        <option value="plumbing">Plumbing</option>
                                        <option value="electrical">Electrical</option>
                                        <option value="structural">Structural</option>
                                        <option value="hvac">HVAC</option>
                                        <option value="appliance">Appliance</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>

                                <!-- Priority -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Priority *</label>
                                    <select name="priority" class="form-select" required>
                                        <option value="low">Low</option>
                                        <option value="medium" selected>Medium</option>
                                        <option value="urgent">Urgent</option>
                                    </select>
                                </div>

                                <!-- Estimated Cost -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Estimated Cost</label>
                                    <input type="number" step="0.01" name="estimated_cost" class="form-control"
                                        placeholder="0.00">
                                </div>

                                <!-- Title -->
                                <div class="col-12 mb-3">
                                    <label class="form-label">Title *</label>
                                    <input type="text" name="title" class="form-control" required
                                        placeholder="Short issue title">
                                </div>

                                <!-- Description -->
                                <div class="col-12 mb-3">
                                    <label class="form-label">Description *</label>
                                    <textarea name="description" rows="4" class="form-control" required placeholder="Explain the issue in detail"></textarea>
                                </div>

                            </div>

                            <div class="text-end">
                                <button class="btn btn-primary">
                                    Create Request
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $('#property_id').on('change', function() {
            var property = $('#property_id').val();
            $.ajax({
                'url': '/admin/get_units/' + property + ' ',
                'type': 'get',
                success: function(response) {
                    console.log(response);
                    if (response.count > 0) {

                        $('#units').empty()
                            .append('<option value="">Select Unit</option>');

                        response.unit.forEach(function(unit) {
                            $('#units').append(`
                                <option value="${unit.id}" data-rent="${unit.rent}" >
                                    ${unit.name ?? unit.unit_no} - $${unit.rent ?? ''}
                                </option>
                            `);

                        });
                    }
                }
            })
        });
    </script>
@endpush
