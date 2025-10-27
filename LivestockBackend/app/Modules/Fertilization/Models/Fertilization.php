<?php

namespace App\Modules\Fertilization\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fertilization extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = 'lms_Fertilization';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        "Animal",
        "FertilizationType",
        "FertilizationDate",
        "MaleParent",
        "FertilizationEmployee",
        "SupposedPregnancyTestDate",
        "ActualPregnancyTestDate",
        "PregnancyTestEmployee",
        "PregnancyTestResult",
        "EntryPoint",
        "CreateUser",
        "UpdateUser",
        "MaleParentName",
        "Code"
    ];
}
