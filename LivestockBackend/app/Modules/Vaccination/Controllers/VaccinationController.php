<?php

namespace App\Modules\Vaccination\Controllers;

use App\Modules\Vaccination\Actions\DeleteVaccinationAction;
use App\Modules\Vaccination\Actions\StoreVaccinationAction;
use App\Modules\Vaccination\Actions\UpdateVaccinationAction;
use App\Modules\Vaccination\DTO\StoreVaccinationDTO;
use App\Modules\Vaccination\DTO\UpdateVaccinationDTO;
use App\Modules\Vaccination\Models\Vaccination;
use App\Modules\Vaccination\Requests\StoreVaccinationRequest;
use App\Modules\Vaccination\Requests\UpdateVaccinationRequest;
use App\Modules\Vaccination\ViewModels\VaccinationIndexVM;
use App\Http\Controllers\Controller;
use App\Helpers\Helper;
use App\Modules\Vaccination\ViewModels\VaccinationShowVM;


class VaccinationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $data = VaccinationIndexVM::toArray();
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreVaccinationRequest $storeVaccinationRequest)
    {
        $VaccinationDTO = StoreVaccinationDTO::fromRequest($storeVaccinationRequest);
        $response = StoreVaccinationAction::execute($VaccinationDTO);
        return Helper::response($response);
    }

    /**
     * Display the specified resource.
     *
     * @param Vaccination $Vaccination
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($Vaccination)
    {
        //
        $Vaccination = Vaccination::find($Vaccination);
        $data = VaccinationShowVM::toArray($Vaccination);
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateVaccinationRequest $updateVaccinationRequest
     * @param Vaccination $Vaccination
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateVaccinationRequest $updateVaccinationRequest, $Vaccination)
    {
        //
        $Vaccination = Vaccination::find($Vaccination);
        $VaccinationDTO = UpdateVaccinationDTO::fromRequest($updateVaccinationRequest, $Vaccination);
        $response = UpdateVaccinationAction::execute($Vaccination, $VaccinationDTO);
        return Helper::response($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Vaccination $Vaccination
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($Vaccination)
    {
        //
        $Vaccination = Vaccination::find($Vaccination);
        $response = DeleteVaccinationAction::execute($Vaccination);
        return Helper::response($response);
    }
}
