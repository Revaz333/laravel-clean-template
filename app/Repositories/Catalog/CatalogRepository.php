<?php

namespace App\Repositories\Catalog;

use App\Domains\Catalog\Interfaces\CatalogRepositoryInterface;
use App\Models\Catalog;

class CatalogRepository implements CatalogRepositoryInterface
{
	public function get(int $page, int $limit)
	{
		$result = Catalog::query()
			->paginate($limit)
			->toArray();

		return $result;
	}
}
