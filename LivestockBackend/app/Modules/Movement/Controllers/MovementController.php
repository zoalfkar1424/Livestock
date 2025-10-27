<?php

namespace App\Modules\Movement\Controllers;

use App\Modules\Movement\Actions\DeleteMovementAction;
use App\Modules\Movement\Actions\StoreMovementAction;
use App\Modules\Movement\Actions\UpdateMovementAction;
use App\Modules\Movement\DTO\StoreMovementDTO;
use App\Modules\Movement\DTO\UpdateMovementDTO;
use App\Modules\Movement\Models\Movement;
use App\Modules\Movement\Requests\StoreMovementRequest;
use App\Modules\Movement\Requests\UpdateMovementRequest;
use App\Modules\Movement\ViewModels\MovementIndexVM;
use App\Http\Controllers\Controller;
use App\Helpers\Helper;
use App\Modules\Movement\ViewModels\MovementShowVM;


class MovementController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $data = MovementIndexVM::toArray();
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreMovementRequest $storeMovementRequest)
    {
        $MovementDTO = StoreMovementDTO::fromRequest($storeMovementRequest);
        $response = StoreMovementAction::execute($MovementDTO);
        return Helper::response($response);
    }

    /**
     * Display the specified resource.
     *
     * @param Movement $Movement
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($Movement)
    {
        //
        $Movement = Movement::find($Movement);
        $data = MovementShowVM::toArray($Movement);
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateMovementRequest $updateMovementRequest
     * @param Movement $Movement
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateMovementRequest $updateMovementRequest, $Movement)
    {
        //
        $Movement = Movement::find($Movement);
        $MovementDTO = UpdateMovementDTO::fromRequest($updateMovementRequest, $Movement);
        $response = UpdateMovementAction::execute($Movement, $MovementDTO);
        return Helper::response($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Movement $Movement
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($Movement)
    {
        //
        $Movement = Movement::find($Movement);
        $response = DeleteMovementAction::execute($Movement);
        return Helper::response($response);
    }
}
