<?php

namespace App\Modules\Village\Models;

use App\Modules\Raiser\Models\Raiser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Village extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = 'lms_IVillage';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        "Name",
        "Code",
        "Region",
        "Governorate",
        "CreateUser",
        "UpdateUser",

    ];

    public function raisers()
    {
        return $this->hasMany(Raiser::class, 'Village', 'Id');
    }
}
