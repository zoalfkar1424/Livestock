<?php

namespace App\Modules\Animal\Controllers;

use App\Modules\Animal\Actions\DeleteAnimalAction;
use App\Modules\Animal\Actions\StoreAnimalAction;
use App\Modules\Animal\Actions\UpdateAnimalAction;
use App\Modules\Animal\DataTables\AnimalDataTable;
use App\Modules\Animal\DTO\StoreAnimalDTO;
use App\Modules\Animal\DTO\UpdateAnimalDTO;
use App\Modules\Animal\Models\Animal;
use App\Modules\Animal\Requests\StoreAnimalRequest;
use App\Modules\Animal\Requests\UpdateAnimalRequest;
use App\Http\Controllers\Controller;
use App\Helpers\Helper;
use App\Modules\Animal\ViewModels\AnimalIndexVM;
use App\Modules\Animal\ViewModels\AnimalShowVM;
use Illuminate\Http\Request;

class AnimalDashboardController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $data = AnimalIndexVM::toArray();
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
        $response = AnimalDataTable::toJson($request);
        return Helper::response($response);
    }

    public function searchSelectOptions()
    {
        $list = Animal::where('key', 'like', "%" . request('q') . "%")->limit(request('limit'))->get();
        $response = Helper::createSuccessResponse(['list' => $list], '');
        return Helper::response($response);
    }

    /**
     * Display the specified resource.
     *
     * @param Animal $Animal
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Animal $Animal)
    {
        //
        $data = AnimalShowVM::toArray($Animal);
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreAnimalRequest $storeAnimalRequest)
    {
        $AnimalDTO = StoreAnimalDTO::fromRequest($storeAnimalRequest);
        $response = StoreAnimalAction::execute($AnimalDTO);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateAnimalRequest $updateAnimalRequest, $Animal)
    {
        $Animal = Animal::find($Animal);
        $AnimalDTO = UpdateAnimalDTO::fromRequest($updateAnimalRequest, $Animal);
        $response = UpdateAnimalAction::execute($Animal, $AnimalDTO);
        return Helper::response($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Animal $Animal
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($Animal)
    {
        //
        $Animal = Animal::find($Animal);
        $response = DeleteAnimalAction::execute($Animal);
        return Helper::response($response);
    }
}
