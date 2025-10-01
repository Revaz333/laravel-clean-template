<?php

namespace App\Resources\Catalog;

use Illuminate\Http\Resources\Json\ResourceCollection;

class GetListResource extends ResourceCollection
{
	public function toArray($request)
	{
		return $this->collection->toArray();
	}
}