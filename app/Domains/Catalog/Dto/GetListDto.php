<?php

namespace App\Domains\Catalog\Dto;

class GetListDto
{
	public function __construct(
		public int $page,
		public int $limit,
	){}

	public function getPage()
	{
		return $this->page;
	}

	public function getLimit()
	{
		return $this->limit;
	}
}
