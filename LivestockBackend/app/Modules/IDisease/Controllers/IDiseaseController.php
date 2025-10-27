<?php

namespace App\Modules\IDisease\Controllers;

use App\Modules\IDisease\Actions\DeleteIDiseaseAction;
use App\Modules\IDisease\Actions\StoreIDiseaseAction;
use App\Modules\IDisease\Actions\UpdateIDiseaseAction;
use App\Modules\IDisease\DTO\StoreIDiseaseDTO;
use App\Modules\IDisease\DTO\UpdateIDiseaseDTO;
use App\Modules\IDisease\Models\IDisease;
use App\Modules\IDisease\Requests\StoreIDiseaseRequest;
use App\Modules\IDisease\Requests\UpdateIDiseaseRequest;
use App\Modules\IDisease\ViewModels\IDiseaseIndexVM;
use App\Http\Controllers\Controller;
use App\Helpers\Helper;
use App\Modules\IDisease\ViewModels\IDiseaseShowVM;


class IDiseaseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $data = IDiseaseIndexVM::toArray();
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreIDiseaseRequest $storeIDiseaseRequest)
    {
        $IDiseaseDTO = StoreIDiseaseDTO::fromRequest($storeIDiseaseRequest);
        $response = StoreIDiseaseAction::execute($IDiseaseDTO);
        return Helper::response($response);
    }

    /**
     * Display the specified resource.
     *
     * @param IDisease $IDisease
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($IDisease)
    {
        //
        $IDisease = IDisease::find($IDisease);
        $data = IDiseaseShowVM::toArray($IDisease);
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateIDiseaseRequest $updateIDiseaseRequest
     * @param IDisease $IDisease
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateIDiseaseRequest $updateIDiseaseRequest, $IDisease)
    {
        //
        $IDisease = IDisease::find($IDisease);
        $IDiseaseDTO = UpdateIDiseaseDTO::fromRequest($updateIDiseaseRequest, $IDisease);
        $response = UpdateIDiseaseAction::execute($IDisease, $IDiseaseDTO);
        return Helper::response($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param IDisease $IDisease
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($IDisease)
    {
        //
        $IDisease = IDisease::find($IDisease);
        $response = DeleteIDiseaseAction::execute($IDisease);
        return Helper::response($response);
    }
}
