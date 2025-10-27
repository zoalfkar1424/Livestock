<?php


namespace App\Modules\IMovement\Actions;

use App\Helpers\Helper;
use App\Modules\IMovement\DTO\StoreIMovementDTO;
use App\Modules\IMovement\DTO\UpdateIMovementDTO;
use App\Modules\IMovement\Models\IMovement;
use Illuminate\Support\Facades\Auth;

class UpdateIMovementAction
{
    public static function execute(IMovement $IMovement, UpdateIMovementDTO $updateIMovementDTO)
    {
        $IMovement->update($updateIMovementDTO->toArray());
        return Helper::createSuccessResponse(['IMovement' => $IMovement], 'Updated Successfully');
    }

}
