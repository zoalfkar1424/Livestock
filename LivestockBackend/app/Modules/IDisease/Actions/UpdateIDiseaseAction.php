<?php


namespace App\Modules\IDisease\Actions;

use App\Helpers\Helper;
use App\Modules\IDisease\DTO\StoreIDiseaseDTO;
use App\Modules\IDisease\DTO\UpdateIDiseaseDTO;
use App\Modules\IDisease\Models\IDisease;
use Illuminate\Support\Facades\Auth;

class UpdateIDiseaseAction
{
    public static function execute(IDisease $IDisease, UpdateIDiseaseDTO $updateIDiseaseDTO)
    {
        $IDisease->update($updateIDiseaseDTO->toArray());
        return Helper::createSuccessResponse(['IDisease' => $IDisease], 'Updated Successfully');
    }

}
