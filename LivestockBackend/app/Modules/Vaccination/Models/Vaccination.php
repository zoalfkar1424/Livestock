<?php

namespace App\Modules\Vaccination\Models;

use App\Modules\IVaccination\Models\IVaccination;
use App\Modules\IVaccinationBatch\Models\IVaccinationBatch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vaccination extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = 'lms_Vaccination';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        "Animal",
        "IVaccination",
        "SupposedDate",
        "ActualDate",
        "IVaccinationBatch",
        "Employee",
        "EntryPoint",
        "CreateUser",
        "UpdateUser",

    ];

    public function vaccination_type()
    {
        return $this->belongsTo(IVaccination::class, 'IVaccination', 'Id');
    }

    public function vaccination_batch()
    {
        return $this->belongsTo(IVaccinationBatch::class, 'IVaccinationBatch', 'Id');
    }
}
