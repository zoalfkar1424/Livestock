<?php

namespace App\Modules\Region\Models;

use App\Modules\Village\Models\Village;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = 'lms_IRegion';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        "Name",
        "Code",
        "Governorate",
        "CreateUser",
        "UpdateUser",

    ];

    public function villages()
    {
        return $this->hasMany(Village::class, 'Region', 'Id');
    }
}
