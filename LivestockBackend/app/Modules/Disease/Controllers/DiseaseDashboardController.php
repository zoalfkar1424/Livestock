<?php

namespace App\Modules\Disease\Controllers;

use App\Modules\Disease\Actions\DeleteDiseaseAction;
use App\Modules\Disease\Actions\StoreDiseaseAction;
use App\Modules\Disease\Actions\UpdateDiseaseAction;
use App\Modules\Disease\DataTables\DiseaseDataTable;
use App\Modules\Disease\DTO\StoreDiseaseDTO;
use App\Modules\Disease\DTO\UpdateDiseaseDTO;
use App\Modules\Disease\Models\Disease;
use App\Modules\Disease\Requests\StoreDiseaseRequest;
use App\Modules\Disease\Requests\UpdateDiseaseRequest;
use App\Http\Controllers\Controller;
use App\Helpers\Helper;
use App\Modules\Disease\ViewModels\DiseaseIndexVM;
use App\Modules\Disease\ViewModels\DiseaseShowVM;
use Illuminate\Http\Request;

class DiseaseDashboardController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $data = DiseaseIndexVM::toArray();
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
        $response = DiseaseDataTable::toJson($request);
        return Helper::response($response);
    }

    public function searchSelectOptions()
    {
        $list = Disease::where('key', 'like', "%" . request('q') . "%")->limit(request('limit'))->get();
        $response = Helper::createSuccessResponse(['list' => $list], '');
        return Helper::response($response);
    }

    /**
     * Display the specified resource.
     *
     * @param Disease $Disease
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Disease $Disease)
    {
        //
        $data = DiseaseShowVM::toArray($Disease);
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreDiseaseRequest $storeDiseaseRequest)
    {
        $DiseaseDTO = StoreDiseaseDTO::fromRequest($storeDiseaseRequest);
        $response = StoreDiseaseAction::execute($DiseaseDTO);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateDiseaseRequest $updateDiseaseRequest, $Disease)
    {
        $Disease = Disease::find($Disease);
        $DiseaseDTO = UpdateDiseaseDTO::fromRequest($updateDiseaseRequest, $Disease);
        $response = UpdateDiseaseAction::execute($Disease, $DiseaseDTO);
        return Helper::response($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Disease $Disease
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($Disease)
    {
        //
        $Disease = Disease::find($Disease);
        $response = DeleteDiseaseAction::execute($Disease);
        return Helper::response($response);
    }
}
