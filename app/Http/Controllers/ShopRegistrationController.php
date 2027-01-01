<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ShopRegistrationController extends Controller
{
    public function create()
    {
        return view('shop.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'shop_name' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'plan' => 'nullable|string',
            'billing' => 'nullable|in:monthly,yearly',
        ]);

        $planName = $request->input('plan', 'free');
        $isFree = ($planName === 'free');
        if ($isFree) {
            $planEnds = now()->addDays(30);
        } else {
            $planEnds = $request->input('billing') === 'yearly' ? now()->addDays(365) : now()->addDays(30);
        }

        try {
            $shop = Shop::create([
                'name' => $request->shop_name,
                'phone' => $request->phone,
                'email' => $request->email,
                'plan' => $planName,
                'plan_ends_at' => $planEnds,
            ]);

            User::create([
                'name' => $request->shop_name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'level' => 1,
                'shop_id' => $shop->id,
            ]);

            return redirect()->route('login')->with('success', 'Shop created successfully. Login with your shop email and password.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Shop could not be created. Please try again.');
        }
    }
}