<?php

namespace App\Services;

use App\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ProductService{
    protected $productRepository;

    public function __construct(ProductRepositoryInterface $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function getAllProducts()
    {
        return $this->productRepository->getAllProducts();
    }

    public function getProductById($id)
    {
        $product = $this->productRepository->getProductById($id);

        if (!$product) {
            throw new ModelNotFoundException("Product not found");
        }

        return $product;
    }

    public function createProduct(array $data)
    {
        return $this->productRepository->createProduct($data);
    }

    public function updateProduct($id, array $data)
    {
        $product = $this->productRepository->updateProduct($id, $data);

        if (!$product) {
            throw new ModelNotFoundException("Product not found");
        }

        return $product;
    }

    public function deleteProduct($id)
    {
        $deleted = $this->productRepository->deleteProduct($id);

        if (!$deleted) {
            throw new ModelNotFoundException("Product not found");
        }

        return true;
    }

    public function searchProducts($keyword)
    {
        return $this->productRepository->searchProducts($keyword);
    }
}