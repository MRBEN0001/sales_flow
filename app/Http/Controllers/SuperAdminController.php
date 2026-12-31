<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuperAdminController extends Controller
{
    public function shops()
    {
        $shops = Shop::withCount('users')->orderBy('created_at', 'desc')->get();
        return view('superadmin.shops', compact('shops'));
    }

    public function show(Shop $shop)
    {
        $shop->load('users');
        return view('superadmin.shop-show', compact('shop'));
    }

    public function update(Request $request, Shop $shop)
    {
        $request->validate([
            'plan' => 'required|string',
            'plan_ends_at' => 'nullable|date',
        ]);
        $shop->update([
            'plan' => $request->plan,
            'plan_ends_at' => $request->plan_ends_at,
        ]);
        return redirect()->route('superadmin.shops.show', $shop)->with('success', 'Shop updated.');
    }
    public function destroy(Shop $shop)
    {
        $shop->delete();
        return redirect()->route('superadmin.shops')->with('success', 'Shop deleted.');
    }
    public function loginAs(Shop $shop)
    {
        $admin = User::where('shop_id', $shop->id)->where('level', 1)->first();
        if (!$admin && Shop::count() === 1) {
            $admin = User::where('level', 1)->whereNull('shop_id')->first();
            if ($admin) {
                $admin->shop_id = $shop->id;
                $admin->save();
            }
        }
        if (!$admin) {
            return redirect()->back()->with('error', 'No admin user for this shop.');
        }
        Auth::login($admin);
        request()->session()->regenerate();
        return redirect()->route('dashboard');
    }
}