<?php

namespace App\API\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Services\VersionService;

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
  public static function getHash($data)
  {    
    return md5($data['edrpou'] . $data['name'] . $data['address']);
  }
}
