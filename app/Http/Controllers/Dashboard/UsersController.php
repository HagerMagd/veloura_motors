<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $users = User::query();

        if ($request->search) {
            $users->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%')
                    ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->status == 'active') {

            $users->where('status', 1);
        }

        if ($request->status == 'blocked') {
            $users->where('status', 0);
        }

        if ($request->sort == 'oldest') {

            $users->oldest();
        } elseif ($request->sort == 'name') {

            $users->orderBy('name', 'asc');
        } else {

            $users->latest();
        }
        $users = $users->latest()->paginate(9);
        $latestUsers = User::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();



        return view('admin_dasboard.users.users', compact('users', 'latestUsers'));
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
        $user = User::findOrFail($id);
        return view('admin_dasboard.users.view-user', compact('user'));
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function changeStatus($id)
    {
        $user = User::findOrFail($id);
        if ($user->status == 0) {
            $user->update(['status' => 1]);
            return redirect()->back()->with('success', 'This user Has Been Active Successfully ! ');
        } else {
            $user->update(['status' => 0]);
            return redirect()->back()->with('success', 'This user Has Been Blocked Successfully ! ');
        }
    }
}
