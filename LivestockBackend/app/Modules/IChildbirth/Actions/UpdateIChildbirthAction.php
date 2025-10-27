<?php


namespace App\Modules\IChildbirth\Actions;

use App\Helpers\Helper;
use App\Modules\IChildbirth\DTO\StoreIChildbirthDTO;
use App\Modules\IChildbirth\DTO\UpdateIChildbirthDTO;
use App\Modules\IChildbirth\Models\IChildbirth;
use Illuminate\Support\Facades\Auth;

class UpdateIChildbirthAction
{
    public static function execute(IChildbirth $IChildbirth, UpdateIChildbirthDTO $updateIChildbirthDTO)
    {
        $IChildbirth->update($updateIChildbirthDTO->toArray());
        return Helper::createSuccessResponse(['IChildbirth' => $IChildbirth], 'Updated Successfully');
    }

}
