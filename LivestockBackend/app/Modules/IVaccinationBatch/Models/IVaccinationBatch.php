<?php

namespace App\Modules\IVaccinationBatch\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IVaccinationBatch extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = 'lms_IVaccinationBatch';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        "IVaccination",
        "BatchNum",
        "BatchCode",
        "ProductionDate",
        "ExpirationDate",
        "CreateUser",
        "UpdateUser",

    ];
}
