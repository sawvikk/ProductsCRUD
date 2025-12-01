<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Services\ProductService;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;

class ProductsController extends Controller
{

    protected $productService; 

    public function __construct(ProductService $productService){
        $this->productService = $productService;
    } 

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();
        return Inertia::render('Products/Index', ['products' => $products]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Products/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        $validatedProduct = $request->validated();

        $this->productService->createProduct($validatedProduct);

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $products) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $products)
    {
        return Inertia::render('Products/Edit', ['product' => $products]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $products)
    {
        $validatedProduct = $request->validated();

        $this->productService->updateProduct($products, $validatedProduct);

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $products)
    {
        $this->productService->deleteProduct($products);
        return redirect()->route('products.index')->with('success', 'Product Deleted Successfully');
    }
}
