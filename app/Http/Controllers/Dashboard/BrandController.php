<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\dashboard\CreateBrandRequest;
use App\Http\Requests\dashboard\UpdateBrandRequest;
use App\Models\Brand;
use App\Utils\ImageManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $brands = Brand::latest()->get();

    return view('admin_dasboard.createbrand', compact('brands'));
}
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $brands = Brand::latest()->get();
        return view('admin_dasboard.createbrand',compact('brands'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateBrandRequest $request)
    {
        DB::beginTransaction();
        try {
                $path = ImageManager::uploadImage($request->logo_path, 'brands');
                $brand = Brand::create([
                    'name'=>$request->name,
                    'logo_path' =>$path,
                ]);
                
            
        DB::commit();
        return redirect()->back()->with('success', 'The Brand Has Been Added Successfully ! ');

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
        return $id;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBrandRequest $request, string $id)
{
    DB::beginTransaction();

    try {
        $brand = Brand::findOrFail($id);

        $brand->update(
            $request->safe()->except([
                '_token',
                '_method',
                'logo_path',
            ])
        );

        if ($request->hasFile('logo_path')) {
            $newImage = ImageManager::generateImageName(
                $request->file('logo_path')
            );

            $path = ImageManager::storeImageInLocal(
                $request->file('logo_path'),
                'brands',
                $newImage
            );

            if ($brand->logo_path) {
                ImageManager::deleteimage($brand->logo_path);
            }

            $brand->update([
                'logo_path' => $path,
            ]);
        }

        DB::commit();

        return redirect()
            ->route('dashboard.brand.index')
            ->with('success', 'Brand updated successfully!');

    } catch (\Throwable $th) {
        DB::rollBack();

        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'Unable to update brand. Please try again.');
    }
}

    /**
     * Remove the specified resource from storage.
     */
  public function destroy(string $id)
{
    $brand = Brand::findOrFail($id);

    if ($brand->logo_path) {
        ImageManager::deleteimage($brand->logo_path);
    }

    $brand->delete();

    return redirect()
        ->route('dashboard.brand.index')
        ->with('success', 'Brand deleted successfully!');
}
}
