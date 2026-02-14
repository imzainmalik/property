@extends('layouts.adminLayout')

@section('content')
<div class="content-card">
    <div class="container-fluid p-0">
        <div class="page-title">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <div class="content">
                        <h3>Edit Tenant</h3>
                        <p>Update tenant profile and lease details.</p>
                    </div>
                </div>
                <div class="col-md-5 text-center text-md-end">
                    <a href="{{ route('admin.tenants.index') }}" class="btn btn-white btn-icon">
                        <i class="fal fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="primary-card">

                    <form method="POST" action="{{ route('admin.tenants.update', $tenant->id) }}">
                        @csrf
                        @method('PUT')

                        {{-- Basic Info --}}
                        <div class="row">
                            <div class="col-6">
                                <label>Name</label>
                                <input name="name" class="form-control" value="{{ old('name', $tenant->name) }}" required>
                            </div>

                            <div class="col-6">
                                <label>Email</label>
                                <input name="email" type="email" class="form-control"
                                    value="{{ old('email', $tenant->email) }}" required>
                            </div>

                            <div class="col-6">
                                <label>Phone</label>
                                <input name="phone" class="form-control"
                                    value="{{ old('phone', $tenant->phone) }}">
                            </div>

                            <div class="col-6">
                                <label>Password <small class="text-muted">(leave blank to keep)</small></label>
                                <input name="password" type="password" class="form-control">
                            </div>

                            <div class="col-12">
                                <label>Confirm Password</label>
                                <input name="password_confirmation" type="password" class="form-control">
                            </div>
                        </div>

                        <br>

                        {{-- Accordion --}}
                        <div class="accordion" id="accordionExample">

                            {{-- Assign Property --}}
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#property" aria-expanded="true">
                                        Assign Property
                                    </button>
                                </h2>

                                <div id="property" class="accordion-collapse collapse show">
                                    <div class="accordion-body">
                                        <div class="row">
                                            <div class="col-6">
                                                <label>Property</label>
                                                <select class="form-control" name="property_id" id="property_id" required>
                                                    <option value="">Select Property</option>
                                                    @foreach ($properties as $property)
                                                        <option value="{{ $property->id }}"
                                                            {{ old('property_id', $tenancy->property_id ?? '') == $property->id ? 'selected' : '' }}>
                                                            {{ $property->name }} - {{ $property->address }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-6">
                                                <label>Unit</label>
                                                <select class="form-control" name="units" id="units" required>
                                                    @if($tenancy->unit_id ?? '')
                                                        <option value="{{ $tenancy->unit_id ?? '' }}" selected
                                                            data-rent="{{ $tenancy->unit_id ?? '' }}">
                                                            {{ $tenancy->unit->unit_no }} - ${{ $tenancy->unit->rent }}
                                                        </option>
                                                    @else
                                                        <option value="">Select Unit</option>
                                                    @endif
                                                </select>
                                            </div>

                                            <div class="col-12">
                                                <label>Move-In Date</label>
                                                <input type="date" name="movein"
                                                    value="{{ old('movein', $tenancy->move_in_date ?? '') }}"
                                                    class="form-control" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <br>
                            {{-- Lease --}}
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#lease-panel">
                                        Lease
                                    </button>
                                </h2>

                                <div id="lease-panel" class="accordion-collapse collapse">
                                    <div class="accordion-body">
                                        <div class="row">
                                            <div class="col-6">
                                                <label>Lease Start</label>
                                                <input type="date" name="lease_start"
                                                    value="{{ old('lease_start', $lease->start_date ?? '') }}"
                                                    class="form-control" required>
                                            </div>

                                            <div class="col-6">
                                                <label>Lease End</label>
                                                <input type="date" name="lease_end"
                                                    value="{{ old('lease_end', $lease->end_date ?? '') }}"
                                                    class="form-control" required>
                                            </div>

                                            <div class="col-12">
                                                <label>Rent Amount</label>
                                                <input type="number" name="rent" id="rent"
                                                    value="{{ old('rent', $lease->rent_amount ?? '') }}"
                                                    class="form-control" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                              <br>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#invoice-panel">
                                        Invoice
                                    </button>
                                </h2>

                                <div id="invoice-panel" class="accordion-collapse collapse">
                                    <div class="accordion-body">
                                        <div class="row">
                                            <div class="col-12">
                                                <input type="checkbox" name="create_invoice"
                                                value="{{ old('create_invoice', 1) }}"
                                                class="form-check-input" required id="create_invoice">
                                                <label for="create_invoice">Generate Invoice</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <br>

                        <button type="submit" class="btn btn-primary">
                            <i class="fal fa-save"></i> Update Tenant
                        </button>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const accordion = document.getElementById('accordionExample');

        function updateRequired(openedPanel = null) {
            accordion.querySelectorAll('input, select, textarea')
                .forEach(el => el.removeAttribute('required'));

            if (openedPanel) {
                openedPanel.querySelectorAll('input, select, textarea')
                    .forEach(el => el.setAttribute('required', 'required'));
            }
        }

        const openedOnLoad = accordion.querySelector('.accordion-collapse.show');
        updateRequired(openedOnLoad);

        accordion.addEventListener('shown.bs.collapse', function(e) {
            updateRequired(e.target);
        });

        accordion.addEventListener('hidden.bs.collapse', function() {
            updateRequired(
                accordion.querySelector('.accordion-collapse.show')
            );
        });
    });

    $('#property_id').on('change', function() {
        var property = $(this).val();

        $.ajax({
            url: '/admin/get_units/' + property,
            type: 'GET',
            success: function(response) {

                $('#units').empty()
                    .append('<option value="">Select Unit</option>');

                if (response.count > 0) {
                    response.unit.forEach(function(unit) {
                        $('#units').append(`
                            <option value="${unit.id}" data-rent="${unit.rent}">
                                ${unit.name ?? unit.unit_no} - $${unit.rent ?? ''}
                            </option>
                        `);
                    });
                }
            }
        });
    });

    $('#units').on('change', function() {
        const rent = $(this).find(':selected').data('rent') || '';
        $('#rent').val(rent);
    });
</script>
@endpush
