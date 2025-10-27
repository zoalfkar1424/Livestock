<?php

namespace App\Modules\Childbirth\Controllers;

use App\Modules\Childbirth\Actions\DeleteChildbirthAction;
use App\Modules\Childbirth\Actions\StoreChildbirthAction;
use App\Modules\Childbirth\Actions\UpdateChildbirthAction;
use App\Modules\Childbirth\DataTables\ChildbirthDataTable;
use App\Modules\Childbirth\DTO\StoreChildbirthDTO;
use App\Modules\Childbirth\DTO\UpdateChildbirthDTO;
use App\Modules\Childbirth\Models\Childbirth;
use App\Modules\Childbirth\Requests\StoreChildbirthRequest;
use App\Modules\Childbirth\Requests\UpdateChildbirthRequest;
use App\Http\Controllers\Controller;
use App\Helpers\Helper;
use App\Modules\Childbirth\ViewModels\ChildbirthIndexVM;
use App\Modules\Childbirth\ViewModels\ChildbirthShowVM;
use Illuminate\Http\Request;

class ChildbirthDashboardController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $data = ChildbirthIndexVM::toArray();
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
        $response = ChildbirthDataTable::toJson($request);
        return Helper::response($response);
    }

    public function searchSelectOptions()
    {
        $list = Childbirth::where('key', 'like', "%" . request('q') . "%")->limit(request('limit'))->get();
        $response = Helper::createSuccessResponse(['list' => $list], '');
        return Helper::response($response);
    }

    /**
     * Display the specified resource.
     *
     * @param Childbirth $Childbirth
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Childbirth $Childbirth)
    {
        //
        $data = ChildbirthShowVM::toArray($Childbirth);
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreChildbirthRequest $storeChildbirthRequest)
    {
        $ChildbirthDTO = StoreChildbirthDTO::fromRequest($storeChildbirthRequest);
        $response = StoreChildbirthAction::execute($ChildbirthDTO);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateChildbirthRequest $updateChildbirthRequest, $Childbirth)
    {
        $Childbirth = Childbirth::find($Childbirth);
        $ChildbirthDTO = UpdateChildbirthDTO::fromRequest($updateChildbirthRequest, $Childbirth);
        $response = UpdateChildbirthAction::execute($Childbirth, $ChildbirthDTO);
        return Helper::response($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Childbirth $Childbirth
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($Childbirth)
    {
        //
        $Childbirth = Childbirth::find($Childbirth);
        $response = DeleteChildbirthAction::execute($Childbirth);
        return Helper::response($response);
    }
}
