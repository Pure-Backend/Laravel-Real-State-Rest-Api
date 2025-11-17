<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        
        $users = User::with('properties')->get();

        return response()->json($users);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()]
            // 'role' => ['string']
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->string('password')),
            'role' => 'admin'
        ]);

        return response()->json(['message' => 'Created User']);

    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        
        return response()->json($user);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        
        //Validations
        $validated = $request->validate([

            'name' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['sometimes', 'confirmed', Rules\Password::defaults()],
            'old_password' => ['sometimes', Rules\Password::defaults()]            

        ]);

        //hashing the password if it comes in the request
        if (isset($validated['password'])) {

            if (Hash::check($request->old_password, $user->password)) {
             
                $validated['password'] = bcrypt($validated['password']);

            }else{

                return response()->json(['message' => 'the old password is incorrect'], 422);

            }

        }

        if ($request->user()->can('update', $user)) {
            
            $user->update($validated);

            return response()->json(['message' => 'User updated successfully']);

        }

        return response()->json(['message' => 'you are not authorized to do this'], 403);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, User $user): JsonResponse
    {
        
        if ($request->user()->can('delete', $user)) {
            
            $user->delete();

            return response()->json(['message' => 'Deleted User']);

        }

        return response()->json(['message' => 'you are not authorized to do this'], 403);

    }
}
