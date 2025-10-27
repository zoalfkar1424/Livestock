<?php

namespace App\Modules\Breed\Models;

use App\Modules\AnimalType\Models\AnimalType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Breed extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = 'lms_Breed';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        "Name",
        "IAnimal",
        "Description",
        "CreateUser",
        "UpdateUser",
        "MinMaleBreedingAge",
        "MinFemaleBreedingAge",

    ];

    public function type()
    {
        return $this->belongsTo(AnimalType::class, 'IAnimal', 'Id');
    }
}
