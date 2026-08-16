@extends('layouts.layout-admin-dashboard.app')

@section('body')

<div class="container-fluid features-page">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="mb-1">
                advantages Management
            </h2>

            <p class="text-muted mb-0">
                Manage the advantages displayed on your website
            </p>
        </div>

    </div>


    {{-- Features Box --}}
    <div class="dashboard-box">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h4 class="mb-1">
                    <i class="bi bi-stars me-2"></i>
                    Website advantages
                </h4>

                <small class="text-muted">
                    Manage your website advantages
                </small>
            </div>

            <span class="badge bg-dark">
                {{ $Advantages->count() }} advantages
            </span>

        </div>


        @forelse($Advantages as $advantage)

            <div class="feature-item">

                {{-- Icon --}}
                <div class="feature-icon">
                    <i class="{{ $advantage->icon }}"></i>
                </div>


                {{-- Information --}}
                <div class="feature-content">

                    <h5>
                        {{ $advantage->title }}
                    </h5>

                    <p>
                        {{ $advantage->description }}
                    </p>

                </div>


                {{-- Status --}}
                <div class="feature-status">

                    @if($advantage->status)

                        <span class="badge bg-success">
                            Active
                        </span>

                    @else

                        <span class="badge bg-secondary">
                            Inactive
                        </span>

                    @endif

                </div>


                {{-- Edit --}}
                <div class="feature-action">

                    <button
                        type="button"
                        class="btn btn-sm btn-warning edit-feature-btn"

                        data-bs-toggle="modal"
                        data-bs-target="#editFeatureModal"

                        data-id="{{ $advantage->id }}"
                        data-title="{{ $advantage->title }}"
                        data-description="{{ $advantage->description }}"
                        data-icon="{{ $advantage->icon }}"
                        data-status="{{ $advantage->status }}"
                    >

                        <i class="bi bi-pencil-square"></i>
                        Edit

                    </button>

                </div>

            </div>

        @empty

            <div class="text-center py-5">

                <i class="bi bi-stars fs-1 text-muted"></i>

                <h5 class="mt-3">
                    No advantage Found
                </h5>

                <p class="text-muted">
                    There are no advantage available yet.
                </p>

            </div>

        @endforelse

    </div>

</div>


{{-- =================================================
     Edit Feature Modal
================================================= --}}

<div
    class="modal fade"
    id="editFeatureModal"
    tabindex="-1"
    aria-hidden="true"
>

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <form
                id="editFeatureForm"
                method="POST"
            >

                @csrf
                @method('PUT')


                {{-- Header --}}
                <div class="modal-header">

                    <h5 class="modal-title">

                        <i class="bi bi-pencil-square me-2"></i>

                        Edit advantage

                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                    ></button>

                </div>


                {{-- Body --}}
                <div class="modal-body">

                    {{-- Title --}}
                    <div class="mb-4">

                        <label class="form-label">
                            advantage Title
                        </label>

                        <input
                            type="text"
                            name="title"
                            id="edit_feature_title"
                            class="form-control"
                            placeholder="Enter feature title"
                            required
                        >

                    </div>


                    {{-- Description --}}
                    <div class="mb-4">

                        <label class="form-label">
                            Description
                        </label>

                        <textarea
                            name="description"
                            id="edit_feature_description"
                            class="form-control"
                            rows="4"
                            placeholder="Enter feature description"
                            required
                        ></textarea>

                    </div>


                    <div class="row">

                        {{-- Icon --}}
                        <div class="col-md-8">

                            <div class="mb-4">

                                <label class="form-label">
                                    Bootstrap Icon
                                </label>

                                <input
                                    type="text"
                                    name="icon"
                                    id="edit_feature_icon"
                                    class="form-control"
                                    placeholder="bi bi-star-fill"
                                    required
                                >

                                <small class="text-muted">
                                    Enter the complete Bootstrap Icons class.
                                    Example:
                                    <strong>bi bi-star-fill</strong>
                                </small>

                            </div>

                        </div>


                        {{-- Status --}}
                        <div class="col-md-4">

                            <div class="mb-4">

                                <label class="form-label">
                                    Status
                                </label>

                                <select
                                    name="status"
                                    id="edit_feature_status"
                                    class="form-select"
                                >

                                    <option value="1">
                                        Active
                                    </option>

                                    <option value="0">
                                        Inactive
                                    </option>

                                </select>

                            </div>

                        </div>

                    </div>


                    {{-- Icon Preview --}}
                    <div class="icon-preview-box">

                        <span class="text-muted">
                            Icon Preview
                        </span>

                        <div class="icon-preview">

                            <i
                                id="feature_icon_preview"
                                class="bi bi-stars"
                            ></i>

                        </div>

                    </div>

                </div>


                {{-- Footer --}}
                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="btn btn-dashboard"
                    >

                        <i class="bi bi-check-circle me-2"></i>

                        Update advantage

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection


@push('js')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const editForm = document.getElementById('editFeatureForm');

    const titleInput = document.getElementById('edit_feature_title');
    const descriptionInput = document.getElementById('edit_feature_description');
    const iconInput = document.getElementById('edit_feature_icon');
    const statusInput = document.getElementById('edit_feature_status');
    const iconPreview = document.getElementById('feature_icon_preview');


    /*
    |--------------------------------------------------------------------------
    | Open Edit Modal
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll('.edit-feature-btn').forEach(function (button) {

        button.addEventListener('click', function () {

            const id = this.dataset.id;
            const title = this.dataset.title;
            const description = this.dataset.description;
            const icon = this.dataset.icon;
            const status = this.dataset.status;


            // Fill inputs
            titleInput.value = title;
            descriptionInput.value = description;
            iconInput.value = icon;
            statusInput.value = status;


            // Icon preview
            iconPreview.className = icon || 'bi bi-stars';


            /*
            |--------------------------------------------------------------------------
            | IMPORTANT
            | Resource update route needs the ID
            |--------------------------------------------------------------------------
            */

            editForm.action =
                '/dashboard/advantage-section/' + id;


            console.log('EDIT ID:', id);
            console.log('FORM ACTION:', editForm.action);

        });

    });


    /*
    |--------------------------------------------------------------------------
    | Live Icon Preview
    |--------------------------------------------------------------------------
    */

    iconInput.addEventListener('input', function () {

        const icon = this.value.trim();

        iconPreview.className =
            icon || 'bi bi-stars';

    });


    /*
    |--------------------------------------------------------------------------
    | Submit Debug
    |--------------------------------------------------------------------------
    */

    editForm.addEventListener('submit', function () {

        console.log('SUBMIT ACTION:', this.action);
        console.log('METHOD:', this.method);

    });

});

</script>

@endpush