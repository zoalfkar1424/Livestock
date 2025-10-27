<?php

namespace App\Modules\AnimalType\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnimalType extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = 'lms_AnimalType';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        "Name",
        "NameOfMale",
        "NameOfFemale",
        "NameOfProgeny",
        "NameOfGroup",
        "MinPregnancyPeriod",
        "DefaultMaleBirthWeight",
        "DefaultFemaleBirthWeight",
        "DefaultPregnancyTestPeriod",
        "DefaultProductionPeriod",
        "DefaultProductionStartPeriod",
        "CreateUser",
        "UpdateUser",
        "MaxPregnancyPeriod",

    ];
}
