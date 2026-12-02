<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Rules\SkuIndustrialRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * SEMANA 18 — Form Request de CADASTRO de produto.
 *
 * Criado com: php artisan make:request StoreProdutoRequest
 *
 * Ciclo de vida do Form Request (o Laravel executa nesta ordem ANTES do Controller):
 *   1. prepareForValidation() -> higieniza os dados (trim, strtoupper)
 *   2. authorize()            -> permissão para executar a requisição
 *   3. rules()                -> regras de validação de cada campo
 *   4. messages() / attributes() -> mensagens pt-BR e nomes amigáveis
 * Se algo falhar -> redireciona de volta com erros (nunca chega no Controller).
 */
final class StoreProdutoRequest extends FormRequest
{
    /**
     * Autorização da requisição.
     * Retorna true = qualquer usuário autenticado da rota pode enviar.
     * (Em sistemas com roles, verificaria permissão aqui: $this->user()->can(...)).
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Higienização ANTES das regras rodarem.
     *
     * Truque didático: se o aluno digitar " prd-9001 " (espaços + minúsculas),
     * aqui convertemos para "PRD-9001" — aí a SkuIndustrialRule valida certo.
     * ->merge() sobrescreve o valor bruto da requisição.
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
     * REGRAS de validação do cadastro (a "segurança real" está aqui).
     *
     * Regras usadas:
     *   required         -> obrigatório e não vazio
     *   integer/numeric  -> tipo de dado
     *   exists:tabela,id -> FK existe no banco (anti injection de id falso)
     *   unique:tabela,c -> valor não pode já existir (SKU duplicado)
     *   gt:0             -> estritamente MAIOR que zero (preço não pode ser -50)
     *   min/max          -> tamanho/limite
     *   image/mimes/max  -> upload seguro de imagem (JPG/PNG/WEBP até 2MB)
     *   new SkuIndustrialRule() -> regra customizada PRD-0000
     */
    public function rules(): array
    {
        return [
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'sku'          => ['required', 'string', 'max:20', 'unique:produtos,sku', new SkuIndustrialRule()],
            'nome'         => ['required', 'string', 'min:3', 'max:150'],
            'preco'        => ['required', 'numeric', 'gt:0'],
            'estoque'      => ['required', 'integer', 'min:0'],
            'imagem'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * Mensagens de erro PERSONALIZADAS em português (pt-BR).
     * Sem isso, o Laravel mostraria mensagens em inglês padrão.
     * O token :min é substituído pelo valor real da regra.
     */
    public function messages(): array
    {
        return [
            'categoria_id.required' => 'Selecione uma categoria para o produto.',
            'categoria_id.exists'   => 'A categoria selecionada não é válida.',
            'sku.required'          => 'O código SKU é obrigatório.',
            'sku.unique'            => 'Este código SKU já está cadastrado no catálogo.',
            'nome.required'         => 'O nome do produto é obrigatório.',
            'nome.min'              => 'O nome do produto deve ter pelo menos :min caracteres.',
            'preco.required'        => 'Informe o preço unitário do produto.',
            'preco.gt'              => 'O preço do produto deve ser estritamente maior que zero.',
            'estoque.required'      => 'Informe a quantidade inicial em estoque.',
            'estoque.min'           => 'O estoque não pode ser negativo.',
            'imagem.image'          => 'O arquivo enviado deve ser uma imagem válida.',
            'imagem.mimes'          => 'A imagem deve estar no formato JPG, JPEG, PNG ou WEBP.',
            'imagem.max'            => 'A imagem não pode ultrapassar 2MB.',
        ];
    }

    /**
     * Nomes amigáveis dos campos para as mensagens de erro.
     * Ex.: a regra "exists" exibirá "A categoria selecionada...".
     */
    public function attributes(): array
    {
        return [
            'categoria_id' => 'categoria',
            'sku'          => 'SKU',
            'nome'         => 'nome do produto',
            'preco'        => 'preço',
            'estoque'      => 'estoque',
            'imagem'       => 'imagem',
        ];
    }
}
