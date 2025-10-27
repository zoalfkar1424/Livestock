<?php


namespace App\Modules\Movement\Actions;

use App\Helpers\Helper;
use App\Modules\Movement\DTO\StoreMovementDTO;
use App\Modules\Movement\DTO\UpdateMovementDTO;
use App\Modules\Movement\Models\Movement;
use Illuminate\Support\Facades\Auth;

class UpdateMovementAction
{
    public static function execute(Movement $Movement, UpdateMovementDTO $updateMovementDTO)
    {
        $Movement->update($updateMovementDTO->toArray());
        return Helper::createSuccessResponse(['Movement' => $Movement], 'Updated Successfully');
    }

}
