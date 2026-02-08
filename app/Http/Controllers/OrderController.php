<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Orders = Order::all();
        return view('Orders.index', compact('Orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Orders.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
           $request->validate([
            'name' => 'required|string|max:255',
        ]);
        Order::create([
            'name' => $request->name,
        ]);
        return redirect()->route('admin.Orders.index')->with('success', 'Order created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $Orders = Order::findOrFail($id);
        return view('Orders.edit', compact('Order'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
             $request->validate([
            'name' => 'required|string|max:255',
        ]);
        $Order = Order::findOrFail($id);
        $Order->update([
            'name' => $request->name,
        ]);
        return redirect()->route('admin.Orders.index')->with('success', 'Orders updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
                $Order = Order::findOrFail($id);
        $Order->delete();
        return redirect()->route('admin.Orders.index')->with('success', 'Orders deleted successfully.');
    }
}