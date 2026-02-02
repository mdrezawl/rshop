<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class UserAddressController extends Controller
{
    public function index()
    {
        return redirect()->route('account.index', ['tab' => 'addresses']);
    }

    public function store(Request $request)
    {
        try {
            $data = $request->all();
            // Handle both prefixed and non-prefixed fields
            $name = $request->input('name', $request->input('addr_name'));
            $phone = $request->input('phone', $request->input('addr_phone'));
            $line1 = $request->input('line1', $request->input('addr_line1'));
            $line2 = $request->input('line2', $request->input('addr_line2'));
            $city = $request->input('city', $request->input('addr_city'));
            $state = $request->input('state', $request->input('addr_state'));
            $postcode = $request->input('postcode', $request->input('addr_postcode'));
            $country = $request->input('country', $request->input('addr_country', 'Bangladesh'));

            $validator = Validator::make([
                'name' => $name,
                'phone' => $phone,
                'line1' => $line1,
                'city' => $city,
            ], [
                'name' => 'required|string|max:255',
                'phone' => 'required|string|max:20',
                'line1' => 'required|string|max:500',
                'city' => 'required|string|max:100',
            ]);

            if ($validator->fails()) {
                return redirect()->route('account.index', ['tab' => 'addresses'])
                    ->withErrors($validator)
                    ->withInput();
            }

            Auth::user()->addresses()->create([
                'name' => $name,
                'phone' => $phone,
                'line1' => $line1,
                'line2' => $line2,
                'city' => $city,
                'state' => $state,
                'postcode' => $postcode,
                'country' => $country,
            ]);

            return redirect()->route('account.index', ['tab' => 'addresses'])
                ->with('success', 'Address added successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Could not save address. '.$e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $address = Auth::user()->addresses()->findOrFail($id);

            $name = $request->input('name', $request->input('addr_name', $address->name));
            $phone = $request->input('phone', $request->input('addr_phone', $address->phone));
            $line1 = $request->input('line1', $request->input('addr_line1', $address->line1));
            $line2 = $request->input('line2', $request->input('addr_line2', $address->line2));
            $city = $request->input('city', $request->input('addr_city', $address->city));
            $state = $request->input('state', $request->input('addr_state', $address->state));
            $postcode = $request->input('postcode', $request->input('addr_postcode', $address->postcode));
            $country = $request->input('country', $request->input('addr_country', $address->country));

            $address->update([
                'name' => $name,
                'phone' => $phone,
                'line1' => $line1,
                'line2' => $line2,
                'city' => $city,
                'state' => $state,
                'postcode' => $postcode,
                'country' => $country,
            ]);

            return redirect()->route('account.index', ['tab' => 'addresses'])->with('success', 'Address updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Could not update address. '.$e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $address = Auth::user()->addresses()->findOrFail($id);
            $address->delete();

            return redirect()->route('account.index', ['tab' => 'addresses'])->with('success', 'Address deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error deleting address.');
        }
    }
}
