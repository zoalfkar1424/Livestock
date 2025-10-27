<?php

namespace App\Modules\IProduct\Controllers;

use App\Modules\IProduct\Actions\DeleteIProductAction;
use App\Modules\IProduct\Actions\StoreIProductAction;
use App\Modules\IProduct\Actions\UpdateIProductAction;
use App\Modules\IProduct\DataTables\IProductDataTable;
use App\Modules\IProduct\DTO\StoreIProductDTO;
use App\Modules\IProduct\DTO\UpdateIProductDTO;
use App\Modules\IProduct\Models\IProduct;
use App\Modules\IProduct\Requests\StoreIProductRequest;
use App\Modules\IProduct\Requests\UpdateIProductRequest;
use App\Http\Controllers\Controller;
use App\Helpers\Helper;
use App\Modules\IProduct\ViewModels\IProductIndexVM;
use App\Modules\IProduct\ViewModels\IProductShowVM;
use Illuminate\Http\Request;

class IProductDashboardController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $data = IProductIndexVM::toArray();
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }

    /**
     * Display a datatable listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function indexDT(Request $request)
    {
        $response = IProductDataTable::toJson($request);
        return Helper::response($response);
    }

    public function searchSelectOptions()
    {
        $list = IProduct::where('key', 'like', "%" . request('q') . "%")->limit(request('limit'))->get();
        $response = Helper::createSuccessResponse(['list' => $list], '');
        return Helper::response($response);
    }

    /**
     * Display the specified resource.
     *
     * @param IProduct $IProduct
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(IProduct $IProduct)
    {
        //
        $data = IProductShowVM::toArray($IProduct);
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreIProductRequest $storeIProductRequest)
    {
        $IProductDTO = StoreIProductDTO::fromRequest($storeIProductRequest);
        $response = StoreIProductAction::execute($IProductDTO);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateIProductRequest $updateIProductRequest, $IProduct)
    {
        $IProduct = IProduct::find($IProduct);
        $IProductDTO = UpdateIProductDTO::fromRequest($updateIProductRequest, $IProduct);
        $response = UpdateIProductAction::execute($IProduct, $IProductDTO);
        return Helper::response($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param IProduct $IProduct
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($IProduct)
    {
        //
        $IProduct = IProduct::find($IProduct);
        $response = DeleteIProductAction::execute($IProduct);
        return Helper::response($response);
    }
}
