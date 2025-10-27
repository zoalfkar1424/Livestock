<?php

namespace App\Modules\IDisease\Models;

use App\Modules\DiseaseCategory\Models\DiseaseCategory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IDisease extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = 'lms_IDisease';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        "Name",
        "Notes",
        "DiseaseCategory",
        "MustWarning",
        "CreateUser",
        "UpdateUser",

    ];

    public function disease_category()
    {
        return $this->belongsTo(DiseaseCategory::class, 'DiseaseCategory', 'Id');
    }
}
