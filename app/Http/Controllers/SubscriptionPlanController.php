<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubscriptionPlanController extends Controller
{
    public function index()
    {
        $subscriptionPlans = SubscriptionPlan::latest()->paginate(10);
        return view('admin.subscription-plan.index-subscription-plan', compact('subscriptionPlans'));
    }

    public function create()
    {
        return view('admin.subscription-plan.create-subscription-plan');
    }

    public function store(Request $request)
    {
        // Validate form data
        $validated = $request->validate([
            'plan_name' => 'required|string|max:50',
            'connect' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'features' => 'nullable|string',
        ], [
            'plan_name.required' => 'Please enter a subscription plan name.',
            'plan_name.max' => 'Plan name cannot exceed 50 characters.',

            'connect.required' => 'Please enter the number of connects.',
            'connect.integer' => 'Connect must be a whole number.',
            'connect.min' => 'Connect must be at least 1.',

            'price.required' => 'Please enter the plan price.',
            'price.numeric' => 'Price must be a valid number.',
            'price.min' => 'Price cannot be negative.',

            'duration_days.required' => 'Please enter the plan duration.',
            'duration_days.integer' => 'Duration must be a whole number.',
            'duration_days.min' => 'Duration must be at least 1 day.',

            'features.string' => 'Features must be valid text.',
        ]);

        // Store data
        SubscriptionPlan::create($validated);

        return redirect()
            ->route('subscription-plans.index')
            ->with('success', 'Subscription plan created successfully!');
    }

    public function show(SubscriptionPlan $subscriptionPlan)
    {
        return view('admin.subscription-plan.view-subscription-plan', compact('subscriptionPlan'));
    }

    public function edit(SubscriptionPlan $subscriptionPlan)
    {
        // print_r($subscription-plan);
        return view('admin.subscription-plan.edit-subscription-plan', compact('subscriptionPlan'));
    }

    public function update(Request $request, SubscriptionPlan $subscriptionPlan)
    {
        $validated = $request->validate([
            'plan_name' => 'required|string|max:50',
            'connect' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'features' => 'nullable|string',
        ], [
            'plan_name.required' => 'Please enter a subscription plan name.',
            'plan_name.max' => 'Plan name cannot exceed 50 characters.',

            'connect.required' => 'Please enter the number of connects.',
            'connect.integer' => 'Connect must be a whole number.',
            'connect.min' => 'Connect must be at least 1.',

            'price.required' => 'Please enter the plan price.',
            'price.numeric' => 'Price must be a valid number.',
            'price.min' => 'Price cannot be negative.',

            'duration_days.required' => 'Please enter the plan duration.',
            'duration_days.integer' => 'Duration must be a whole number.',
            'duration_days.min' => 'Duration must be at least 1 day.',

            'features.string' => 'Features must be valid text.',
        ]);

        $subscriptionPlan->update($validated);

        return redirect()
            ->route('subscription-plans.index')
            ->with('success', 'Subscription plan updated successfully!');
    }

    public function destroy(SubscriptionPlan $subscriptionPlan)
    {
        $subscriptionPlan->delete();

        return redirect()->route('subscription-plans.index')
            ->with('success', 'Deleted successfully.');
    }
}
