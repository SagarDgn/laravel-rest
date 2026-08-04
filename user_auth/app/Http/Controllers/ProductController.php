<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Product::all();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $product = Product::create([
            'name'=> $request->name,
            'price'=>$request->price,
            'description'=> $request->description
        ]);
        return response()->json($product,201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return Product::find($id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $product=Product::find($id);
        if(!$product){
            return response()->json(['message'=> 'product not found'], 404);
        }
        $product->update([
            'name'=>$request->name,
            'price'=>$request->price,
            'description'=> $request->description

        ]);
          return response()->json($product, 200);
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
         $product=Product::find($id);
        if(!$product){
            return response()->json(['message'=> 'product not found'], 404);
        }

        $product->delete();
        return response()-> json(['message'=> 'Productt deleted'], 201);
    }
}
