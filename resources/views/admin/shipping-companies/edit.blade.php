@extends('admin.layout.master')

@push('styles')
<link href="{{ asset('assets/plugin/tagify/tagify.css') }}" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="{{ asset('assets/libs/sweetalert2/sweetalert2.min.css') }}">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
@endpush
@section('content')
@include('admin.layout.response_message')
<!-- Page Header -->
<div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
    <a class="btn btn-dark" href="{{ url()->previous() }}">Back</a>
    <div class="ms-md-1 ms-0">
        <nav>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('admin-dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit Shipping Company</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header Close -->

<div class="row">
    <div class="col-xl-12">
       
        <form action="{{route('admin-'.$model.'.update',base64_encode($shipping_company->id))}}" method="post" id="shippingcompanyForm"
            enctype="multipart/form-data">
            @csrf
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                        Edit Shipping Company
                    </div>
                </div>
       
<div class="card-body">
    <div class="row">

        <!-- Name -->
        <div class="col-xl-6 col-md-6">
            <div class="mb-3">
                <label for="edit_name" class="form-label">
                    <span class="text-danger">* </span>Name
                </label>
                <input type="text"
                    class="form-control @error('name') is-invalid @enderror"
                    id="edit_name"
                    name="name"
                    placeholder="Enter Name"
                    value="{{ old('name', $shipping_company->name) }}">

                @if ($errors->has('name'))
                    <div class="invalid-feedback">
                        {{ $errors->first('name') }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Tracking URL -->
        <div class="col-xl-6 col-md-6">
            <div class="mb-3">
                <label for="edit_tracking_url" class="form-label">
                    <span class="text-danger">* </span>Tracking URL
                </label>
                <input type="url"
                    class="form-control @error('tracking_url') is-invalid @enderror"
                    id="edit_tracking_url"
                    name="tracking_url"
                    placeholder="Enter Tracking URL"
                    value="{{ old('tracking_url', $shipping_company->tracking_url) }}">

                @if ($errors->has('tracking_url'))
                    <div class="invalid-feedback">
                        {{ $errors->first('tracking_url') }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Status -->
        <div class="col-xl-6 col-md-6">
            <div class="mb-3">
                <label for="edit_status" class="form-label">
                    <span class="text-danger">* </span>Status
                </label>
                <select
                    class="form-select @error('status') is-invalid @enderror"
                    id="edit_status"
                    name="status">

                    <option value="1"
                        {{ old('status', $shipping_company->status) == '1' ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="0"
                        {{ old('status', $shipping_company->status) == '0' ? 'selected' : '' }}>
                        Inactive
                    </option>

                </select>

                @if ($errors->has('status'))
                    <div class="invalid-feedback">
                        {{ $errors->first('status') }}
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>

            </div>

            <div class="px-4 py-3 border-top border-block-start-dashed d-sm-flex justify-content-end">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>
</div>


@endsection
@push('scripts')
<!-- Select2 Cdn -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="{{ asset('assets/plugin/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<!-- Internal Select-2.js -->
<script src="{{ asset('assets/js/select2.js') }}"></script>
<script src="{{ asset('assets/js/sweet-alerts.js') }}"></script>
<script src="{{ asset('assets/js/form-validation.js') }}"></script>
<script src="{{ asset('assets/plugin/tagify/tagify.min.js') }}"></script>
<script src="{{ asset('assets/js/custom/category.js') }}"></script>
@endpush