<?php


namespace App\Modules\Raiser\Actions;

use App\Helpers\Helper;
use App\Modules\Raiser\DTO\StoreRaiserDTO;
use App\Modules\Raiser\DTO\UpdateRaiserDTO;
use App\Modules\Raiser\Models\Raiser;
use Illuminate\Support\Facades\Auth;

class UpdateRaiserAction
{
    public static function execute(Raiser $Raiser, UpdateRaiserDTO $updateRaiserDTO)
    {
        $Raiser->update($updateRaiserDTO->toArray());
        return Helper::createSuccessResponse(['Raiser' => $Raiser], 'Updated Successfully');
    }

}
