<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Rules\TagPatrimonioRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Form Request responsável por higienizar e validar a atualização de equipamentos.
 */
final class UpdateEquipamentoRequest extends FormRequest
{
    /**
     * Autoriza a execução da requisição de atualização.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Higieniza a TAG antes da validação para padronizar em maiúsculas.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('tag')) {
            $this->merge([
                'tag' => strtoupper(trim((string) $this->input('tag'))),
            ]);
        }
    }

    /**
     * Define as regras de validação ignorando a própria TAG do registro em edição.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $equipamento = $this->route('equipamento');

        return [
            'tag' => [
                'required',
                'string',
                'max:255',
                Rule::unique('equipamentos', 'tag')->ignore($equipamento),
                new TagPatrimonioRule(),
            ],
            'nome' => ['required', 'string', 'min:3', 'max:255'],
            'setor' => ['required', 'string', 'max:255'],
            'criticidade' => ['required', 'in:BAIXA,MEDIA,ALTA,CRITICA'],
            'status' => ['required', 'in:OPERANDO,MANUTENCAO,PARADO'],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * Reaproveita as mensagens padronizadas em pt-BR do cadastro.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return (new StoreEquipamentoRequest())->messages();
    }
}
