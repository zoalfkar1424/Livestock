<?php

namespace App\Modules\Childbirth_Newborn\Controllers;

use App\Modules\Childbirth_Newborn\Actions\DeleteChildbirth_NewbornAction;
use App\Modules\Childbirth_Newborn\Actions\StoreChildbirth_NewbornAction;
use App\Modules\Childbirth_Newborn\Actions\UpdateChildbirth_NewbornAction;
use App\Modules\Childbirth_Newborn\DataTables\Childbirth_NewbornDataTable;
use App\Modules\Childbirth_Newborn\DTO\StoreChildbirth_NewbornDTO;
use App\Modules\Childbirth_Newborn\DTO\UpdateChildbirth_NewbornDTO;
use App\Modules\Childbirth_Newborn\Models\Childbirth_Newborn;
use App\Modules\Childbirth_Newborn\Requests\StoreChildbirth_NewbornRequest;
use App\Modules\Childbirth_Newborn\Requests\UpdateChildbirth_NewbornRequest;
use App\Http\Controllers\Controller;
use App\Helpers\Helper;
use App\Modules\Childbirth_Newborn\ViewModels\Childbirth_NewbornIndexVM;
use App\Modules\Childbirth_Newborn\ViewModels\Childbirth_NewbornShowVM;
use Illuminate\Http\Request;

class Childbirth_NewbornDashboardController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $data = Childbirth_NewbornIndexVM::toArray();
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
        $response = Childbirth_NewbornDataTable::toJson($request);
        return Helper::response($response);
    }

    public function searchSelectOptions()
    {
        $list = Childbirth_Newborn::where('key', 'like', "%" . request('q') . "%")->limit(request('limit'))->get();
        $response = Helper::createSuccessResponse(['list' => $list], '');
        return Helper::response($response);
    }

    /**
     * Display the specified resource.
     *
     * @param Childbirth_Newborn $Childbirth_Newborn
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Childbirth_Newborn $Childbirth_Newborn)
    {
        //
        $data = Childbirth_NewbornShowVM::toArray($Childbirth_Newborn);
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreChildbirth_NewbornRequest $storeChildbirth_NewbornRequest)
    {
        $Childbirth_NewbornDTO = StoreChildbirth_NewbornDTO::fromRequest($storeChildbirth_NewbornRequest);
        $response = StoreChildbirth_NewbornAction::execute($Childbirth_NewbornDTO);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateChildbirth_NewbornRequest $updateChildbirth_NewbornRequest, $Childbirth_Newborn)
    {
        $Childbirth_Newborn = Childbirth_Newborn::find($Childbirth_Newborn);
        $Childbirth_NewbornDTO = UpdateChildbirth_NewbornDTO::fromRequest($updateChildbirth_NewbornRequest, $Childbirth_Newborn);
        $response = UpdateChildbirth_NewbornAction::execute($Childbirth_Newborn, $Childbirth_NewbornDTO);
        return Helper::response($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Childbirth_Newborn $Childbirth_Newborn
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($Childbirth_Newborn)
    {
        //
        $Childbirth_Newborn = Childbirth_Newborn::find($Childbirth_Newborn);
        $response = DeleteChildbirth_NewbornAction::execute($Childbirth_Newborn);
        return Helper::response($response);
    }
}
