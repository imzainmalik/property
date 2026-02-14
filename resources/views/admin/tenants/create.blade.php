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

                        <form method="POST" action="{{ route('admin.tenants.store') }}">
                            @csrf

                            <div class="row">
                                <div class="col-6">
                                    <label>Name</label>
                                    <input name="name" class="form-control" required>
                                </div>

                                <div class="col-6">
                                    <label>Email</label>
                                    <input name="email" class="form-control" type="email" required>
                                </div>

                                <div class="col-6">
                                    <label>Phone</label>
                                    <input name="phone" class="form-control">
                                </div>

                                <div class="col-6">
                                    <label>Password</label>
                                    <input name="password" class="form-control" type="password" required>
                                </div>

                                <div class="col-12">
                                    <label>Confirm Password</label>
                                    <input name="password_confirmation" class="form-control" type="password" required>
                                </div>
                            </div>

                            {{--  --}}


                            <div class="accordion" id="accordionExample">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#property" aria-expanded="true" aria-controls="property">
                                            Assign Property
                                        </button>
                                    </h2>
                                    <div id="property" class="accordion-collapse collapse show"
                                        aria-labelledby="headingOne">
                                        <div class="accordion-body">
                                            <div class="row">
                                                <div class="col-6">
                                                    <label>Property</label>
                                                    <select class="form-control" required name="property_id"
                                                        id="property_id">
                                                        <option value="">Select Property</option>
                                                        @foreach ($properties as $property)
                                                            <option value="{{ $property->id }}">{{ $property->name }} -
                                                                {{ $property->address }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-6">
                                                    <label>Units</label>
                                                    <select class="form-control" required name="units" id="units">
                                                        <option value="">Select Units</option>

                                                    </select>
                                                </div>
                                                <div class="col-12">
                                                    <label>Move-In Date</label>
                                                    <input type="date" name="movein" required class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#lease-panel" aria-expanded="false" aria-controls="lease-panel">
                                            Lease
                                        </button>
                                    </h2>
                                    <div id="lease-panel" class="accordion-collapse collapse" aria-labelledby="headingTwo">
                                        <div class="accordion-body">
                                            <div class="row">
                                                <div class="col-6">
                                                    <label>Lease start</label>
                                                    <input type="date" name="lease_start" required class="form-control">
                                                </div>
                                                <div class="col-6">
                                                    <label>Lease End</label>
                                                    <input type="date" name="lease_end" required class="form-control">
                                                </div>

                                                <div class="col-12">
                                                    <label>Rent Amount</label>
                                                    <input type="number" name="rent" id="rent" required
                                                        class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#invoice-panel">
                                            Invoice
                                        </button>
                                    </h2>

                                    <div id="invoice-panel" class="accordion-collapse collapse">
                                        <div class="accordion-body">
                                            <div class="row">
                                                <div class="col-12">
                                                    <input type="checkbox" name="create_invoice"
                                                        value="{{ old('create_invoice', 1) }}" class="form-check-input"
                                                        required id="create_invoice">
                                                    <label for="create_invoice">Generate Invoice</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <button type="submit" class="btn btn-primary">Save</button>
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

            // 🔹 Function to update required fields
            function updateRequired(openedPanel = null) {

                // Remove required from ALL accordion inputs
                accordion.querySelectorAll('input, select, textarea')
                    .forEach(el => el.removeAttribute('required'));

                // Add required only to visible panel
                if (openedPanel) {
                    openedPanel.querySelectorAll('input, select, textarea')
                        .forEach(el => el.setAttribute('required', 'required'));
                }
            }

            // ✅ On page load (for default opened panel)
            const openedOnLoad = accordion.querySelector('.accordion-collapse.show');
            updateRequired(openedOnLoad);

            // ✅ When panel opens
            accordion.addEventListener('shown.bs.collapse', function(e) {
                updateRequired(e.target);
            });

            // ✅ When panel closes
            accordion.addEventListener('hidden.bs.collapse', function() {
                updateRequired(
                    accordion.querySelector('.accordion-collapse.show')
                );
            });

        });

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

        $('#units').on('change', function() {
            const rent = $(this).find(':selected').data('rent') || '';
            $('#rent').val(rent);
        });
    </script>
@endpush
