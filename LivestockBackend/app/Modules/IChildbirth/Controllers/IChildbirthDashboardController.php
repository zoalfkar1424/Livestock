<?php

namespace App\Modules\IChildbirth\Controllers;

use App\Modules\IChildbirth\Actions\DeleteIChildbirthAction;
use App\Modules\IChildbirth\Actions\StoreIChildbirthAction;
use App\Modules\IChildbirth\Actions\UpdateIChildbirthAction;
use App\Modules\IChildbirth\DataTables\IChildbirthDataTable;
use App\Modules\IChildbirth\DTO\StoreIChildbirthDTO;
use App\Modules\IChildbirth\DTO\UpdateIChildbirthDTO;
use App\Modules\IChildbirth\Models\IChildbirth;
use App\Modules\IChildbirth\Requests\StoreIChildbirthRequest;
use App\Modules\IChildbirth\Requests\UpdateIChildbirthRequest;
use App\Http\Controllers\Controller;
use App\Helpers\Helper;
use App\Modules\IChildbirth\ViewModels\IChildbirthIndexVM;
use App\Modules\IChildbirth\ViewModels\IChildbirthShowVM;
use Illuminate\Http\Request;

class IChildbirthDashboardController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $data = IChildbirthIndexVM::toArray();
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
        $response = IChildbirthDataTable::toJson($request);
        return Helper::response($response);
    }

    public function searchSelectOptions()
    {
        $list = IChildbirth::where('key', 'like', "%" . request('q') . "%")->limit(request('limit'))->get();
        $response = Helper::createSuccessResponse(['list' => $list], '');
        return Helper::response($response);
    }

    /**
     * Display the specified resource.
     *
     * @param IChildbirth $IChildbirth
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(IChildbirth $IChildbirth)
    {
        //
        $data = IChildbirthShowVM::toArray($IChildbirth);
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreIChildbirthRequest $storeIChildbirthRequest)
    {
        $IChildbirthDTO = StoreIChildbirthDTO::fromRequest($storeIChildbirthRequest);
        $response = StoreIChildbirthAction::execute($IChildbirthDTO);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateIChildbirthRequest $updateIChildbirthRequest, $IChildbirth)
    {
        $IChildbirth = IChildbirth::find($IChildbirth);
        $IChildbirthDTO = UpdateIChildbirthDTO::fromRequest($updateIChildbirthRequest, $IChildbirth);
        $response = UpdateIChildbirthAction::execute($IChildbirth, $IChildbirthDTO);
        return Helper::response($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param IChildbirth $IChildbirth
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($IChildbirth)
    {
        //
        $IChildbirth = IChildbirth::find($IChildbirth);
        $response = DeleteIChildbirthAction::execute($IChildbirth);
        return Helper::response($response);
    }
}
