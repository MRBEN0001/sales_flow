<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index()
    {
        $plans = Plan::orderBy('id')->get();
        return view('superadmin.plans', compact('plans'));
    }

    public function create()
    {
        return view('superadmin.plan-form', ['plan' => new Plan()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'price_monthly' => 'required|numeric|min:0',
            'price_yearly' => 'required|numeric|min:0',
            'features' => 'nullable|string',
            'is_free' => 'nullable|boolean',
        ]);
        $data['is_free'] = $request->boolean('is_free');
        Plan::create($data);
        return redirect()->route('superadmin.plans.index')->with('success', 'Plan created.');
    }

    public function edit(Plan $plan)
    {
        return view('superadmin.plan-form', compact('plan'));
    }

    public function update(Request $request, Plan $plan)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'price_monthly' => 'required|numeric|min:0',
            'price_yearly' => 'required|numeric|min:0',
            'features' => 'nullable|string',
            'is_free' => 'nullable|boolean',
        ]);
        $data['is_free'] = $request->boolean('is_free');
        $plan->update($data);
        return redirect()->route('superadmin.plans.index')->with('success', 'Plan updated.');
    }

    public function destroy(Plan $plan)
    {
        $plan->delete();
        return redirect()->route('superadmin.plans.index')->with('success', 'Plan deleted.');
    }
}