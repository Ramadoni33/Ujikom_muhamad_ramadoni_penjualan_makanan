<?php

namespace App\Http\Controllers;

use App\Models\SaleItem;
use App\Models\Sale;
use App\Models\Product;
use Illuminate\Http\Request;

class SaleItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $saleItems = SaleItem::with('sale.customer', 'product')->orderBy('id', 'desc')->get();
        return view('detailpenjulan.index', compact('saleItems'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $sales = Sale::with('customer')->get();
        $products = Product::all();
        return view('detailpenjulan.create', compact('sales', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'sale_id' => 'required|exists:sales,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
        ]);

        SaleItem::create($request->all());

        // Update sale total
        $this->updateSaleTotal($request->sale_id);

        return redirect()->route('sale-items.index')->with('success', 'Item penjualan berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $saleItem = SaleItem::with('sale.customer', 'product')->findOrFail($id);
        return view('detailpenjulan.show', compact('saleItem'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $saleItem = SaleItem::findOrFail($id);
        $sales = Sale::with('customer')->get();
        $products = Product::all();
        return view('detailpenjulan.edit', compact('saleItem', 'sales', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'sale_id' => 'required|exists:sales,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
        ]);

        $saleItem = SaleItem::findOrFail($id);
        $oldSaleId = $saleItem->sale_id;

        $saleItem->update($request->all());

        // Update totals for both old and new sale if sale changed
        if ($oldSaleId != $request->sale_id) {
            $this->updateSaleTotal($oldSaleId);
        }
        $this->updateSaleTotal($request->sale_id);

        return redirect()->route('sale-items.index')->with('success', 'Item penjualan berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $saleItem = SaleItem::findOrFail($id);
        $saleId = $saleItem->sale_id;

        $saleItem->delete();

        // Update sale total
        $this->updateSaleTotal($saleId);

        return redirect()->route('sale-items.index')->with('success', 'Item penjualan berhasil dihapus');
    }



    /**
     * Update the total amount of a sale based on its items
     */
    private function updateSaleTotal($saleId)
    {
        $sale = Sale::findOrFail($saleId);
        $total = $sale->saleItems()->sum(\DB::raw('quantity * price'));
        $sale->update(['total_amount' => $total]);
    }
}
