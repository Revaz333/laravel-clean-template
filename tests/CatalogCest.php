<?php
namespace Tests;

use Tests\Support\ApiTester;
use Tests\Seeders\Catalog;

class CatalogCest 
{    
	public function getCatalog(ApiTester $I)
	{
		Catalog::create($I, 'example item');

		$I->sendGet('/catalog');
		$I->seeResponseCodeIs(200);
		$I->seeResponseIsJson();
		$I->seeResponseJsonMatchesJsonPath('$.data');
	}
}