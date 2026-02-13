<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Categoria;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;


class StorePostagemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'titulo' => 'required|string|max:255',
            'conteudo' => 'required|string',
            'categoria' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) {
                    $trimmed = trim($value);

                    if (empty($trimmed)) {
                        $fail('A categoria não pode estar vazia ou conter apenas espaços.');
                        return;
                    }

                    if (str_contains($trimmed, ' ')) {
                        $fail('A categoria deve ser apenas uma palavra, sem espaços.');
                        return;
                    }
                }
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'titulo.required' => 'O título da postagem é obrigatório.',
            'titulo.max' => 'O título não pode ter mais de 255 caracteres.',
            'conteudo.required' => 'O conteúdo da postagem é obrigatório.',
            'categoria.required' => 'É necessário informar a categoria.',
            'categoria.max' => 'O nome da categoria não pode ter mais de 255 caracteres.',
        ];
    }

    protected function failedAuthorization()
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Usuário necessita estar logado.'
            ], 401)
        );
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422)
        );
    }
}
