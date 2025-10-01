<?php

namespace App\Domains\Catalog\UseCase;

use App\Domains\Catalog\Interfaces\CatalogRepositoryInterface;
use App\Domains\Catalog\Dto\GetListDto;

class GetList
{
	public function __construct(
		public CatalogRepositoryInterface $baseRepository
	){}

	public function __invoke(GetListDto $dto)
	{
		return $this->baseRepository->get(
			$dto->getPage(),
			$dto->getLimit(),
		);
	}
}
