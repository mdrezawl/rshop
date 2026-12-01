<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        if (!is_feature_enabled('UserAuth', true)) {
            return redirect()->route('home')->with('info', 'Customer registration is currently deactivated.');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        if (!is_feature_enabled('UserAuth', true)) {
            return redirect()->route('home')->with('info', 'Customer registration is currently deactivated.');
        }

        $this->validator($request->all())->validate();

        try {
            $user = $this->create($request->all());
            Auth::login($user);

            return redirect(route('home'));
        } catch (\Exception $e) {
            return back()->with('error', 'Registration service is temporarily unavailable. '.$e->getMessage())->withInput();
        }
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    protected function create(array $data)
    {
        // Removed 'role' => 'user' as it's not in the migration
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }
}
