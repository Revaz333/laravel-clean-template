<?php

namespace Tests\Seeders;

use Tests\Support\ApiTester;

class Catalog
{
	public static function create(ApiTester $I, $title = 'test')
	{
		$item = $I->haveInDatabase(
			'catalog',
			[
				'title' => $title,
			]
		);

		return $item;
	}
}