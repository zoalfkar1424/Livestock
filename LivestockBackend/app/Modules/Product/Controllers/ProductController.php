<?php

namespace App\Modules\Product\Controllers;

use App\Modules\Product\Actions\DeleteProductAction;
use App\Modules\Product\Actions\StoreProductAction;
use App\Modules\Product\Actions\UpdateProductAction;
use App\Modules\Product\DTO\StoreProductDTO;
use App\Modules\Product\DTO\UpdateProductDTO;
use App\Modules\Product\Models\Product;
use App\Modules\Product\Requests\StoreProductRequest;
use App\Modules\Product\Requests\UpdateProductRequest;
use App\Modules\Product\ViewModels\ProductIndexVM;
use App\Http\Controllers\Controller;
use App\Helpers\Helper;
use App\Modules\Product\ViewModels\ProductShowVM;


class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $data = ProductIndexVM::toArray();
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreProductRequest $storeProductRequest)
    {
        $ProductDTO = StoreProductDTO::fromRequest($storeProductRequest);
        $response = StoreProductAction::execute($ProductDTO);
        return Helper::response($response);
    }

    /**
     * Display the specified resource.
     *
     * @param Product $Product
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($Product)
    {
        //
        $Product = Product::find($Product);
        $data = ProductShowVM::toArray($Product);
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateProductRequest $updateProductRequest
     * @param Product $Product
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateProductRequest $updateProductRequest, $Product)
    {
        //
        $Product = Product::find($Product);
        $ProductDTO = UpdateProductDTO::fromRequest($updateProductRequest, $Product);
        $response = UpdateProductAction::execute($Product, $ProductDTO);
        return Helper::response($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Product $Product
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($Product)
    {
        //
        $Product = Product::find($Product);
        $response = DeleteProductAction::execute($Product);
        return Helper::response($response);
    }
}
