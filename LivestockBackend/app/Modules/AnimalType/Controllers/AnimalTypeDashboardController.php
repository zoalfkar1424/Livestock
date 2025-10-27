<?php

namespace App\Modules\AnimalType\Controllers;

use App\Modules\AnimalType\Actions\DeleteAnimalTypeAction;
use App\Modules\AnimalType\Actions\StoreAnimalTypeAction;
use App\Modules\AnimalType\Actions\UpdateAnimalTypeAction;
use App\Modules\AnimalType\DataTables\AnimalTypeDataTable;
use App\Modules\AnimalType\DTO\StoreAnimalTypeDTO;
use App\Modules\AnimalType\DTO\UpdateAnimalTypeDTO;
use App\Modules\AnimalType\Models\AnimalType;
use App\Modules\AnimalType\Requests\StoreAnimalTypeRequest;
use App\Modules\AnimalType\Requests\UpdateAnimalTypeRequest;
use App\Http\Controllers\Controller;
use App\Helpers\Helper;
use App\Modules\AnimalType\ViewModels\AnimalTypeIndexVM;
use App\Modules\AnimalType\ViewModels\AnimalTypeShowVM;
use Illuminate\Http\Request;

class AnimalTypeDashboardController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $data = AnimalTypeIndexVM::toArray();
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
        $response = AnimalTypeDataTable::toJson($request);
        return Helper::response($response);
    }

    public function searchSelectOptions()
    {
        $list = AnimalType::where('key', 'like', "%" . request('q') . "%")->limit(request('limit'))->get();
        $response = Helper::createSuccessResponse(['list' => $list], '');
        return Helper::response($response);
    }

    /**
     * Display the specified resource.
     *
     * @param AnimalType $AnimalType
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(AnimalType $AnimalType)
    {
        //
        $data = AnimalTypeShowVM::toArray($AnimalType);
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreAnimalTypeRequest $storeAnimalTypeRequest)
    {
        $AnimalTypeDTO = StoreAnimalTypeDTO::fromRequest($storeAnimalTypeRequest);
        $response = StoreAnimalTypeAction::execute($AnimalTypeDTO);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateAnimalTypeRequest $updateAnimalTypeRequest, $AnimalType)
    {
        $AnimalType = AnimalType::find($AnimalType);
        $AnimalTypeDTO = UpdateAnimalTypeDTO::fromRequest($updateAnimalTypeRequest, $AnimalType);
        $response = UpdateAnimalTypeAction::execute($AnimalType, $AnimalTypeDTO);
        return Helper::response($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param AnimalType $AnimalType
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($AnimalType)
    {
        //
        $AnimalType = AnimalType::find($AnimalType);
        $response = DeleteAnimalTypeAction::execute($AnimalType);
        return Helper::response($response);
    }
}
