<?php

namespace App\Modules\IMovement\Controllers;

use App\Modules\IMovement\Actions\DeleteIMovementAction;
use App\Modules\IMovement\Actions\StoreIMovementAction;
use App\Modules\IMovement\Actions\UpdateIMovementAction;
use App\Modules\IMovement\DTO\StoreIMovementDTO;
use App\Modules\IMovement\DTO\UpdateIMovementDTO;
use App\Modules\IMovement\Models\IMovement;
use App\Modules\IMovement\Requests\StoreIMovementRequest;
use App\Modules\IMovement\Requests\UpdateIMovementRequest;
use App\Modules\IMovement\ViewModels\IMovementIndexVM;
use App\Http\Controllers\Controller;
use App\Helpers\Helper;
use App\Modules\IMovement\ViewModels\IMovementShowVM;


class IMovementController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $data = IMovementIndexVM::toArray();
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreIMovementRequest $storeIMovementRequest)
    {
        $IMovementDTO = StoreIMovementDTO::fromRequest($storeIMovementRequest);
        $response = StoreIMovementAction::execute($IMovementDTO);
        return Helper::response($response);
    }

    /**
     * Display the specified resource.
     *
     * @param IMovement $IMovement
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($IMovement)
    {
        //
        $IMovement = IMovement::find($IMovement);
        $data = IMovementShowVM::toArray($IMovement);
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateIMovementRequest $updateIMovementRequest
     * @param IMovement $IMovement
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateIMovementRequest $updateIMovementRequest, $IMovement)
    {
        //
        $IMovement = IMovement::find($IMovement);
        $IMovementDTO = UpdateIMovementDTO::fromRequest($updateIMovementRequest, $IMovement);
        $response = UpdateIMovementAction::execute($IMovement, $IMovementDTO);
        return Helper::response($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param IMovement $IMovement
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($IMovement)
    {
        //
        $IMovement = IMovement::find($IMovement);
        $response = DeleteIMovementAction::execute($IMovement);
        return Helper::response($response);
    }
}
