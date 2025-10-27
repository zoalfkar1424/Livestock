<?php

namespace App\Modules\IVaccinationBatch\Controllers;

use App\Modules\IVaccinationBatch\Actions\DeleteIVaccinationBatchAction;
use App\Modules\IVaccinationBatch\Actions\StoreIVaccinationBatchAction;
use App\Modules\IVaccinationBatch\Actions\UpdateIVaccinationBatchAction;
use App\Modules\IVaccinationBatch\DataTables\IVaccinationBatchDataTable;
use App\Modules\IVaccinationBatch\DTO\StoreIVaccinationBatchDTO;
use App\Modules\IVaccinationBatch\DTO\UpdateIVaccinationBatchDTO;
use App\Modules\IVaccinationBatch\Models\IVaccinationBatch;
use App\Modules\IVaccinationBatch\Requests\StoreIVaccinationBatchRequest;
use App\Modules\IVaccinationBatch\Requests\UpdateIVaccinationBatchRequest;
use App\Http\Controllers\Controller;
use App\Helpers\Helper;
use App\Modules\IVaccinationBatch\ViewModels\IVaccinationBatchIndexVM;
use App\Modules\IVaccinationBatch\ViewModels\IVaccinationBatchShowVM;
use Illuminate\Http\Request;

class IVaccinationBatchDashboardController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $data = IVaccinationBatchIndexVM::toArray();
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
        $response = IVaccinationBatchDataTable::toJson($request);
        return Helper::response($response);
    }

    public function searchSelectOptions()
    {
        $list = IVaccinationBatch::where('key', 'like', "%" . request('q') . "%")->limit(request('limit'))->get();
        $response = Helper::createSuccessResponse(['list' => $list], '');
        return Helper::response($response);
    }

    /**
     * Display the specified resource.
     *
     * @param IVaccinationBatch $IVaccinationBatch
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(IVaccinationBatch $IVaccinationBatch)
    {
        //
        $data = IVaccinationBatchShowVM::toArray($IVaccinationBatch);
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreIVaccinationBatchRequest $storeIVaccinationBatchRequest)
    {
        $IVaccinationBatchDTO = StoreIVaccinationBatchDTO::fromRequest($storeIVaccinationBatchRequest);
        $response = StoreIVaccinationBatchAction::execute($IVaccinationBatchDTO);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateIVaccinationBatchRequest $updateIVaccinationBatchRequest, $IVaccinationBatch)
    {
        $IVaccinationBatch = IVaccinationBatch::find($IVaccinationBatch);
        $IVaccinationBatchDTO = UpdateIVaccinationBatchDTO::fromRequest($updateIVaccinationBatchRequest, $IVaccinationBatch);
        $response = UpdateIVaccinationBatchAction::execute($IVaccinationBatch, $IVaccinationBatchDTO);
        return Helper::response($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param IVaccinationBatch $IVaccinationBatch
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($IVaccinationBatch)
    {
        //
        $IVaccinationBatch = IVaccinationBatch::find($IVaccinationBatch);
        $response = DeleteIVaccinationBatchAction::execute($IVaccinationBatch);
        return Helper::response($response);
    }
}
