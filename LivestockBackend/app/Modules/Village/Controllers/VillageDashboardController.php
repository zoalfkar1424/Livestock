<?php

namespace App\Modules\Village\Controllers;

use App\Modules\Village\Actions\DeleteVillageAction;
use App\Modules\Village\Actions\StoreVillageAction;
use App\Modules\Village\Actions\UpdateVillageAction;
use App\Modules\Village\DataTables\VillageDataTable;
use App\Modules\Village\DTO\StoreVillageDTO;
use App\Modules\Village\DTO\UpdateVillageDTO;
use App\Modules\Village\Models\Village;
use App\Modules\Village\Requests\StoreVillageRequest;
use App\Modules\Village\Requests\UpdateVillageRequest;
use App\Http\Controllers\Controller;
use App\Helpers\Helper;
use App\Modules\Village\ViewModels\VillageIndexVM;
use App\Modules\Village\ViewModels\VillageShowVM;
use Illuminate\Http\Request;

class VillageDashboardController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $data = VillageIndexVM::toArray();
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
        $response = VillageDataTable::toJson($request);
        return Helper::response($response);
    }

    public function searchSelectOptions()
    {
        $list = Village::where('key', 'like', "%" . request('q') . "%")->limit(request('limit'))->get();
        $response = Helper::createSuccessResponse(['list' => $list], '');
        return Helper::response($response);
    }

    /**
     * Display the specified resource.
     *
     * @param Village $Village
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Village $Village)
    {
        //
        $data = VillageShowVM::toArray($Village);
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreVillageRequest $storeVillageRequest)
    {
        $VillageDTO = StoreVillageDTO::fromRequest($storeVillageRequest);
        $response = StoreVillageAction::execute($VillageDTO);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateVillageRequest $updateVillageRequest, $Village)
    {
        $Village = Village::find($Village);
        $VillageDTO = UpdateVillageDTO::fromRequest($updateVillageRequest, $Village);
        $response = UpdateVillageAction::execute($Village, $VillageDTO);
        return Helper::response($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Village $Village
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($Village)
    {
        //
        $Village = Village::find($Village);
        $response = DeleteVillageAction::execute($Village);
        return Helper::response($response);
    }
}
