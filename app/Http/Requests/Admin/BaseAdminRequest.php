<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Session;

class BaseAdminRequest extends FormRequest
{
	public function authorize(): bool
	{
		return true;
	}

	protected function failedValidation(Validator $validator): void
	{
		Session::flash('error', 'يرجى مراجعة البيانات المدخلة.');

		throw new HttpResponseException(
			redirect()
				->back()
				->withErrors($validator)
				->withInput()
		);
	}
}


