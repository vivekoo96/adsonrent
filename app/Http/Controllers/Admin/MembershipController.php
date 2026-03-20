<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembershipPlan;
use Illuminate\Http\Request;

class MembershipController extends Controller
{
    public function index()
    {
        $plans = MembershipPlan::orderBy('sort_order', 'asc')->paginate(20);
        return view('admin.memberships.index', compact('plans'));
    }

    public function create()
    {
        return view('admin.memberships.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:membership_plans,name',
            'slug' => 'required|string|max:255|unique:membership_plans,slug',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'nullable|integer|min:0',
            'is_lifetime' => 'boolean',
            'features' => 'nullable|array',
            'max_listings' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['is_lifetime'] = $request->has('is_lifetime');
        $validated['is_active'] = $request->has('is_active');
        $validated['features'] = $validated['features'] ?? [];

        MembershipPlan::create($validated);

        return redirect()->route('admin.memberships.index')
            ->with('success', 'Membership plan created successfully');
    }

    public function edit(MembershipPlan $membership)
    {
        return view('admin.memberships.edit', compact('membership'));
    }

    public function update(Request $request, MembershipPlan $membership)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:membership_plans,name,' . $membership->id,
            'slug' => 'required|string|max:255|unique:membership_plans,slug,' . $membership->id,
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'nullable|integer|min:0',
            'is_lifetime' => 'boolean',
            'features' => 'nullable|array',
            'max_listings' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['is_lifetime'] = $request->has('is_lifetime');
        $validated['is_active'] = $request->has('is_active');
        $validated['features'] = $validated['features'] ?? [];

        $membership->update($validated);

        return redirect()->route('admin.memberships.index')
            ->with('success', 'Membership plan updated successfully');
    }

    public function destroy(MembershipPlan $membership)
    {
        // Check if plan has active payments
        if ($membership->payments()->exists()) {
            return back()->with('error', 'Cannot delete plan with active payments. Please contact support.');
        }

        $membership->delete();

        return redirect()->route('admin.memberships.index')
            ->with('success', 'Membership plan deleted successfully');
    }
}
