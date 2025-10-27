<?php

namespace App\Modules\Governorate\Controllers;

use App\Modules\Governorate\Actions\DeleteGovernorateAction;
use App\Modules\Governorate\Actions\StoreGovernorateAction;
use App\Modules\Governorate\Actions\UpdateGovernorateAction;
use App\Modules\Governorate\DataTables\GovernorateDataTable;
use App\Modules\Governorate\DTO\StoreGovernorateDTO;
use App\Modules\Governorate\DTO\UpdateGovernorateDTO;
use App\Modules\Governorate\Models\Governorate;
use App\Modules\Governorate\Requests\StoreGovernorateRequest;
use App\Modules\Governorate\Requests\UpdateGovernorateRequest;
use App\Http\Controllers\Controller;
use App\Helpers\Helper;
use App\Modules\Governorate\ViewModels\GovernorateIndexVM;
use App\Modules\Governorate\ViewModels\GovernorateShowVM;
use Illuminate\Http\Request;

class GovernorateDashboardController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $data = GovernorateIndexVM::toArray();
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
        $response = GovernorateDataTable::toJson($request);
        return Helper::response($response);
    }

    public function searchSelectOptions()
    {
        $list = Governorate::where('Name', 'like', "%" . request('q') . "%")->limit(request('limit'))->get();
        $response = Helper::createSuccessResponse(['list' => $list], '');
        return Helper::response($response);
    }

    /**
     * Display the specified resource.
     *
     * @param Governorate $Governorate
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Governorate $Governorate)
    {
        //
        $data = GovernorateShowVM::toArray($Governorate);
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreGovernorateRequest $storeGovernorateRequest)
    {
        $GovernorateDTO = StoreGovernorateDTO::fromRequest($storeGovernorateRequest);
        $response = StoreGovernorateAction::execute($GovernorateDTO);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateGovernorateRequest $updateGovernorateRequest, $Governorate)
    {
        $Governorate = Governorate::find($Governorate);
        $GovernorateDTO = UpdateGovernorateDTO::fromRequest($updateGovernorateRequest, $Governorate);
        $response = UpdateGovernorateAction::execute($Governorate, $GovernorateDTO);
        return Helper::response($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Governorate $Governorate
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($Governorate)
    {
        //
        $Governorate = Governorate::find($Governorate);
        $response = DeleteGovernorateAction::execute($Governorate);
        return Helper::response($response);
    }
}
