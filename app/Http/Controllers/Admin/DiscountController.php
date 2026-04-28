<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Discount;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class DiscountController extends Controller
{
    /**
     * Display a listing of the discounts.
     */
    public function index()
    {
        $discounts = Discount::with(['product', 'category'])->paginate(10);
        return view('admin.discounts.index', compact('discounts'));
    }

    /**
     * Show the form for creating a new discount.
     */
    public function create()
    {
        $products = Product::all();
        $categories = Category::all();
        return view('admin.discounts.create', compact('products', 'categories'));
    }

    /**
     * Store a newly created discount in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'product_id' => 'nullable|exists:products,id',
            'category_id' => 'nullable|exists:categories,id',
            'active' => 'boolean',
        ]);

        // Ensure only one of product_id or category_id is set
        if ($request->product_id && $request->category_id) {
            return back()->withErrors(['error' => 'Discount can apply to either a product or category, not both.']);
        }

        Discount::create($request->all());

        return redirect()->route('admin.discounts.index')->with('success', 'Discount created successfully!');
    }

    /**
     * Display the specified discount.
     */
    public function show(Discount $discount)
    {
        return view('admin.discounts.show', compact('discount'));
    }

    /**
     * Show the form for editing the specified discount.
     */
    public function edit(Discount $discount)
    {
        $products = Product::all();
        $categories = Category::all();
        return view('admin.discounts.edit', compact('discount', 'products', 'categories'));
    }

    /**
     * Update the specified discount in storage.
     */
    public function update(Request $request, Discount $discount)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'product_id' => 'nullable|exists:products,id',
            'category_id' => 'nullable|exists:categories,id',
            'active' => 'boolean',
        ]);

        // Ensure only one of product_id or category_id is set
        if ($request->product_id && $request->category_id) {
            return back()->withErrors(['error' => 'Discount can apply to either a product or category, not both.']);
        }

        $discount->update($request->all());

        return redirect()->route('admin.discounts.index')->with('success', 'Discount updated successfully!');
    }

    /**
     * Remove the specified discount from storage.
     */
    public function destroy(Discount $discount)
    {
        $discount->delete();

        return redirect()->route('admin.discounts.index')->with('success', 'Discount deleted successfully!');
    }
}
