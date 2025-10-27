<?php

namespace App\Modules\Fertilization\Controllers;

use App\Modules\Fertilization\Actions\DeleteFertilizationAction;
use App\Modules\Fertilization\Actions\StoreFertilizationAction;
use App\Modules\Fertilization\Actions\UpdateFertilizationAction;
use App\Modules\Fertilization\DataTables\FertilizationDataTable;
use App\Modules\Fertilization\DTO\StoreFertilizationDTO;
use App\Modules\Fertilization\DTO\UpdateFertilizationDTO;
use App\Modules\Fertilization\Models\Fertilization;
use App\Modules\Fertilization\Requests\StoreFertilizationRequest;
use App\Modules\Fertilization\Requests\UpdateFertilizationRequest;
use App\Http\Controllers\Controller;
use App\Helpers\Helper;
use App\Modules\Fertilization\ViewModels\FertilizationIndexVM;
use App\Modules\Fertilization\ViewModels\FertilizationShowVM;
use Illuminate\Http\Request;

class FertilizationDashboardController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $data = FertilizationIndexVM::toArray();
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
        $response = FertilizationDataTable::toJson($request);
        return Helper::response($response);
    }

    public function searchSelectOptions()
    {
        $list = Fertilization::where('key', 'like', "%" . request('q') . "%")->limit(request('limit'))->get();
        $response = Helper::createSuccessResponse(['list' => $list], '');
        return Helper::response($response);
    }

    /**
     * Display the specified resource.
     *
     * @param Fertilization $Fertilization
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Fertilization $Fertilization)
    {
        //
        $data = FertilizationShowVM::toArray($Fertilization);
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreFertilizationRequest $storeFertilizationRequest)
    {
        $FertilizationDTO = StoreFertilizationDTO::fromRequest($storeFertilizationRequest);
        $response = StoreFertilizationAction::execute($FertilizationDTO);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateFertilizationRequest $updateFertilizationRequest, $Fertilization)
    {
        $Fertilization = Fertilization::find($Fertilization);
        $FertilizationDTO = UpdateFertilizationDTO::fromRequest($updateFertilizationRequest, $Fertilization);
        $response = UpdateFertilizationAction::execute($Fertilization, $FertilizationDTO);
        return Helper::response($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Fertilization $Fertilization
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($Fertilization)
    {
        //
        $Fertilization = Fertilization::find($Fertilization);
        $response = DeleteFertilizationAction::execute($Fertilization);
        return Helper::response($response);
    }
}
