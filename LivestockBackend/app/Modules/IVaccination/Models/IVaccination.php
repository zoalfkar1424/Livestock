<?php

namespace App\Modules\IVaccination\Models;

use App\Modules\IVaccinationBatch\Models\IVaccinationBatch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IVaccination extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = 'lms_IVaccination';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        "Name",
        "IAnimal",
        "Breed",
        "CreateUser",
        "UpdateUser",
        "IDisease",

    ];

    public function vaccination_batches()
    {
        return $this->hasMany(IVaccinationBatch::class, 'IVaccination', 'Id');
    }
}
