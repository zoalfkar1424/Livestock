<?php

namespace App\Modules\Raiser\Models;

use App\Modules\Governorate\Models\Governorate;
use App\Modules\Region\Models\Region;
use App\Modules\Village\Models\Village;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Raiser extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = 'lms_Raiser';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        "FirstName",
        "LastName",
        "FatherName",
        "Address",
        "Farm",
        "Village",
        "Region",
        "Governorate",
        "Mobile1",
        "Mobile2",
        "Phone1",
        "Phone2",
        "WorkStatus",
        "CreateUser",
        "UpdateUser",
        "NationalNum",
        "IsMember",
        "MemberDate",
    ];

    public function village()
    {
        return $this->belongsTo(Village::class, 'Village', 'Id');
    }

    public function region()
    {
        return $this->belongsTo(Region::class, 'Region', 'Id');
    }

    public function governorate()
    {
        return $this->belongsTo(Governorate::class, 'Governorate', 'Id');
    }
}
