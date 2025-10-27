<?php


namespace App\Modules\Auth\User\Actions;

use App\Modules\Auth\User\Models\User;
use App\Modules\DiseaseCategory\Models\DiseaseCategory;
use App\Modules\Governorate\Models\Governorate;
use App\Modules\IChildbirth\Models\IChildbirth;
use App\Modules\IDisease\Models\IDisease;
use App\Modules\IMovement\Models\IMovement;
use App\Modules\IProduct\Models\IProduct;
use App\Modules\IVaccination\Models\IVaccination;
use Illuminate\Support\Facades\DB;

class InitDataAction
{
    public static function execute($User)
    {
        $animals = \App\Modules\Animal\Models\Animal::with([
            'animal_type',
            'animal_type.type',
            'fertilizations',
            'vaccines',
            'vaccines.vaccination_type',
            'vaccines.vaccination_type.vaccination_batches',
            'vaccines.vaccination_batch',
            'diseases',
            'diseases.disease_type',
            'diseases.disease_type.disease_category',
            'movements',
            'movements.movement_type',
            'products',
            'products.product_type',
            'products.product_type.unit_type',
            'births',
            'births.childbirth_type',
            'births.fertilization',
            'raiser_details',
            'locations',
            'locations.governorate',
            'locations.region',
            'locations.village',
        ])
            ->whereHas('locations', function ($query) use ($User) {
                $query->whereRaw('Id = (select max(Id) from lms_AnimalLocation where lms_AnimalLocation.Animal = lms_Animal.Id)')->where('Governorate', $User->governorate_id);
            })
            ->orderBy('Id', 'desc')
            ->limit(10)
//            ->where('Id', 404812)
            ->get();

        $animalTypes = \App\Modules\Breed\Models\Breed::with(['type'])->get();

        $governorate = Governorate::with([
            'regions',
            'regions.villages',
            'regions.villages.raisers' => function ($query) {
                $query->orderBy('Id', 'desc');
            },
            'regions.villages.raisers.governorate',
            'regions.villages.raisers.region',
            'regions.villages.raisers.village'
        ])->where('Id', $User->governorate_id)->first();

        $vaccinationTypes = IVaccination::with(['vaccination_batches'])->get();

        $diseaseTypes = IDisease::with(['disease_category'])->get();

        $diseaseCategories = DiseaseCategory::with(['disease_types'])->get();

        $movementTypes = IMovement::all();

        $productTypes = IProduct::with(['unit_type'])->get();

        $childbirthTypes = IChildbirth::all();

        return [
            'animals' => $animals,
            'animalTypes' => $animalTypes,
            'governorate' => $governorate,
            'vaccinationTypes' => $vaccinationTypes,
            'diseaseCategories' => $diseaseCategories,
            'movementTypes' => $movementTypes,
            'productTypes' => $productTypes,
            'childbirthTypes' => $childbirthTypes,
            'raisers' => [],
        ];
    }

}
