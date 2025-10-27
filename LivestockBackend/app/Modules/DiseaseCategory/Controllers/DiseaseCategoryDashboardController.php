<?php

namespace App\Modules\DiseaseCategory\Controllers;

use App\Modules\DiseaseCategory\Actions\DeleteDiseaseCategoryAction;
use App\Modules\DiseaseCategory\Actions\StoreDiseaseCategoryAction;
use App\Modules\DiseaseCategory\Actions\UpdateDiseaseCategoryAction;
use App\Modules\DiseaseCategory\DataTables\DiseaseCategoryDataTable;
use App\Modules\DiseaseCategory\DTO\StoreDiseaseCategoryDTO;
use App\Modules\DiseaseCategory\DTO\UpdateDiseaseCategoryDTO;
use App\Modules\DiseaseCategory\Models\DiseaseCategory;
use App\Modules\DiseaseCategory\Requests\StoreDiseaseCategoryRequest;
use App\Modules\DiseaseCategory\Requests\UpdateDiseaseCategoryRequest;
use App\Http\Controllers\Controller;
use App\Helpers\Helper;
use App\Modules\DiseaseCategory\ViewModels\DiseaseCategoryIndexVM;
use App\Modules\DiseaseCategory\ViewModels\DiseaseCategoryShowVM;
use Illuminate\Http\Request;

class DiseaseCategoryDashboardController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $data = DiseaseCategoryIndexVM::toArray();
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
        $response = DiseaseCategoryDataTable::toJson($request);
        return Helper::response($response);
    }

    public function searchSelectOptions()
    {
        $list = DiseaseCategory::where('key', 'like', "%" . request('q') . "%")->limit(request('limit'))->get();
        $response = Helper::createSuccessResponse(['list' => $list], '');
        return Helper::response($response);
    }

    /**
     * Display the specified resource.
     *
     * @param DiseaseCategory $DiseaseCategory
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(DiseaseCategory $DiseaseCategory)
    {
        //
        $data = DiseaseCategoryShowVM::toArray($DiseaseCategory);
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreDiseaseCategoryRequest $storeDiseaseCategoryRequest)
    {
        $DiseaseCategoryDTO = StoreDiseaseCategoryDTO::fromRequest($storeDiseaseCategoryRequest);
        $response = StoreDiseaseCategoryAction::execute($DiseaseCategoryDTO);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateDiseaseCategoryRequest $updateDiseaseCategoryRequest, $DiseaseCategory)
    {
        $DiseaseCategory = DiseaseCategory::find($DiseaseCategory);
        $DiseaseCategoryDTO = UpdateDiseaseCategoryDTO::fromRequest($updateDiseaseCategoryRequest, $DiseaseCategory);
        $response = UpdateDiseaseCategoryAction::execute($DiseaseCategory, $DiseaseCategoryDTO);
        return Helper::response($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DiseaseCategory $DiseaseCategory
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($DiseaseCategory)
    {
        //
        $DiseaseCategory = DiseaseCategory::find($DiseaseCategory);
        $response = DeleteDiseaseCategoryAction::execute($DiseaseCategory);
        return Helper::response($response);
    }
}
