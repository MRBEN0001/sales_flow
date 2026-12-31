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
            'name' => 'required|string|max:255',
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

        $shop = Shop::create([
            'name' => $request->shop_name,
            'plan' => $planName,
            'plan_ends_at' => $planEnds,
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'level' => 1,
            'shop_id' => $shop->id,
        ]);

        return redirect()->route('login')->with('success', 'Shop created. Please login.');
    }
}