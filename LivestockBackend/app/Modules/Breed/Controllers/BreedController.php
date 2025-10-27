<?php

namespace App\Modules\Breed\Controllers;

use App\Modules\Breed\Actions\DeleteBreedAction;
use App\Modules\Breed\Actions\StoreBreedAction;
use App\Modules\Breed\Actions\UpdateBreedAction;
use App\Modules\Breed\DTO\StoreBreedDTO;
use App\Modules\Breed\DTO\UpdateBreedDTO;
use App\Modules\Breed\Models\Breed;
use App\Modules\Breed\Requests\StoreBreedRequest;
use App\Modules\Breed\Requests\UpdateBreedRequest;
use App\Modules\Breed\ViewModels\BreedIndexVM;
use App\Http\Controllers\Controller;
use App\Helpers\Helper;
use App\Modules\Breed\ViewModels\BreedShowVM;


class BreedController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $data = BreedIndexVM::toArray();
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreBreedRequest $storeBreedRequest)
    {
        $BreedDTO = StoreBreedDTO::fromRequest($storeBreedRequest);
        $response = StoreBreedAction::execute($BreedDTO);
        return Helper::response($response);
    }

    /**
     * Display the specified resource.
     *
     * @param Breed $Breed
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($Breed)
    {
        //
        $Breed = Breed::find($Breed);
        $data = BreedShowVM::toArray($Breed);
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateBreedRequest $updateBreedRequest
     * @param Breed $Breed
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateBreedRequest $updateBreedRequest, $Breed)
    {
        //
        $Breed = Breed::find($Breed);
        $BreedDTO = UpdateBreedDTO::fromRequest($updateBreedRequest, $Breed);
        $response = UpdateBreedAction::execute($Breed, $BreedDTO);
        return Helper::response($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Breed $Breed
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($Breed)
    {
        //
        $Breed = Breed::find($Breed);
        $response = DeleteBreedAction::execute($Breed);
        return Helper::response($response);
    }
}
