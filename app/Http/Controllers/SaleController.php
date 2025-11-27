<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sales = Sale::with('customer')->orderBy('id', 'desc')->get();
        return view('sales.index', compact('sales'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::all();
        $products = Product::all();
        return view('sales.create', compact('customers', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'sale_date' => 'required|date',
            'products' => 'required|array',
            'quantities' => 'required|array',
            'prices' => 'required|array',
            'discount_amount' => 'nullable|numeric|min:0',
        ]);

        $total = 0;
        foreach ($request->quantities as $index => $quantity) {
            $total += $quantity * $request->prices[$index];
        }

        $discountAmount = $request->discount_amount ?? 0;
        $finalAmount = $total - $discountAmount;

        $sale = Sale::create([
            'customer_id' => $request->customer_id,
            'total_amount' => $total,
            'discount_amount' => $discountAmount,
            'final_amount' => $finalAmount,
            'sale_date' => $request->sale_date,
        ]);

        foreach ($request->products as $index => $productId) {
            SaleItem::create([
                'sale_id' => $sale->id,
                'product_id' => $productId,
                'quantity' => $request->quantities[$index],
                'price' => $request->prices[$index],
            ]);
        }

        return redirect()->route('penjualan.show', $sale->id);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $sale = Sale::with('customer', 'saleItems.product')->findOrFail($id);
        return view('sales.show', compact('sale'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $sale = Sale::with('saleItems')->findOrFail($id);
        $customers = Customer::all();
        $products = Product::all();
        return view('sales.edit', compact('sale', 'customers', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'sale_date' => 'required|date',
            'products' => 'required|array',
            'quantities' => 'required|array',
            'prices' => 'required|array',
            'discount_amount' => 'nullable|numeric|min:0',
        ]);

        $sale = Sale::findOrFail($id);

        $total = 0;
        foreach ($request->quantities as $index => $quantity) {
            $total += $quantity * $request->prices[$index];
        }

        $discountAmount = $request->discount_amount ?? 0;
        $finalAmount = $total - $discountAmount;

        $sale->update([
            'customer_id' => $request->customer_id,
            'total_amount' => $total,
            'discount_amount' => $discountAmount,
            'final_amount' => $finalAmount,
            'sale_date' => $request->sale_date,

        ]);

        // Delete existing items
        $sale->saleItems()->delete();

        // Add new items
        foreach ($request->products as $index => $productId) {
            SaleItem::create([
                'sale_id' => $sale->id,
                'product_id' => $productId,
                'quantity' => $request->quantities[$index],
                'price' => $request->prices[$index],
            ]);
        }

        return redirect()->route('penjualan.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $sale = Sale::findOrFail($id);
        $sale->delete();
        return redirect()->route('penjualan.index');
    }


}
