<?php

namespace App\Modules\Disease\Models;

use App\Modules\IDisease\Models\IDisease;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disease extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = 'lms_Disease';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        "IDisease",
        "Animal",
        "InfectionDate",
        "DetectionDate",
        "Employee",
        "Result",
        "EntryPoint",
        "CreateUser",
        "UpdateUser",

    ];

    public function disease_type()
    {
        return $this->belongsTo(IDisease::class, 'IDisease', 'Id');
    }
}
