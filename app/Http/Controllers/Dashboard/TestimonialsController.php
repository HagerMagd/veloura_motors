<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\dashboard\TestimonialsRequest;
use App\Http\Requests\dashboard\UpdateTestimonialsRequest;
use App\Models\Testimonial;
use App\Utils\ImageManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TestimonialsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()

    {
        $testimonials = Testimonial::latest()->paginate(9);
        return view('admin_dasboard.testimonials', compact('testimonials'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin_dasboard.createtestimonials');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TestimonialsRequest $request)
    {


        DB::beginTransaction();
        try {
            $path = ImageManager::uploadImage($request->image, 'testimonials');
            $testimonials = Testimonial::create([
                'name' => $request->name,
                'image' => $path,
                'job_title' => $request->job_title,
                'comment' => $request->comment,
                'rating' => $request->rating,

            ]);


            DB::commit();
            return redirect()->back()->with('success', 'The Testimonial Has Been Added Successfully ! ');
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
            return redirect()->back()->with('error', $th->getMessage());
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTestimonialsRequest $request, string $id)
    {
        $testimonial = Testimonial::findOrFail($id);

        $testimonial->update($request->safe()->except('_token', 'image', '_method'));
        DB::beginTransaction();
        try {
            if ($request->hasFile('image')) {
                ImageManager::deleteimage($testimonial->image);
                $path = ImageManager::uploadImage($request->image, 'testimonials');
                $testimonial->update(['image' => $path]);
            }
            DB::commit();
            return redirect()->back()->with('success', 'The Testimonial Has Been Updateded Successfully ! ');
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
            return redirect()->back()->with('error', $th->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $testimonial = Testimonial::findOrFail($id);
        if (!$testimonial->image == null) {
            ImageManager::deleteimage($testimonial->image);
        }

        if ($testimonial->delete()) {
            return redirect()->back()->with('success', 'The Testimonial Has Been Deleteded Successfully ! ');
        } else {
            return redirect()->back()->with('error', 'please Try Again ! ');
        }
    }
}
