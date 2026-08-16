<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\dashboard\UpdateHeroSectionRequest;
use App\Models\HeroSection;
use App\Utils\ImageManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HeroSectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $hero_section = HeroSection::first();

        return view('admin_dasboard.hero_section', compact('hero_section'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
   public function update(UpdateHeroSectionRequest $request, string $id)
{
    DB::beginTransaction();

    try {

        $hero_section = HeroSection::findOrFail($id);

        $hero_section->update(
            $request->safe()->except('image')
        );

        if ($request->hasFile('image')) {

            ImageManager::deleteimage($hero_section->image);

            
            $path = ImageManager::uploadImage(
                $request->image,
                'hero_section_images'
            );

            
            $hero_section->update([
                'image' => $path
            ]);
        }

        DB::commit();

        return redirect()
            ->back()
            ->with(
                'success',
                'The Hero Section Has Been Updated Successfully!'
            );

    } catch (\Throwable $th) {

        DB::rollBack();

        return redirect()
            ->back()
            ->with(
                'error',
                'Please Try Again!'
            );
    }
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
