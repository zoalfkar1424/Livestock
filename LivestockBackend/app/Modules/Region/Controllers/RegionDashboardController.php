<?php

namespace App\Modules\Region\Controllers;

use App\Modules\Region\Actions\DeleteRegionAction;
use App\Modules\Region\Actions\StoreRegionAction;
use App\Modules\Region\Actions\UpdateRegionAction;
use App\Modules\Region\DataTables\RegionDataTable;
use App\Modules\Region\DTO\StoreRegionDTO;
use App\Modules\Region\DTO\UpdateRegionDTO;
use App\Modules\Region\Models\Region;
use App\Modules\Region\Requests\StoreRegionRequest;
use App\Modules\Region\Requests\UpdateRegionRequest;
use App\Http\Controllers\Controller;
use App\Helpers\Helper;
use App\Modules\Region\ViewModels\RegionIndexVM;
use App\Modules\Region\ViewModels\RegionShowVM;
use Illuminate\Http\Request;

class RegionDashboardController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $data = RegionIndexVM::toArray();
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
        $response = RegionDataTable::toJson($request);
        return Helper::response($response);
    }

    public function searchSelectOptions()
    {
        $list = Region::where('key', 'like', "%" . request('q') . "%")->limit(request('limit'))->get();
        $response = Helper::createSuccessResponse(['list' => $list], '');
        return Helper::response($response);
    }

    /**
     * Display the specified resource.
     *
     * @param Region $Region
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Region $Region)
    {
        //
        $data = RegionShowVM::toArray($Region);
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreRegionRequest $storeRegionRequest)
    {
        $RegionDTO = StoreRegionDTO::fromRequest($storeRegionRequest);
        $response = StoreRegionAction::execute($RegionDTO);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateRegionRequest $updateRegionRequest, $Region)
    {
        $Region = Region::find($Region);
        $RegionDTO = UpdateRegionDTO::fromRequest($updateRegionRequest, $Region);
        $response = UpdateRegionAction::execute($Region, $RegionDTO);
        return Helper::response($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Region $Region
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($Region)
    {
        //
        $Region = Region::find($Region);
        $response = DeleteRegionAction::execute($Region);
        return Helper::response($response);
    }
}
