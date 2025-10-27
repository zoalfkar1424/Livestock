<?php

namespace App\Modules\Childbirth\Models;

use App\Modules\Fertilization\Models\Fertilization;
use App\Modules\IChildbirth\Models\IChildbirth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Childbirth extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = 'lms_Childbirth';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        "Animal",
        "Fertilization",
        "IChildbirth",
        "ChildbirthDate",
        "SeasonNum",
        "TwinsNum",
        "Notes",
        "EntryPoint",
        "CreateUser",
        "UpdateUser",
        "SupposedChildbirthDate",
        "ChildbirthEmployee",

    ];

    public function childbirth_type()
    {
        return $this->belongsTo(IChildbirth::class, 'IChildbirth', 'Id');
    }

    public function fertilization()
    {
        return $this->belongsTo(Fertilization::class, 'Fertilization', 'Id');
    }
}
