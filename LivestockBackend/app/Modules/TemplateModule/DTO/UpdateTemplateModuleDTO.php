<?php


namespace App\Modules\TemplateModule\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class UpdateTemplateModuleDTO extends DataTransferObject
{

    public $key;

    public static function fromRequest($request, $TemplateModule)
    {
        return new self([
            'key' => isset($request['key'])
        ]);
    }
}
