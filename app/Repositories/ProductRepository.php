<?php

namespace App\Repositories;

use App\Models\Product;
use App\Repositories\Interfaces\ProductRepositoryInterface;

class ProductRepository implements ProductRepositoryInterface{
    /**
     * Retrieve all products with pagination.
     */
    public function getAllProducts()
    {
        return Product::paginate(10);
    }

    /**
     * Retrieve a single product by ID.
     */
    public function getProductById($id)
    {
        return Product::find($id);
    }

    /**
     * Create a new product.
     */
    public function createProduct(array $data)
    {
        return Product::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'stock' => $data['stock'],
            'image' => $data['image'] ?? null
        ]);
    }

    /**
     * Update an existing product.
     */
    public function updateProduct($id, array $data)
    {
        $product = Product::find($id);

        if (!$product) {
            return null;
        }

        $product->update($data);
        return $product;
    }

    /**
     * Delete a product.
     */
    public function deleteProduct($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return false;
        }

        return $product->delete();
    }

    /**
     * Search products by keyword.
     */
    public function searchProducts($keyword)
    {
        return Product::where('name', 'LIKE', "%$keyword%")
            ->orWhere('description', 'LIKE', "%$keyword%")
            ->get();
    }
}