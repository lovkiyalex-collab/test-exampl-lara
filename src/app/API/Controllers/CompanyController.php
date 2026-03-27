<?php

namespace App\API\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Services\VersionService;
use Illuminate\Support\Facades\Validator;

class CompanyController extends Controller
{
  const STATUS = [
    'created',
    'updated',
    'duplicate'
  ];
  /**
   * 
   */
  public function store(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'edrpou' => 'required|string|max:10',
      'address' => 'required|string',
      'name' => 'required|string|max:255',
    ]);


    if ($validator->fails()) {
      return response()->json([
        'message' => 'The given data was invalid.',
        'errors' => $validator->errors()
      ], 422);
    }

    $versionService = new VersionService("company");
    $company = Company::firstWhere(['edrpou' => $request->edrpou]);

    if (!$company) {

      $company = Company::create((array) $request->all());

      $versionService->createVersion('company_id', $request->all(), $company->id);

      return response()->json([
        'status' => self::STATUS[0],
        'company_id' => $company->id,
        'version' => $versionService->getLastVersion(),
      ]);
    } else {

      if ($this->getHash($request->all()) == $this->getHash($company)) {

        $company->update((array) $request->all());

        return response()->json([
          'status' => self::STATUS[2],
          'company_id' => $company->id,
          'version' => $versionService->getLastVersion()
        ]);
      } else {

        $company->update((array) $request->all());
        $versionService->createVersion('company_id', $request->all(), $company->id);

        return response()->json([
          'status' => self::STATUS[1],
          'company_id' => $company['id'],
          'version' => $versionService->getLastVersion()
        ]);
      }
    }
  }
  /**
   * Summary of getHash
   * @param mixed $data
   * @return string
   */
  public function getHash($data)
  {
    return md5($data['edrpou'] . $data['name'] . $data['address']);
  }

  public function show($id)
  {
    $company = Company::find($id);

    if (!$company) {
      return response()->json([
        'message' => 'Company not found'
      ], 404);
    }

    return response()->json($company);
  }

  public function versions($edrpou)
  {
    $company = Company::firstWhere(['edrpou' => $edrpou]);

    if (!$company) {
      return response()->json([
        'message' => 'Company not found'
      ], 404);
    }

    return response()->json($company->versions()->get());
  }
}
