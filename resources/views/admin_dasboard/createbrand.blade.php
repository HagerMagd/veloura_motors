
@extends('layouts.layout-admin-dashboard.app')

@section('title', 'Manage Brands')

@section('body')

<div class="brand-page">

    {{-- Page Header --}}
    <div class="brand-page-header">
        <div>
            <span class="brand-eyebrow">VELOURA MOTORS</span>
            <h2>Brand Management</h2>
            <p>Manage your automotive brands, logos, and brand information.</p>
        </div>

        <div class="brand-total">
            <i class="bi bi-tags"></i>
            <div>
                <span>Total Brands</span>
                <strong>{{ $brands->count() }}</strong>
            </div>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please check the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">

        {{-- Add Brand Form --}}
        <div class="col-xl-4 col-lg-5">
            <div class="brand-panel add-brand-panel">

                <div class="panel-heading">
                    <div class="panel-icon">
                        <i class="bi bi-plus-lg"></i>
                    </div>
                    <div>
                        <h4>Add New Brand</h4>
                        <p>Create a brand for your inventory.</p>
                    </div>
                </div>

                <form action="{{ route('dashboard.brand.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="mb-4">
                        <label for="brandName" class="form-label">
                            Brand Name <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            id="brandName"
                            name="name"
                            class="form-control brand-input"
                            placeholder="e.g. Mercedes-Benz"
                            value="{{ old('name') }}"
                            required
                            maxlength="100"
                        >
                    </div>

                    <div class="mb-4">
                        <label for="brandLogo" class="form-label">
                            Brand Logo <span class="text-danger">*</span>
                        </label>

                        <div class="brand-upload-area" id="addLogoPreview">
                            <i class="bi bi-cloud-arrow-up"></i>
                            <h6>Upload Brand Logo</h6>
                            <p>PNG, JPG, WEBP or SVG</p>
                        </div>

                        <input
                            type="file"
                            id="brandLogo"
                            name="logo_path"
                            class="form-control brand-input mt-3"
                            accept=".jpg,.jpeg,.png,.webp,.svg"
                            required
                        >

                        <small class="text-muted d-block mt-2">
                            Maximum file size: 2 MB.
                        </small>
                    </div>

                    <button type="submit" class="btn brand-primary-btn w-100">
                        <i class="bi bi-check-circle me-2"></i>
                        Save Brand
                    </button>

                </form>
            </div>
        </div>

        {{-- All Brands --}}
        <div class="col-xl-8 col-lg-7">
            <div class="brand-panel">

                <div class="brands-list-header">
                    <div>
                        <h4>All Brands</h4>
                        <p>View and manage your existing brands.</p>
                    </div>

                    <span class="brand-count">
                        {{ $brands->count() }} brands
                    </span>
                </div>

                @if ($brands->isNotEmpty())

                    <div class="table-responsive">
                        <table class="table brands-table align-middle">
                            <thead>
                                <tr>
                                    <th>Brand</th>
                                    <th>Logo</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($brands as $brand)
                                    <tr>
                                        <td>
                                            <div class="brand-name-cell">
                                                <span class="brand-row-name">
                                                    {{ $brand->name }}
                                                </span>
                                                <small>
                                                    Brand #{{ $brand->id }}
                                                </small>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="brand-logo-box">
                                                @if ($brand->logo_path)
                                                    <img
                                                        src="{{ asset('uploads/' . $brand->logo_path) }}"
                                                        alt="{{ $brand->name }} logo"
                                                        loading="lazy"
                                                    >
                                                @else
                                                    <i class="bi bi-image"></i>
                                                @endif
                                            </div>
                                        </td>

                                        <td>
                                            <div class="brand-actions justify-content-end">

                                                <button
                                                    type="button"
                                                    class="brand-action-btn edit"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editBrand{{ $brand->id }}"
                                                    title="Edit brand"
                                                >
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>

                                                <button
                                                    type="button"
                                                    class="brand-action-btn delete"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#deleteBrand{{ $brand->id }}"
                                                    title="Delete brand"
                                                >
                                                    <i class="bi bi-trash3"></i>
                                                </button>

                                            </div>
                                        </td>
                                    </tr>

                                    {{-- Edit Brand Modal --}}
                                    <div class="modal fade"
                                         id="editBrand{{ $brand->id }}"
                                         tabindex="-1"
                                         aria-hidden="true">

                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content brand-modal">

                                                <div class="modal-header">
                                                    <div>
                                                        <h5 class="modal-title">Edit Brand</h5>
                                                        <p class="mb-0">
                                                            Update {{ $brand->name }} information.
                                                        </p>
                                                    </div>

                                                    <button type="button"
                                                            class="btn-close"
                                                            data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                </div>

                                                <form
                                                    action="{{ route('dashboard.brand.update', $brand->id) }}"
                                                    method="POST"
                                                    enctype="multipart/form-data"
                                                >
                                                    @csrf
                                                    @method('PUT')

                                                    <div class="modal-body">

                                                        <div class="mb-4">
                                                            <label class="form-label"
                                                                   for="editBrandName{{ $brand->id }}">
                                                                Brand Name
                                                            </label>

                                                            <input
                                                                type="text"
                                                                id="editBrandName{{ $brand->id }}"
                                                                name="name"
                                                                class="form-control brand-input"
                                                                value="{{ $brand->name }}"
                                                                required
                                                                maxlength="100"
                                                            >
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label d-block">
                                                                Current Logo
                                                            </label>

                                                            <div class="current-brand-logo">
                                                                @if ($brand->logo_path)
                                                                    <img
                                                                        src="{{ asset('uploads/' . $brand->logo_path) }}"
                                                                        alt="{{ $brand->name }} logo"
                                                                    >
                                                                @else
                                                                    <i class="bi bi-image"></i>
                                                                @endif
                                                            </div>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label"
                                                                   for="editBrandLogo{{ $brand->id }}">
                                                                Replace Logo
                                                            </label>

                                                            <input
                                                                type="file"
                                                                id="editBrandLogo{{ $brand->id }}"
                                                                name="logo_path"
                                                                class="form-control brand-input"
                                                                accept=".jpg,.jpeg,.png,.webp,.svg"
                                                            >

                                                            <small class="text-muted d-block mt-2">
                                                                Leave empty to keep the current logo.
                                                            </small>
                                                        </div>

                                                    </div>

                                                    <div class="modal-footer">
                                                        <button
                                                            type="button"
                                                            class="btn brand-cancel-btn"
                                                            data-bs-dismiss="modal"
                                                        >
                                                            Cancel
                                                        </button>

                                                        <button type="submit"
                                                                class="btn brand-primary-btn">
                                                            <i class="bi bi-check2 me-1"></i>
                                                            Save Changes
                                                        </button>
                                                    </div>

                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Delete Confirmation Modal --}}
                                    <div class="modal fade"
                                         id="deleteBrand{{ $brand->id }}"
                                         tabindex="-1"
                                         aria-hidden="true">

                                        <div class="modal-dialog modal-dialog-centered modal-sm">
                                            <div class="modal-content brand-modal">

                                                <div class="modal-body text-center p-4">
                                                    <div class="delete-warning-icon">
                                                        <i class="bi bi-trash3"></i>
                                                    </div>

                                                    <h5 class="mt-3">Delete Brand?</h5>

                                                    <p class="text-muted">
                                                        Are you sure you want to delete
                                                        <strong>{{ $brand->name }}</strong>?
                                                        This action cannot be undone.
                                                    </p>

                                                    <form
                                                        action="{{ route('dashboard.brand.destroy', $brand->id) }}"
                                                        method="POST"
                                                    >
                                                        @csrf
                                                        @method('DELETE')

                                                        <div class="d-flex gap-2 mt-4">
                                                            <button
                                                                type="button"
                                                                class="btn brand-cancel-btn flex-fill"
                                                                data-bs-dismiss="modal"
                                                            >
                                                                Cancel
                                                            </button>

                                                            <button
                                                                type="submit"
                                                                class="btn brand-delete-btn flex-fill"
                                                            >
                                                                Delete
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                @endforeach
                            </tbody>
                        </table>
                    </div>

                @else

                    <div class="brands-empty-state">
                        <div class="empty-icon">
                            <i class="bi bi-tags"></i>
                        </div>

                        <h5>No Brands Yet</h5>
                        <p>Add your first automotive brand using the form.</p>
                    </div>

                @endif

            </div>
        </div>

    </div>
</div>

@endsection


