@extends('layouts.layout-admin-dashboard.app')

@section('title', 'Manage Cars')

@section('body')

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">
                Manage Cars
            </h2>
            <p class="text-muted">
                Manage all showroom vehicles.
            </p>

        </div>

        <a href="{{ route('dashboard.cars.create') }}" class="btn btn-dashboard">

            <i class="bi bi-plus-circle me-2"></i>

            Add New Car

        </a>

    </div>
    <div class="dashboard-box">

        <div class="row mb-4 align-items-end">

            <div class="col-lg-4">

                <label class="form-label">

                    Search

                </label>

                <input type="text" class="form-control" placeholder="Search by car name...">

            </div>

            <div class="col-lg-3">

                <label class="form-label">

                    Brand

                </label>

                <select class="form-select">

                    <option>

                        All Brands

                    </option>

                </select>

            </div>

            <div class="col-lg-3">

                <label class="form-label">

                    Status

                </label>

                <select class="form-select">

                    <option>

                        All Status

                    </option>

                    <option>

                        Available

                    </option>

                    <option>

                        Sold

                    </option>

                </select>

            </div>

            <div class="col-lg-2">

                <button class="btn btn-filter w-100">

                    <i class="bi bi-funnel"></i>

                    Filter

                </button>

            </div>

        </div>

        <div class="dashboard-box">

            <div class="table-responsive">

                <table class="table align-middle table-hover">

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>Image</th>

                            <th>Car</th>

                            <th>Brand</th>

                            <th>Year</th>

                            <th>Price</th>

                            <th>Status</th>

                            <th width="180">
                                Action
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach ($cars as $car)
                            <tr>

                                <td>

                                    {{ $loop->iteration }}

                                </td>


                                <td>
                                    @if ($car->carimages->isNotEmpty())
                                        <img src="{{ asset('uploads/' . $car->carimages->first()->path) }}"
                                            class="table-image">
                                    @else
                                        <img src="{{ asset('assets/images/car-2.jpg') }}" class="table-image">
                                    @endif




                                </td>

                                <td>

                                    <strong>

                                        {{ $car->name }}

                                    </strong>

                                </td>

                                <td>

                                    {{ $car->brand->name  ?? 'No Brand'}}

                                </td>

                                <td>

                                    {{ $car->year }}

                                </td>

                                <td>

                                    ${{ number_format($car->price) }}

                                </td>

                                <td>

                                    @if ($car->status == 1)
                                        <span class="status status-success">

                                            Available

                                        </span>
                                    @else
                                        <span class="status status-danger">

                                            Sold

                                        </span>
                                    @endif

                                </td>

                               <td>

    <div class="d-flex gap-2">

        <a href="{{ route('dashboard.cars.edit', $car->id) }}"
           class="btn btn-sm btn-warning"
           title="Edit">

            <i class="bi bi-pencil-square"></i>

        </a>

        <form action="{{ route('dashboard.cars.destroy', $car->id) }}"
              method="POST"
              class="delete-car-form m-0">

            @csrf
            @method('DELETE')

            <button type="submit"
                    class="btn btn-sm btn-danger"
                    title="Delete">

                <i class="bi bi-trash"></i>

            </button>

        </form>

    </div>

</td>

                            </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

        <div class="mt-4">

            {{ $cars->links() }}

        </div>

    @endsection
    @push('js')
        <script>
            document.querySelectorAll('.delete-car-form').forEach(form => {

                form.addEventListener('submit', function(e) {

                    e.preventDefault();

                    Swal.fire({

                        title: 'Delete Car?',

                        text: 'This car and all its images will be permanently deleted!',

                        icon: 'warning',

                        showCancelButton: true,

                        confirmButtonColor: '#dc3545',

                        cancelButtonColor: '#6c757d',

                        confirmButtonText: 'Yes, Delete',

                        cancelButtonText: 'Cancel',

                        reverseButtons: true

                    }).then((result) => {

                        if (result.isConfirmed) {

                            form.submit();

                        }

                    });

                });

            });
        </script>
    @endpush
