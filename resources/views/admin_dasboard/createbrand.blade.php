@extends('layouts.layout-admin-dashboard.app')

@section('title', 'Add Brand')

@section('body')

    <div class="mb-4">

        <h2 class="fw-bold">

            Add New Brand

        </h2>

        <p class="text-muted">

            Create a new brand

        </p>

    </div>



    <form action="{{ route('dashboard.brand.store') }}" method="post" enctype="multipart/form-data">

        @csrf

        <div class="row">

            <div class="col-lg-8">

                <div class="dashboard-box">

                    <h4 class="mb-4">

                        Brand Information

                    </h4>

                    <div class="mb-4">

                        <label class="form-label">

                            Brand Name

                        </label>

                        <input type="text" class="form-control" placeholder="Enter brand name" name="name"
                            value=" {{ old('name') }}">

                    </div>
                    @error('name')
                        <small class="text-danger">

                            {{ $message }}

                        </small>
                    @enderror

                </div>

            </div>

            <div class="col-lg-4">

                <div class="dashboard-box">

                    <h4 class="mb-4">

                        Brand Logo

                    </h4>

                    <div class="logo-preview">

                        <i class="bi bi-image fs-1"></i>

                        <p class="mt-2">

                            Logo Preview

                        </p>

                    </div>

                    <input type="file" class="form-control mt-3" name="logo_path">

                    @error('logo_path')
                        <small class="text-danger">

                            {{ $message }}

                        </small>
                    @enderror

                    <button class="btn btn-dashboard w-100 mt-4" type="submit">

                        <i class="bi bi-check-circle me-2"></i>

                        Save Brand

                    </button>

                </div>

            </div>

        </div>

    </form>


@endsection
