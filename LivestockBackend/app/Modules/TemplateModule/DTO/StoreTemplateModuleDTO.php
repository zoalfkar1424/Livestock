<?php


namespace App\Modules\TemplateModule\DTO;

use Spatie\DataTransferObject\DataTransferObject;


class StoreTemplateModuleDTO extends DataTransferObject
{
    public $key;

    public static function fromRequest($request)
    {
        return new self([
            'key' => $request['key']
        ]);
    }
}
