<?php

declare(strict_types=1);

namespace Modules\Studio\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

final class RuleRequest extends FormRequest
{
    public const PERMISSION = 'access Studio';

    public function authorize(): bool
    {
        return $this->user('web')?->can(self::PERMISSION) === true;
    }

    public function rules(): array
    {
        if ($this->isMethod('GET') || $this->isMethod('DELETE')) {
            return [];
        }

        $simulation = $this->routeIs('modules.studio.rules.simulate');
        $rules = [
            'name' => ['required', 'string', 'max:255', 'regex:/\S/u'],
            'priority_order' => ['required', 'integer:strict', 'between:0,1000000'],
            'dsl' => ['required', 'array:version,entity,when,actions'],
            'dsl.version' => ['required', 'integer:strict', 'in:1'],
            'dsl.entity' => ['required', 'string', 'in:SampleOrder'],
            'dsl.when' => ['required', 'array:logic,conditions'],
            'dsl.actions' => ['required', 'array', 'list', 'min:1', 'max:20'],
        ];
        if ($simulation) {
            $rules['sample'] = ['present', 'array', 'max:100'];
            $rules['include_drafts'] = ['sometimes', 'boolean:strict'];
            $rules['editing_id'] = ['sometimes', 'nullable', 'integer:strict', 'min:1'];
        }

        return $rules;
    }

    protected function failedValidation(Validator $validator): never
    {
        $errors = $validator->errors()->toArray();
        $payload = ['message' => $validator->errors()->first(), 'errors' => $errors];
        if ($this->routeIs('modules.studio.rules.simulate')) {
            $payload['validation_errors'] = $errors;
        }

        throw new HttpResponseException(response()->json($payload, 422));
    }
}
