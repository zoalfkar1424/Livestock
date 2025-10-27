<?php

namespace App\Modules\IVaccination\Controllers;

use App\Modules\IVaccination\Actions\DeleteIVaccinationAction;
use App\Modules\IVaccination\Actions\StoreIVaccinationAction;
use App\Modules\IVaccination\Actions\UpdateIVaccinationAction;
use App\Modules\IVaccination\DataTables\IVaccinationDataTable;
use App\Modules\IVaccination\DTO\StoreIVaccinationDTO;
use App\Modules\IVaccination\DTO\UpdateIVaccinationDTO;
use App\Modules\IVaccination\Models\IVaccination;
use App\Modules\IVaccination\Requests\StoreIVaccinationRequest;
use App\Modules\IVaccination\Requests\UpdateIVaccinationRequest;
use App\Http\Controllers\Controller;
use App\Helpers\Helper;
use App\Modules\IVaccination\ViewModels\IVaccinationIndexVM;
use App\Modules\IVaccination\ViewModels\IVaccinationShowVM;
use Illuminate\Http\Request;

class IVaccinationDashboardController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $data = IVaccinationIndexVM::toArray();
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
        $response = IVaccinationDataTable::toJson($request);
        return Helper::response($response);
    }

    public function searchSelectOptions()
    {
        $list = IVaccination::where('key', 'like', "%" . request('q') . "%")->limit(request('limit'))->get();
        $response = Helper::createSuccessResponse(['list' => $list], '');
        return Helper::response($response);
    }

    /**
     * Display the specified resource.
     *
     * @param IVaccination $IVaccination
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(IVaccination $IVaccination)
    {
        //
        $data = IVaccinationShowVM::toArray($IVaccination);
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreIVaccinationRequest $storeIVaccinationRequest)
    {
        $IVaccinationDTO = StoreIVaccinationDTO::fromRequest($storeIVaccinationRequest);
        $response = StoreIVaccinationAction::execute($IVaccinationDTO);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateIVaccinationRequest $updateIVaccinationRequest, $IVaccination)
    {
        $IVaccination = IVaccination::find($IVaccination);
        $IVaccinationDTO = UpdateIVaccinationDTO::fromRequest($updateIVaccinationRequest, $IVaccination);
        $response = UpdateIVaccinationAction::execute($IVaccination, $IVaccinationDTO);
        return Helper::response($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param IVaccination $IVaccination
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($IVaccination)
    {
        //
        $IVaccination = IVaccination::find($IVaccination);
        $response = DeleteIVaccinationAction::execute($IVaccination);
        return Helper::response($response);
    }
}
