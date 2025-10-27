<?php

namespace App\Modules\Governorate\Models;

use App\Modules\Region\Models\Region;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Governorate extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = 'lms_IGovernorate';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        "Name",
        "Code",
        "CreateUser",
        "UpdateUser",

    ];

    public function regions()
    {
        return $this->hasMany(Region::class, 'Governorate', 'Id');
    }
}
