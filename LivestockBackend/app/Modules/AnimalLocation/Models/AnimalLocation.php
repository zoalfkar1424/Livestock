<?php

namespace App\Modules\AnimalLocation\Models;

use App\Modules\Governorate\Models\Governorate;
use App\Modules\Region\Models\Region;
use App\Modules\Village\Models\Village;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnimalLocation extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = 'lms_AnimalLocation';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        "Animal",
        "Governorate",
        "Region",
        "Village",
        "Raiser",
        "IncomingDate",
        "OutgoingDate",
        "EntryPoint",
        "CreateUser",
        "UpdateUser",
    ];

    public function governorate()
    {
        return $this->belongsTo(Governorate::class, 'Governorate', 'Id');
    }

    public function region()
    {
        return $this->belongsTo(Region::class, 'Region', 'Id');
    }

    public function village()
    {
        return $this->belongsTo(Village::class, 'Village', 'Id');
    }
}
