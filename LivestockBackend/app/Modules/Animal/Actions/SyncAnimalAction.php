<?php


namespace App\Modules\Animal\Actions;

use App\Helpers\Helper;
use App\Modules\Animal\DTO\StoreAnimalDTO;
use App\Modules\Animal\Models\Animal;
use App\Modules\AnimalLocation\Models\AnimalLocation;
use App\Modules\Auth\User\Actions\InitDataAction;
use App\Modules\Breed\Models\Breed;
use App\Modules\Childbirth\Models\Childbirth;
use App\Modules\Disease\Models\Disease;
use App\Modules\Fertilization\Models\Fertilization;
use App\Modules\Movement\Models\Movement;
use App\Modules\Product\Models\Product;
use App\Modules\Raiser\Models\Raiser;
use App\Modules\Vaccination\Models\Vaccination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SyncAnimalAction
{

    public static function execute(Request $request)
    {
        $User = Auth::user();
//        return Helper::createSuccessResponse(['sync' => $request->animals[0]["animal_type"]["Id"]], 'Sync Successfully');
        $replacedIds = new \stdClass();
        if (isset($request->raisers) && count($request->raisers) > 0) {
            foreach ($request->raisers as $raiser) {
                $newRaiser = Raiser::insert([
                    "FirstName" => $raiser["FirstName"],
                    "FatherName" => $raiser["FatherName"],
                    "LastName" => $raiser["LastName"],
                    "Mobile1" => $raiser["Mobile1"],
                    "Governorate" => $raiser["Governorate"],
                    "NationalNum" => $raiser["NationalNum"],
                    "Region" => $raiser["Region"],
                    "Village" => $raiser["Village"],
                ]);
                $newId = Raiser::orderBy('Id', 'DESC')->first()->Id;
                $kk = $raiser['Id'];
                $replacedIds->$kk = $newId;
            }
        }
//        return Helper::createSuccessResponse(['sync' => isset($replacedIds->$ss) ? '1' : '2'], 'Sync Successfully');
        if (isset($request->animals) && count($request->animals) > 0) {
            foreach ($request->animals as $animal) {
                $oldAnimal = Animal::where('Number', $animal["Number"])->with(['animal_type'])->first();
                if (!$oldAnimal) {
                    $ss = $animal["Raiser"];
                    $newAnimal = Animal::insert([
                        "Number" => $animal["Number"],
//                "FemaleParentNumType" => $animal["FemaleParentNumType"],
                        "MaleParentNum" => $animal["MaleParentNum"],
                        "FemaleParentNum" => $animal["FemaleParentNum"],
                        "Breed" => $animal["animal_type"]["Id"],
                        "Gender" => $animal["Gender"],
//                "NumDate" => $request->NumDate"],
//                "BirthDate" => $request->BirthDate,
//                "Employee" => $request->Employee,
//                "DeathDate" => $request->DeathDate,
//                "DeathReason" => $request->DeathReason,
                        "Raiser" => isset($replacedIds->$ss) ? $replacedIds->$ss : $animal["Raiser"],
//                "CardNum" => $request->CardNum,
//                "Color" => $request->Color,
//                "MaleParentName" => $request->MaleParentName,
//                "ProductionEndDate" => $request->ProductionEndDate,
//                "Notes" => $request->Notes,
//                "CreateUser" => $request->CreateUser,
//                "UpdateUser" => $request->UpdateUser,
                    ]);
                    $newAnimal = Animal::where('Number', $animal["Number"])->first();
                    $newAnimalLocation = AnimalLocation::insert([
                        "Animal" => $newAnimal->Id,
                        "Governorate" => $animal["Governorate"],
                        "Region" => $animal["Region"],
                        "Village" => $animal["Village"],
                        "Raiser" => isset($replacedIds->$ss) ? $replacedIds->$ss : $animal["Raiser"],
//                "IncomingDate" => $request->IncomingDate,
//                "OutgoingDate" => $request->OutgoingDate,
//                "EntryPoint" => $request->EntryPoint,
//                "CreateUser" => $request->CreateUser,
//                "UpdateUser" => $request->UpdateUser,
                    ]);

                    if (isset($animal['vaccines']) && count($animal['vaccines']) > 0) {
                        foreach ($animal['vaccines'] as $animalData) {
                            if (!$animalData['Id']) {
                                $newAnimalData = Vaccination::insert([
                                    "Animal" => $newAnimal->Id,
                                    "IVaccination" => $animalData["vaccination_type"]['Id'],
                                    "SupposedDate" => $animalData["SupposedDate"],
//                                "ActualDate" => $animalData["ActualDate"],
                                    "IVaccinationBatch" => isset($animalData["vaccination_batch"]['Id']) ? $animalData["vaccination_batch"]['Id'] : null,
                                    "Employee" => $User->employee_id ?? 1
                                ]);
                            }
                        }
                    }

                    if (isset($animal['diseases']) && count($animal['diseases']) > 0) {
                        foreach ($animal['diseases'] as $animalData) {
                            if (!$animalData['Id']) {
                                $newAnimalData = Disease::insert([
                                    "Animal" => $newAnimal->Id,
                                    "IDisease" => $animalData["disease_type"]['Id'],
                                    "InfectionDate" => $animalData["InfectionDate"],
                                    "DetectionDate" => $animalData["DetectionDate"],
                                    "Employee" => $User->employee_id ?? 1,
                                    "Result" => $animalData["Result"]
                                ]);
                            }
                        }
                    }

                    if (isset($animal['movements']) && count($animal['movements']) > 0) {
                        foreach ($animal['movements'] as $animalData) {
                            if (!$animalData['Id']) {
                                $newAnimalData = Movement::insert([
                                    "Animal" => $newAnimal->Id,
                                    "IMovement" => $animalData["movement_type"]['Id'],
                                    "Date" => $animalData["Date"],
                                    "Notes" => $animalData["Notes"],
                                ]);
                            }
                        }
                    }

                    if (isset($animal['products']) && count($animal['products']) > 0) {
                        foreach ($animal['products'] as $animalData) {
                            if (!$animalData['Id']) {
                                $newAnimalData = Product::insert([
                                    "Animal" => $newAnimal->Id,
                                    "IProduct" => $animalData["product_type"]['Id'],
                                    "ControlDate" => $animalData["ControlDate"],
                                    "Amount" => $animalData["Amount"],
                                    "AmountUnit" => $animalData["AmountUnit"],
                                    "SeasonNum" => $animalData["SeasonNum"],

                                ]);
                            }
                        }
                    }

                    if (isset($animal['fertilizations']) && count($animal['fertilizations']) > 0) {
                        foreach ($animal['fertilizations'] as $animalData) {
                            if (!$animalData['Id']) {
                                $newAnimalData = Fertilization::insert([
                                    "Animal" => $newAnimal->Id,
                                    "FertilizationType" => $animalData["FertilizationType"],
                                    "FertilizationDate" => $animalData["FertilizationDate"],
                                    "MaleParent" => $animalData["MaleParent"],
//                                    "FertilizationEmployee" => $animalData["FertilizationEmployee"],
                                    "SupposedPregnancyTestDate" => $animalData["SupposedPregnancyTestDate"],
                                    "ActualPregnancyTestDate" => $animalData["ActualPregnancyTestDate"],
//                                    "PregnancyTestEmployee" => $animalData["PregnancyTestEmployee"],
                                    "PregnancyTestResult" => $animalData["PregnancyTestResult"],
                                    "MaleParentName" => $animalData["MaleParentName"],
                                    "Code" => $animalData["Code"],
                                ]);
                            }
                            if (isset($animalData['isEdited']) && $animalData['isEdited']) {
                                DB::connection('sqlsrv')
                                    ->table('lms_Fertilization')
                                    ->where('Code', $animalData['Code'])
                                    ->update([
                                        "ActualPregnancyTestDate" => $animalData["ActualPregnancyTestDate"],
                                        "PregnancyTestResult" => $animalData["PregnancyTestResult"],
                                    ]);
                            }
                        }
                    }

                    if (isset($animal['births']) && count($animal['births']) > 0) {
                        foreach ($animal['births'] as $animalData) {
                            if (!$animalData['Id']) {
                                $newAnimalData = Childbirth::insert([
                                    "Animal" => $newAnimal->Id,
                                    "Fertilization" => $animalData["fertilization"]['Id'],
                                    "IChildbirth" => $animalData["childbirth_type"]['Id'],
                                    "ChildbirthDate" => $animalData["ChildbirthDate"],
                                    "SeasonNum" => $animalData["SeasonNum"],
                                    "TwinsNum" => $animalData["TwinsNum"],
                                    "Notes" => $animalData["Notes"],
//                                    "EntryPoint" => $animalData["EntryPoint"],
//                                    "CreateUser" => $animalData["CreateUser"],
//                                    "UpdateUser" => $animalData["UpdateUser"],
                                    "SupposedChildbirthDate" => $animalData["SupposedChildbirthDate"],
//                                    "ChildbirthEmployee" => $animalData["ChildbirthEmployee"],

                                ]);
                            }
                        }
                    }

                } else {

                    if (isset($animal['vaccines']) && count($animal['vaccines']) > 0) {
                        foreach ($animal['vaccines'] as $animalData) {
                            if (!$animalData['Id']) {
                                $newAnimalData = Vaccination::insert([
                                    "Animal" => $oldAnimal->Id,
                                    "IVaccination" => $animalData["vaccination_type"]['Id'],
                                    "SupposedDate" => $animalData["SupposedDate"],
//                                "ActualDate" => $animalData["ActualDate"],
                                    "IVaccinationBatch" => isset($animalData["vaccination_batch"]['Id']) ? $animalData["vaccination_batch"]['Id'] : null,
                                    "Employee" => $User->employee_id ?? 1
                                ]);
                            }
                        }
                    }

                    if (isset($animal['diseases']) && count($animal['diseases']) > 0) {
                        foreach ($animal['diseases'] as $animalData) {
                            if (!$animalData['Id']) {
                                $newAnimalData = Disease::insert([
                                    "Animal" => $oldAnimal->Id,
                                    "IDisease" => $animalData["disease_type"]['Id'],
                                    "InfectionDate" => $animalData["InfectionDate"],
                                    "DetectionDate" => $animalData["DetectionDate"],
                                    "Employee" => $User->employee_id ?? 1,
                                    "Result" => $animalData["Result"]
                                ]);
                            }
                        }
                    }


                    if (isset($animal['movements']) && count($animal['movements']) > 0) {
                        foreach ($animal['movements'] as $animalData) {
                            if (!$animalData['Id']) {
                                $newAnimalData = Movement::insert([
                                    "Animal" => $oldAnimal->Id,
                                    "IMovement" => $animalData["movement_type"]['Id'],
                                    "Date" => $animalData["Date"],
                                    "Notes" => $animalData["Notes"],
                                ]);
                            }
                        }
                    }

                    if (isset($animal['products']) && count($animal['products']) > 0) {
                        foreach ($animal['products'] as $animalData) {
                            if (!$animalData['Id']) {
                                $newAnimalData = Product::insert([
                                    "Animal" => $oldAnimal->Id,
                                    "IProduct" => $animalData["product_type"]['Id'],
                                    "ControlDate" => $animalData["ControlDate"],
                                    "Amount" => $animalData["Amount"],
                                    "AmountUnit" => $animalData["AmountUnit"],
                                    "SeasonNum" => $animalData["SeasonNum"],

                                ]);
                            }
                        }
                    }

                    if (isset($animal['fertilizations']) && count($animal['fertilizations']) > 0) {
                        foreach ($animal['fertilizations'] as $animalData) {
                            if (!$animalData['Id']) {
                                $newAnimalData = Fertilization::insert([
                                    "Animal" => $oldAnimal->Id,
                                    "FertilizationType" => $animalData["FertilizationType"],
                                    "FertilizationDate" => $animalData["FertilizationDate"],
                                    "MaleParent" => $animalData["MaleParent"],
//                                    "FertilizationEmployee" => $animalData["FertilizationEmployee"],
                                    "SupposedPregnancyTestDate" => $animalData["SupposedPregnancyTestDate"],
                                    "ActualPregnancyTestDate" => $animalData["ActualPregnancyTestDate"],
//                                    "PregnancyTestEmployee" => $animalData["PregnancyTestEmployee"],
                                    "PregnancyTestResult" => $animalData["PregnancyTestResult"],
                                    "MaleParentName" => $animalData["MaleParentName"],
                                    "Code" => $animalData["Code"],
                                ]);
                            }
                            if (isset($animalData['isEdited']) && $animalData['isEdited']) {
                                DB::connection('sqlsrv')
                                    ->table('lms_Fertilization')
                                    ->where('Code', $animalData['Code'])
                                    ->update([
                                        "ActualPregnancyTestDate" => $animalData["ActualPregnancyTestDate"],
                                        "PregnancyTestResult" => $animalData["PregnancyTestResult"],
                                    ]);
                            }
                        }
                    }

                    if (isset($animal['births']) && count($animal['births']) > 0) {
                        foreach ($animal['births'] as $animalData) {
                            if (!$animalData['Id']) {
                                $newAnimalData = Childbirth::insert([
                                    "Animal" => $oldAnimal->Id,
                                    "Fertilization" => $animalData["fertilization"]['Id'],
                                    "IChildbirth" => $animalData["childbirth_type"]['Id'],
                                    "ChildbirthDate" => $animalData["ChildbirthDate"],
                                    "SeasonNum" => $animalData["SeasonNum"],
                                    "TwinsNum" => $animalData["TwinsNum"],
                                    "Notes" => $animalData["Notes"],
//                                    "EntryPoint" => $animalData["EntryPoint"],
//                                    "CreateUser" => $animalData["CreateUser"],
//                                    "UpdateUser" => $animalData["UpdateUser"],
                                    "SupposedChildbirthDate" => $animalData["SupposedChildbirthDate"],
//                                    "ChildbirthEmployee" => $animalData["ChildbirthEmployee"],

                                ]);
                            }
                        }
                    }

//                return Helper::createFailResponse(['sync' => false], 'Animal already exists.');
                }
            }
        }
//        return Helper::createFailResponse(['sync' => false], 'Animal already exists.');

        $initData = InitDataAction::execute($User);
        return Helper::createSuccessResponse(['sync' => true, ...$initData], 'Sync Successfully');
    }
}
