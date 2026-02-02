<?php

namespace App\Http\Controllers\Seller\Auth;

use App\Http\Controllers\Controller;
use App\Models\Seller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('seller.auth.register');
    }

    public function register(Request $request)
    {
        $this->validator($request->all())->validate();

        try {
            $seller = $this->create($request->all());

            return redirect()->route('seller.login')->with('success', 'Registration successful! Your account is pending approval. You will be notified once approved.');
        } catch (\Exception $e) {
            return back()->with('error', 'Registration service is temporarily unavailable. ' . $e->getMessage())->withInput();
        }
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'shop_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:sellers'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'address' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'personal_id' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'business_tax_id' => ['required', 'string', 'max:50'],
            'business_entity_classification' => ['nullable', 'string'],
            'non_us_entity_type' => ['nullable', 'string'],
            'gs1_company_prefix' => ['nullable', 'string'],
        ]);
    }

    protected function create(array $data)
    {
        $personalIdPath = null;
        if (isset($data['personal_id']) && $data['personal_id'] instanceof \Illuminate\Http\UploadedFile) {
            $personalIdPath = $data['personal_id']->store('seller-ids', 'public');
        }

        return Seller::create([
            'shop_name' => $data['shop_name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => Hash::make($data['password']),
            'address' => $data['address'] ?? null,
            'description' => $data['description'] ?? null,
            'personal_id' => $personalIdPath,
            'business_tax_id' => $data['business_tax_id'],
            'business_entity_classification' => $data['business_entity_classification'] ?? null,
            'non_us_entity_type' => $data['non_us_entity_type'] ?? null,
            'gs1_company_prefix' => $data['gs1_company_prefix'] ?? null,
            'status' => 'pending', // Default status is pending
        ]);
    }
}
