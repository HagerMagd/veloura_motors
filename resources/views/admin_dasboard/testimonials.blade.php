@extends('layouts.layout-admin-dashboard.app')

@section('title', 'Testimonials')

@section('body')

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold">
                Testimonials
            </h2>

            <p class="text-muted mb-0">
                Manage Customer Reviews
            </p>

        </div>

        <a href="{{ route('dashboard.testimonial.create') }}" class="btn btn-dashboard">

            <i class="bi bi-plus-circle me-2"></i>

            Add Testimonial

        </a>

    </div>

    <div class="dashboard-box">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>

                    <tr>

                        <th>#</th>

                        <th>Image</th>

                        <th>Name</th>

                        <th>Job Title</th>

                        <th>Rating</th>

                        <th>Comment</th>

                        <th>Created</th>

                        <th>Actions</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($testimonials as $testimonial)

                        <tr>

                            <td>

                                {{ $loop->iteration }}

                            </td>

                            <td>

                                <img src="{{ asset('uploads/' . $testimonial->image) }}" class="testimonial-img">

                            </td>

                            <td>

                                {{ $testimonial->name }}

                            </td>

                            <td>

                                {{ $testimonial->job_title }}

                            </td>

                            <td>

                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= $testimonial->rating)
                                        <i class="bi bi-star-fill text-warning"></i>
                                    @else
                                        <i class="bi bi-star text-warning"></i>
                                    @endif
                                @endfor

                            </td>

                            <td>

                                <span class="comment">

                                    {{ $testimonial->comment }}

                                </span>

                            </td>

                            <td>

                                {{ $testimonial->created_at->diffForHumans() }}

                            </td>

                            <td>

                                <div class="d-flex gap-2">

                                    <a href="#" class="btn btn-sm btn-warning edit-testimonial-btn"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editTestimonialModal"
                                        data-id="{{ $testimonial->id }}" 
                                        data-name="{{ $testimonial->name }}"
                                        data-job="{{ $testimonial->job_title }}" 
                                        data-comment="{{ $testimonial->comment }}"
                                        data-rating="{{ $testimonial->rating }}"
                                        data-image="{{ asset('uploads/' . $testimonial->image) }}">

                                        <i class="bi bi-pencil-square"></i>

                                    </a>

                                    <form action="{{ route('dashboard.testimonial.destroy', $testimonial->id) }}"
                                        method="POST">

                                        @csrf

                                        @method('DELETE')

                                        <button class="btn btn-sm btn-danger">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8" class="text-center text-muted py-5">

                                No Testimonials Found

                            </td>

                        </tr>

                    @endforelse
                    {{ $testimonials->links() }}

                </tbody>

            </table>

        </div>

    </div>

    <div class="modal fade" id="editTestimonialModal" tabindex="-1">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form
                id="editTestimonialForm"
                method="POST"
                enctype="multipart/form-data"
                action="{{ route('dashboard.testimonial.update',$testimonial->id) }}">



                @csrf
                @method('PUT')

                <div class="modal-header">

                    <h5 class="modal-title">

                        Edit Testimonial

                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">

                    </button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label>Name</label>

                        <input
                            type="text"
                            class="form-control"
                            id="edit_name"
                            name="name" >

                    </div>

                    <div class="mb-3">

                        <label>Job Title</label>

                        <input
                            type="text"
                            class="form-control"
                            id="edit_job"
                            name="job_title" >
                            

                    </div>

                    <div class="mb-3">

                        <label>Comment</label>

                        <textarea
                            rows="5"
                            class="form-control"
                            id="edit_comment"
                            name="comment" ></textarea>

                    </div>

                    <div class="mb-3">

                        <label>Rating</label>

                        <select
                            class="form-select"
                            id="edit_rating"
                            name="rating">

                            <option value="1">⭐</option>
                            <option value="2">⭐⭐</option>
                            <option value="3">⭐⭐⭐</option>
                            <option value="4">⭐⭐⭐⭐</option>
                            <option value="5">⭐⭐⭐⭐⭐</option>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label>Image</label>

                        <input
                            type="file"
                            class="form-control"
                            id="edit_image"
                            name="image">

                    </div>

                    <div class="text-center">

                        <img
                            id="edit_preview"
                            src=""
                            width="150"
                            height="150"
                            class="rounded-circle"
                            style="object-fit:cover">

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        class="btn btn-dashboard" type="submit">

                        Update

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection

@push('js')

<script>

document.querySelectorAll('.edit-testimonial-btn').forEach(btn=>{

    btn.addEventListener('click',function(){

        document.getElementById('edit_name').value =
            this.dataset.name;

        document.getElementById('edit_job').value =
            this.dataset.job;

        document.getElementById('edit_comment').value =
            this.dataset.comment;

        document.getElementById('edit_rating').value =
            this.dataset.rating;

        document.getElementById('edit_preview').src =
            this.dataset.image;

        document.getElementById('editTestimonialForm').action =
            "/dashboard/testimonial/" + this.dataset.id;

    });

});

document.getElementById('edit_image').addEventListener('change',function(e){

    let reader = new FileReader();

    reader.onload = function(){

        document.getElementById('edit_preview').src =
            reader.result;

    }

    if(e.target.files.length){

        reader.readAsDataURL(e.target.files[0]);

    }

});

</script>

@endpush