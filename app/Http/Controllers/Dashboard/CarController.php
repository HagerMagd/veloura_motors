<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\dashboard\CarRequest;
use App\Http\Requests\dashboard\UpdateCarRequest;
use App\Models\Car;
use App\Utils\ImageManager;
use BadMethodCallException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use PhpParser\Node\Stmt\Foreach_;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cars = Car::with('brand')->latest()->paginate(9);
        return view('admin_dasboard.cars', compact('cars'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin_dasboard.createcar');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CarRequest $request)
    {
        DB::beginTransaction();
        try {
            $car = Car::create($request->safe()->except('_token', 'images'));
            if ($request->hasFile('images')) {
                $images = ImageManager::uploadImages($request->images, 'cars');
                foreach ($images as $image) {
                    $car->carimages()->create(['path' => $image]);
                }
            }

            DB::commit();
            return redirect()->back()->with('success', 'The Car Has Been Uploaded Successfully ! ');
        } catch (\Throwable $th) {

            DB::rollBack();
            dd($th);

            return redirect()->back()->with('error', 'Please Try again !');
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
        $car = Car::findOrFail($id);

        return view('admin_dasboard.editcar', compact('car'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCarRequest $request, string $id)
    {
        DB::beginTransaction();
        try {
            $car = Car::findOrFail($id);
            $car->update($request->safe()->except('_token', '_method', 'images'));
            if ($request->hasFile('images')) {
                foreach ($car->carimages as $oldimage) {
                    ImageManager::deleteImage($oldimage->path);
                }
                 $car->carimages()->delete();
                $paths = ImageManager::uploadImages($request->images, 'cars');
                foreach ($paths as $image) {

                    $car->carimages()->create([
                        'path' => $image,
                    ]);
                }
            }
            DB::commit();
            return redirect()->back()->with('success', 'The Car Has Been Updateded Successfully ! ');
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
            return redirect()->back()->with('error', 'Please Try again !');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
     public function destroy(string $id)
    {
        DB::beginTransaction();
        try {
            $car=Car::findOrFail($id);
        if($car->carimages->isNotEmpty()){
            foreach($car->carimages as $old_image){
                ImageManager::deleteimage($old_image->path);
            }
            $car->carimages()->delete();
            
        }

        $car->delete();
         DB::commit();
            return redirect()->back()->with('success', 'The Car Has Been Deleted Successfully ! ');
        } catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Please Try again !');

        }
        
        
            
    
    }
   
}
