<?php

namespace App\Http\Controllers;

use App\Domains\Catalog\UseCase\GetList;
use App\Repositories\Catalog\CatalogRepository;
use App\Resources\Catalog\GetListResource;
use App\Requests\Catalog\GetListRequest;
use App\Domains\Catalog\Dto\GetListDto;

class CatalogController extends Controller
{
	public function list(GetListRequest $request)
	{
		$useCase = new Getlist(
			new CatalogRepository(),
		);

		$data = $request->validated();

		$response = $useCase(
			new GetListDto(
				$data['page'],
				$data['limit'],
			),
		);

		return new GetListResource(
			$response
		);
	}
}
