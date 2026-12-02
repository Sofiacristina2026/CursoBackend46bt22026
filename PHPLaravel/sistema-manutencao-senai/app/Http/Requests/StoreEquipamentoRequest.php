<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Rules\TagPatrimonioRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Form Request responsável por higienizar e validar o cadastro de equipamentos.
 */
final class StoreEquipamentoRequest extends FormRequest
{
    /**
     * Autoriza a execução da requisição de cadastro.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Higieniza a TAG antes da validação (remove espaços e converte para maiúsculas).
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
     * Define as regras de validação para criação de um novo equipamento.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'tag' => ['required', 'string', 'max:255', 'unique:equipamentos,tag', new TagPatrimonioRule()],
            'nome' => ['required', 'string', 'min:3', 'max:255'],
            'setor' => ['required', 'string', 'max:255'],
            'criticidade' => ['required', 'in:BAIXA,MEDIA,ALTA,CRITICA'],
            'status' => ['required', 'in:OPERANDO,MANUTENCAO,PARADO'],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * Mensagens personalizadas em português do Brasil (pt-BR).
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tag.required' => 'A TAG do patrimônio é obrigatória.',
            'tag.unique' => 'Esta TAG já está cadastrada em outro equipamento.',
            'nome.required' => 'O nome do equipamento é obrigatório.',
            'nome.min' => 'O nome do equipamento deve ter pelo menos :min caracteres.',
            'setor.required' => 'Informe o setor fabril do equipamento.',
            'criticidade.in' => 'Criticidade inválida. Selecione BAIXA, MEDIA, ALTA ou CRITICA.',
            'status.in' => 'Status inválido. Selecione OPERANDO, MANUTENCAO ou PARADO.',
            'imagem.image' => 'O arquivo enviado deve ser uma imagem válida.',
            'imagem.mimes' => 'A foto deve estar no formato JPG, JPEG, PNG ou WEBP.',
            'imagem.max' => 'A foto do equipamento não pode ultrapassar 2MB.',
        ];
    }
}
