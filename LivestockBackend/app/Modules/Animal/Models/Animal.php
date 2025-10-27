<?php

namespace App\Modules\Animal\Models;

use App\Modules\AnimalLocation\Models\AnimalLocation;
use App\Modules\Breed\Models\Breed;
use App\Modules\Childbirth\Models\Childbirth;
use App\Modules\Disease\Models\Disease;
use App\Modules\Fertilization\Models\Fertilization;
use App\Modules\Movement\Models\Movement;
use App\Modules\Product\Models\Product;
use App\Modules\Raiser\Models\Raiser;
use App\Modules\Vaccination\Models\Vaccination;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Animal extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = 'lms_Animal';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        "Number",
        "FemaleParentNumType",
        "MaleParentNum",
        "FemaleParentNum",
        "Breed",
        "Gender",
        "NumDate",
        "BirthDate",
        "Employee",
        "DeathDate",
        "DeathReason",
        "Raiser",
        "CardNum",
        "Color",
        "MaleParentName",
        "ProductionEndDate",
        "Notes",
        "CreateUser",
        "UpdateUser",

    ];

    public function animal_type()
    {
        return $this->belongsTo(Breed::class, 'Breed', 'Id');
    }

    public function locations()
    {
        return $this->hasMany(AnimalLocation::class, 'Animal', 'Id');
    }

    public function vaccines()
    {
        return $this->hasMany(Vaccination::class, 'Animal', 'Id');
    }

    public function diseases()
    {
        return $this->hasMany(Disease::class, 'Animal', 'Id');
    }

    public function movements()
    {
        return $this->hasMany(Movement::class, 'Animal', 'Id');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'Animal', 'Id');
    }

    public function fertilizations()
    {
        return $this->hasMany(Fertilization::class, 'Animal', 'Id');
    }

    public function births()
    {
        return $this->hasMany(Childbirth::class, 'Animal', 'Id');
    }

    public function raiser_details()
    {
        return $this->belongsTo(Raiser::class, 'Raiser', 'Id');
    }
}
