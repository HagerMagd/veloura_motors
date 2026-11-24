<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Utils\ImageManager;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

use function Laravel\Prompts\number;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'image'=>['image',
                'mimes:jpg,png,jpeg,gif,svg',
                'max:4096'],
                'phone'=>['required',],
                'address'=>['required'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'status'=>1,
            'phone'=>$request->phone,
            'address'=>$request->address,
        ]);
        if($request->hasFile('image')){
            $image_name=ImageManager::generateImageName($request->image);
            $path=ImageManager::storeImageInLocal($request->image,'users',$image_name);
            $user->update(['image'=>$path]);
            
        }

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard.user.home', absolute: false))->with('success','welcome To Veloura Motors');
    }
}
