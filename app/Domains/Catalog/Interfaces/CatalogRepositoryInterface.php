<?php

namespace App\Domains\Catalog\Interfaces;

interface CatalogRepositoryInterface
{
	public function get(int $page, int $limit);
}
