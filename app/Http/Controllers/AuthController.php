<?php

namespace App\Http\Controllers;



use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Hash;
use App\Models\Profiles;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller {

    public function home() {
        return view('index');
    }

    public function signup(Request $request, Profiles $profiles)
    {
        $validated = $request->validate([
            'full_name' => [
                'required',
                'string',
                'min:2',
                'max:100',
                'regex:/^[\pL\s\-\.\']+$/u',
                'regex:/\s+/',
            ],

            'username' => [
                'required',
                'string',
                'lowercase',
                'min:3',
                'max:30',
                'alpha_dash:ascii',
                'unique:profiles,username',
            ],


            'email' => [
                'required',
                'string',
                'lowercase',
                'email:rfc,dns',
                'max:255',
                'unique:profiles,email',
            ],


            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
                    /*->uncompromised(), for online API */
            ],

            'password_confirmation' => ['required', 'same:password'],
        ]);


        // save to database
        $profiles->__set('full_name', $validated['full_name']);
        $profiles->__set('username', $validated['username']);
        $profiles->__set('email', $validated['email']);
        $profiles->__set('password', Hash::make($validated['password']));
        $profiles->save();



        // free memory
        unset($validated['full_name']);
        unset($validated['username']);
        unset($validated['email']);
        unset($validated['password']);
        unset($validated['password_confirmation']);


        // Return to the index so the signup celebration can be shown.
        return redirect()->route('login')->with('signup_success', true);
    }

    public function login(Request $request) {

        // 1. validate requests
        $validated = $request->validate([
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
            ],
            'password' => ['required', 'string'],
        ]);



        // 2. check if user with the validated email EXIST in database
        $user = Profiles::where('email', $validated['email'])->first();



        // 3. if user email NOT EXIST or login password NOT matched in database
        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return back()->withErrors(['email' => 'These credentials do not match our records.'])->onlyInput('email');
        }

        // 4. else redirect user to dashboard
        return redirect()->route('dashboard')->cookie('profile_id', $user->getKey(), 60 * 24 * 30);
    }

    public function logout(Request $request) {
        // logout
        Auth::logout();

        // destroy session variable
        $session = $request->session();
        $session->invalidate();
        $session->regenerateToken();

        // destroy the cookie
        return redirect('/login')->withoutCookie('profile_id');
    }
}
