<?php

namespace App\Modules\Disease\ViewModels;

use App\Modules\Disease\Models\Disease;

class DiseaseShowVM
{

    public static function toArray(Disease $Disease)
    {
        return ['Disease' => self::handle($Disease)];
    }

    public static function handle($Disease)
    {
        return $Disease;
    }

    public static function toAttr(Disease $Disease)
    {
        return self::handle($Disease);
    }
}
