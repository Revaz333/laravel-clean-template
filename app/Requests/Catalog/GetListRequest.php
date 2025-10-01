<?php

namespace App\Requests\Catalog;

use Illuminate\Foundation\Http\FormRequest;

class GetListRequest extends FormRequest
{
	public function authorize()
	{
		return true;
	}

	public function rules()
	{
		return [
			'page' => 'sometimes',
			'limit' => 'sometimes',
		];
	}

	protected function prepareForValidation()
	{
		$this->merge([
			'page' => $this->page ?? 1,
			'limit' => $this->limit ?? 7,
		]);
	}
}
