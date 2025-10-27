<?php

namespace App\Modules\Auth\User\Controllers;

use App\Modules\Auth\User\Actions\ActivateTeamMemberAction;
use App\Modules\Auth\User\Actions\DeactivateTeamMemberAction;
use App\Modules\Auth\User\Actions\DeleteUserAction;
use App\Modules\Auth\User\Actions\StoreUserAction;
use App\Modules\Auth\User\Actions\UpdateUserAction;
use App\Modules\Auth\User\DataTables\UserDataTable;
use App\Modules\Auth\User\DTO\UserDTO;
use App\Modules\Auth\User\Models\User;
use App\Modules\Auth\User\Requests\StoreUserRequest;
use App\Modules\Auth\User\Requests\UpdateUserRequest;
use App\Http\Controllers\Controller;
use App\Helpers\Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class UserDashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {

        $response = UserDataTable::toJson($request);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreUserRequest $storeUserRequest)
    {
        $UserDTO = UserDTO::fromRequest($storeUserRequest);
        $response = StoreUserAction::execute($UserDTO);
        $response = Helper::createResponse($response);
        return Helper::response($response);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateUserRequest $updateUserRequest, User $User)
    {
        $UserDTO = UserDTO::fromRequestForUpdate($updateUserRequest, $User);
        Helper::createSuccessResponse(UpdateUserAction::execute($User, $UserDTO));
        return response()->json(['message' => 'User Edited Successfully!'], 200);
    }

    public function show(User $User)
    {
        $User->projects;
        $User->tasks;
        $User->User_types;
        $response = Helper::createSuccessResponse($User);
        return response()->json($response, 200);
    }

    public function getAllUsersWithQ(Request $request)
    {
        $response = Helper::createSuccessResponse(['Users' => [
            [
                "id" => -1,
                "fname" => "No User",
                "mname" => "",
                "lname" => ""
            ],
            ...DB::table('Users')
                ->where(DB::raw("CONCAT(`fname`, ' ', `mname`, ' ', `lname`)"), 'LIKE', "%" . $request->q . "%")
                ->orWhere(DB::raw("CONCAT(`fname`, ' ', `lname`)"), 'LIKE', "%" . $request->q . "%")
                ->orWhere('email', 'like', '%' . $request->q . '%')
                ->select('Users.id', 'Users.fname', 'Users.mname', 'Users.lname')
                ->limit(request('limit'))
                ->get()
        ]], '');
        return response()->json($response, 200);
    }

    public function indexQUsersList(Request $request)
    {
        $Users = User::where(function ($q) use ($request) {
            $q->where('fname', 'like', '%' . $request->q . '%')
                ->orWhere('lname', 'like', '%' . $request->q . '%')
                ->orWhere('mname', 'like', '%' . $request->q . '%')
                ->orWhere('email', 'like', '%' . $request->q . '%');
        })->whereNotIn('id', $request->ids ?? [])
            ->paginate(10);
        return response()->json($Users);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param User $User
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(User $User)
    {
        //
        DeleteUserAction::execute($User);
        return response()->json(['O_Msg' => 'Item Deleted'], 200);
    }

    public function activateTeamMember(User $User)
    {
        //
        ActivateTeamMemberAction::execute($User);
        return response()->json(['O_Msg' => ''], 200);
    }

    public function deActivateTeamMember(User $User)
    {
        //
        DeactivateTeamMemberAction::execute($User);
        return response()->json(['O_Msg' => ''], 200);
    }

}
