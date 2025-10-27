<?php


namespace App\Modules\TemplateModule\Actions;

use App\Helpers\Helper;
use App\Modules\TemplateModule\DTO\StoreTemplateModuleDTO;
use App\Modules\TemplateModule\DTO\UpdateTemplateModuleDTO;
use App\Modules\TemplateModule\Models\TemplateModule;
use Illuminate\Support\Facades\Auth;

class UpdateTemplateModuleAction
{
    public static function execute(TemplateModule $TemplateModule, UpdateTemplateModuleDTO $updateTemplateModuleDTO)
    {
        $TemplateModule->update($updateTemplateModuleDTO->toArray());
        return Helper::createSuccessResponse(['TemplateModule' => $TemplateModule], 'Updated Successfully');
    }

}
