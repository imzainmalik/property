@extends('layouts.adminLayout')

@section('content')
    <div class="content-card">
        <div class="container-fluid p-0">
            <div class="page-title">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <div class="content">
                            <h3>Edit Agreement</h3>
                            <p>Manage Agreements.</p>
                        </div>
                    </div>
                    <div class="col-md-5 text-center text-md-end">
                        {{-- <a href="javascript:;" class="btn btn-white btn-icon"><i class="fal fa-file-import"></i> Import</a> --}}
                        <a href="{{ route('admin.agreements.index') }}" class="btn btn-dark btn-icon"><i class="fal fa-plus">
                            </i> All Agreement</a>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="primary-card">
                        <form method="POST"
                            action="{{ route('admin.agreements.update', $agreement) }}"
                            enctype="multipart/form-data">

                            @csrf
                            @method('PUT')

                            <div class="row mb-3">

                                <div class="col-md-6">
                                    <label>Title</label>
                                    <input type="text"
                                        name="title"
                                        class="form-control"
                                        value="{{ $agreement->title }}"
                                        required>
                                </div>

                                <div class="col-md-6">
                                    <label>Status</label>
                                    <select name="status" class="form-control">
                                        @foreach(['draft','sent','signed','terminated','expired'] as $status)
                                            <option value="{{ $status }}"
                                                {{ $agreement->status == $status ? 'selected' : '' }}>
                                                {{ ucfirst($status) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>

                            <div class="mb-3">
                                <label>Replace File</label>
                                <input type="file"
                                    name="file"
                                    class="form-control">
                            </div>

                            <button class="btn btn-primary">Update Agreement</button>


                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
