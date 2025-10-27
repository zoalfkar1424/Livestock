<?php


namespace App\Modules\Auth\User\Actions;


use App\Helpers\Helper;
use App\Modules\Auth\User\Models\User;
use Illuminate\Support\Facades\Http;

class CheckSytraUserAction
{
    public static function execute(User $User)
    {
        $data = Http::withHeaders([
            'Authorization' => "Basic bVNuc1doTXlXZk9yZGVyRlRUQjpCYUFiV2FUYV9TYQ==",
        ])->post('http://syriantelecom.com.sy/APIs/numberInfo.php', [
            "number" => $User->phone
        ]);
        $userResponse = json_decode($data);
        // adrFname | adrLname | adrCity | adrStreet |
        if ($userResponse->Responce->error === 0) {
            $cond = (
                $userResponse->Responce->data->item->adrFname === $User->fname &&
                $userResponse->Responce->data->item->adrLname === $User->lname
            );

            return $cond ? Helper::createSuccessResponse() : Helper::createFailResponse([], 'الرجاء مطابقة المعلومات مع معلومات الخط');
        } else {
            return Helper::createFailResponse($userResponse, 'Error in API');
        }
    }

}
