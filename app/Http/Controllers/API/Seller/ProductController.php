<?php

namespace App\Http\Controllers\API\Seller;

use Throwable;
use App\Traits\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Services\ProductService;
use  App\Models\Product;
use App\Http\Requests\Seller\StoreProductRequest;
use App\Http\Requests\Seller\UpdateProductRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected ProductService $productService
    ) {}

    public function store(StoreProductRequest $request)
{
    try {

        $product = $this->productService
            ->createProduct(

                auth()->id(),

                $request->validated(),

                $request->file('image')
            );

        return $this->success(

            new ProductResource($product),

            'Product created successfully.'
        );

    } catch (Throwable $e) {

        return $this->error(

            $e->getMessage(),

            500
        );
    }
    
}
public function index()
{
    try {

        $products = $this->productService
            ->getSellerProducts(auth()->id());

        return $this->success(

            $products,

            'Seller products fetched successfully.'
        );

    } catch (Throwable $e) {

        return $this->error(

            'Something went wrong.',

            500
        );
    }
}

public function update(UpdateProductRequest $request, $id)
{
    try {

        $product = Product::findOrFail($id);

        $updatedProduct = $this->productService->updateProduct(

            $product,

            $request->validated(),

            $request->file('image')
        );

        return $this->success(
            new ProductResource($updatedProduct),
            'Product updated successfully.'
        );

    } catch (Throwable $e) {

        return $this->error(
            $e->getMessage(),
            500
        );
    }
}

public function destroy($id)
{
    try {

        $product = Product::findOrFail($id);

        $this->productService->deleteProduct($product);

        return $this->success(

            null,

            'Product deleted successfully.'
        );

    } catch (Throwable $e) {

        return $this->error(

            'Something went wrong.',

            500
        );
    }
}
}