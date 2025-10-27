<?php

namespace App\Modules\AnimalLocation\Controllers;

use App\Modules\AnimalLocation\Actions\DeleteAnimalLocationAction;
use App\Modules\AnimalLocation\Actions\StoreAnimalLocationAction;
use App\Modules\AnimalLocation\Actions\UpdateAnimalLocationAction;
use App\Modules\AnimalLocation\DataTables\AnimalLocationDataTable;
use App\Modules\AnimalLocation\DTO\StoreAnimalLocationDTO;
use App\Modules\AnimalLocation\DTO\UpdateAnimalLocationDTO;
use App\Modules\AnimalLocation\Models\AnimalLocation;
use App\Modules\AnimalLocation\Requests\StoreAnimalLocationRequest;
use App\Modules\AnimalLocation\Requests\UpdateAnimalLocationRequest;
use App\Http\Controllers\Controller;
use App\Helpers\Helper;
use App\Modules\AnimalLocation\ViewModels\AnimalLocationIndexVM;
use App\Modules\AnimalLocation\ViewModels\AnimalLocationShowVM;
use Illuminate\Http\Request;

class AnimalLocationDashboardController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $data = AnimalLocationIndexVM::toArray();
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
        $response = AnimalLocationDataTable::toJson($request);
        return Helper::response($response);
    }

    public function searchSelectOptions()
    {
        $list = AnimalLocation::where('key', 'like', "%" . request('q') . "%")->limit(request('limit'))->get();
        $response = Helper::createSuccessResponse(['list' => $list], '');
        return Helper::response($response);
    }

    /**
     * Display the specified resource.
     *
     * @param AnimalLocation $AnimalLocation
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(AnimalLocation $AnimalLocation)
    {
        //
        $data = AnimalLocationShowVM::toArray($AnimalLocation);
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreAnimalLocationRequest $storeAnimalLocationRequest)
    {
        $AnimalLocationDTO = StoreAnimalLocationDTO::fromRequest($storeAnimalLocationRequest);
        $response = StoreAnimalLocationAction::execute($AnimalLocationDTO);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateAnimalLocationRequest $updateAnimalLocationRequest, $AnimalLocation)
    {
        $AnimalLocation = AnimalLocation::find($AnimalLocation);
        $AnimalLocationDTO = UpdateAnimalLocationDTO::fromRequest($updateAnimalLocationRequest, $AnimalLocation);
        $response = UpdateAnimalLocationAction::execute($AnimalLocation, $AnimalLocationDTO);
        return Helper::response($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param AnimalLocation $AnimalLocation
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($AnimalLocation)
    {
        //
        $AnimalLocation = AnimalLocation::find($AnimalLocation);
        $response = DeleteAnimalLocationAction::execute($AnimalLocation);
        return Helper::response($response);
    }
}
