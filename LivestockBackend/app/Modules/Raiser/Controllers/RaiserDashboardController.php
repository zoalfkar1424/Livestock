<?php

namespace App\Modules\Raiser\Controllers;

use App\Modules\Raiser\Actions\DeleteRaiserAction;
use App\Modules\Raiser\Actions\StoreRaiserAction;
use App\Modules\Raiser\Actions\UpdateRaiserAction;
use App\Modules\Raiser\DataTables\RaiserDataTable;
use App\Modules\Raiser\DTO\StoreRaiserDTO;
use App\Modules\Raiser\DTO\UpdateRaiserDTO;
use App\Modules\Raiser\Models\Raiser;
use App\Modules\Raiser\Requests\StoreRaiserRequest;
use App\Modules\Raiser\Requests\UpdateRaiserRequest;
use App\Http\Controllers\Controller;
use App\Helpers\Helper;
use App\Modules\Raiser\ViewModels\RaiserIndexVM;
use App\Modules\Raiser\ViewModels\RaiserShowVM;
use Illuminate\Http\Request;

class RaiserDashboardController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $data = RaiserIndexVM::toArray();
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
        $response = RaiserDataTable::toJson($request);
        return Helper::response($response);
    }

    public function searchSelectOptions()
    {
        $list = Raiser::where('key', 'like', "%" . request('q') . "%")->limit(request('limit'))->get();
        $response = Helper::createSuccessResponse(['list' => $list], '');
        return Helper::response($response);
    }

    /**
     * Display the specified resource.
     *
     * @param Raiser $Raiser
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Raiser $Raiser)
    {
        //
        $data = RaiserShowVM::toArray($Raiser);
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreRaiserRequest $storeRaiserRequest)
    {
        $RaiserDTO = StoreRaiserDTO::fromRequest($storeRaiserRequest);
        $response = StoreRaiserAction::execute($RaiserDTO);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateRaiserRequest $updateRaiserRequest, $Raiser)
    {
        $Raiser = Raiser::find($Raiser);
        $RaiserDTO = UpdateRaiserDTO::fromRequest($updateRaiserRequest, $Raiser);
        $response = UpdateRaiserAction::execute($Raiser, $RaiserDTO);
        return Helper::response($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Raiser $Raiser
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($Raiser)
    {
        //
        $Raiser = Raiser::find($Raiser);
        $response = DeleteRaiserAction::execute($Raiser);
        return Helper::response($response);
    }
}
