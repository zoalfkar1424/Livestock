<?php


namespace App\Modules\TemplateModule\Actions;

use App\Helpers\Helper;
use App\Modules\TemplateModule\DTO\StoreTemplateModuleDTO;
use App\Modules\TemplateModule\Models\TemplateModule;

class StoreTemplateModuleAction
{

    public static function execute(StoreTemplateModuleDTO $TemplateModuleDTO)
    {
        $TemplateModule = new TemplateModule($TemplateModuleDTO->toArray());
        $TemplateModule->save();
        return Helper::createSuccessResponse(['TemplateModule' => $TemplateModule], 'Added Successfully');
    }
}
