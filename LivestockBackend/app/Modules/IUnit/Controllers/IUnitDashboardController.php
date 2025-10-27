<?php

namespace App\Modules\IUnit\Controllers;

use App\Modules\IUnit\Actions\DeleteIUnitAction;
use App\Modules\IUnit\Actions\StoreIUnitAction;
use App\Modules\IUnit\Actions\UpdateIUnitAction;
use App\Modules\IUnit\DataTables\IUnitDataTable;
use App\Modules\IUnit\DTO\StoreIUnitDTO;
use App\Modules\IUnit\DTO\UpdateIUnitDTO;
use App\Modules\IUnit\Models\IUnit;
use App\Modules\IUnit\Requests\StoreIUnitRequest;
use App\Modules\IUnit\Requests\UpdateIUnitRequest;
use App\Http\Controllers\Controller;
use App\Helpers\Helper;
use App\Modules\IUnit\ViewModels\IUnitIndexVM;
use App\Modules\IUnit\ViewModels\IUnitShowVM;
use Illuminate\Http\Request;

class IUnitDashboardController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $data = IUnitIndexVM::toArray();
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
        $response = IUnitDataTable::toJson($request);
        return Helper::response($response);
    }

    public function searchSelectOptions()
    {
        $list = IUnit::where('key', 'like', "%" . request('q') . "%")->limit(request('limit'))->get();
        $response = Helper::createSuccessResponse(['list' => $list], '');
        return Helper::response($response);
    }

    /**
     * Display the specified resource.
     *
     * @param IUnit $IUnit
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(IUnit $IUnit)
    {
        //
        $data = IUnitShowVM::toArray($IUnit);
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreIUnitRequest $storeIUnitRequest)
    {
        $IUnitDTO = StoreIUnitDTO::fromRequest($storeIUnitRequest);
        $response = StoreIUnitAction::execute($IUnitDTO);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateIUnitRequest $updateIUnitRequest, $IUnit)
    {
        $IUnit = IUnit::find($IUnit);
        $IUnitDTO = UpdateIUnitDTO::fromRequest($updateIUnitRequest, $IUnit);
        $response = UpdateIUnitAction::execute($IUnit, $IUnitDTO);
        return Helper::response($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param IUnit $IUnit
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($IUnit)
    {
        //
        $IUnit = IUnit::find($IUnit);
        $response = DeleteIUnitAction::execute($IUnit);
        return Helper::response($response);
    }
}
