<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Rules\SkuIndustrialRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * SEMANA 18 — Form Request de EDIÇÃO de produto.
 *
 * DIFERENÇA CRÍTICA EM RELAÇÃO AO STORE:
 * na edição, o usuário pode manter o SKU ORIGINAL do produto.
 * Se usássemos 'unique:produtos,sku' puro, a regra encontraria o PRÓPRIO
 * registro no banco e falharia falsamente ("SKU já existe").
 *
 * Solução profissional:
 *   Rule::unique('produtos', 'sku')->ignore($this->route('produto'))
 * ->ignore() exclui da comparação o id do produto que está sendo editado.
 */
final class UpdateProdutoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Mesma higienização do Store: " prd-9001 " vira "PRD-9001" antes de validar.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('sku')) {
            $this->merge([
                'sku' => strtoupper(trim((string) $this->input('sku'))),
            ]);
        }
    }

    /**
     * Regras da edição — idênticas ao cadastro, exceto o unique do SKU
     * que agora ignora o próprio registro (route model binding "produto").
     */
    public function rules(): array
    {
        // $this->route('produto') devolve o Model injetado pelo Laravel na rota
        $produto = $this->route('produto');

        return [
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'sku'          => [
                'required',
                'string',
                'max:20',
                // Ignora o próprio produto atual: permite manter o SKU inalterado
                Rule::unique('produtos', 'sku')->ignore($produto),
                new SkuIndustrialRule(),
            ],
            'nome'         => ['required', 'string', 'min:3', 'max:150'],
            'preco'        => ['required', 'numeric', 'gt:0'],
            'estoque'      => ['required', 'integer', 'min:0'],
            'imagem'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * Reaproveita as mensagens em pt-BR do StoreProdutoRequest (DRY).
     * Instanciar outro Form Request só para pegar as mensagens é comum
     * e seguro aqui, pois NÃO executamos a validação dele.
     */
    public function messages(): array
    {
        return (new StoreProdutoRequest())->messages();
    }

    /**
     * Reaproveita também os nomes amigáveis dos campos.
     */
    public function attributes(): array
    {
        return (new StoreProdutoRequest())->attributes();
    }
}
