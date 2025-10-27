<?php

namespace App\Modules\TemplateModule\Controllers;

use App\Modules\TemplateModule\Actions\DeleteTemplateModuleAction;
use App\Modules\TemplateModule\Actions\StoreTemplateModuleAction;
use App\Modules\TemplateModule\Actions\UpdateTemplateModuleAction;
use App\Modules\TemplateModule\DataTables\TemplateModuleDataTable;
use App\Modules\TemplateModule\DTO\StoreTemplateModuleDTO;
use App\Modules\TemplateModule\DTO\UpdateTemplateModuleDTO;
use App\Modules\TemplateModule\Models\TemplateModule;
use App\Modules\TemplateModule\Requests\StoreTemplateModuleRequest;
use App\Modules\TemplateModule\Requests\UpdateTemplateModuleRequest;
use App\Http\Controllers\Controller;
use App\Helpers\Helper;
use App\Modules\TemplateModule\ViewModels\TemplateModuleIndexVM;
use App\Modules\TemplateModule\ViewModels\TemplateModuleShowVM;
use Illuminate\Http\Request;

class TemplateModuleDashboardController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $data = TemplateModuleIndexVM::toArray();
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
        $response = TemplateModuleDataTable::toJson($request);
        return Helper::response($response);
    }

    public function searchSelectOptions()
    {
        $list = TemplateModule::where('key', 'like', "%" . request('q') . "%")->limit(request('limit'))->get();
        $response = Helper::createSuccessResponse(['list' => $list], '');
        return Helper::response($response);
    }

    /**
     * Display the specified resource.
     *
     * @param TemplateModule $TemplateModule
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(TemplateModule $TemplateModule)
    {
        //
        $data = TemplateModuleShowVM::toArray($TemplateModule);
        $response = Helper::createSuccessResponse($data);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreTemplateModuleRequest $storeTemplateModuleRequest)
    {
        $TemplateModuleDTO = StoreTemplateModuleDTO::fromRequest($storeTemplateModuleRequest);
        $response = StoreTemplateModuleAction::execute($TemplateModuleDTO);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateTemplateModuleRequest $updateTemplateModuleRequest, $TemplateModule)
    {
        $TemplateModule = TemplateModule::find($TemplateModule);
        $TemplateModuleDTO = UpdateTemplateModuleDTO::fromRequest($updateTemplateModuleRequest, $TemplateModule);
        $response = UpdateTemplateModuleAction::execute($TemplateModule, $TemplateModuleDTO);
        return Helper::response($response);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param TemplateModule $TemplateModule
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($TemplateModule)
    {
        //
        $TemplateModule = TemplateModule::find($TemplateModule);
        $response = DeleteTemplateModuleAction::execute($TemplateModule);
        return Helper::response($response);
    }
}
