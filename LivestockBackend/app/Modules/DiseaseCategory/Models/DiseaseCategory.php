<?php

namespace App\Modules\DiseaseCategory\Models;

use App\Modules\IDisease\Models\IDisease;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiseaseCategory extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = 'lms_DiseaseCategory';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        "Name",
        "Notes",
        "CreateUser",
        "UpdateUser",

    ];

    public function disease_types()
    {
        return $this->hasMany(IDisease::class, 'DiseaseCategory', 'Id');
    }
}
