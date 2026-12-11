<?php

namespace App\Http\Requests;

use App\Models\Produto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Requisição base (Pilar 2) - Produtos e Serviços do catálogo.
 */
abstract class ProdutoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $dados = [];

        if ($this->filled('nome')) {
            $dados['nome'] = trim(preg_replace('/\s+/', ' ', (string) $this->nome));
        }

        if ($this->has('tipo') && $this->tipo === 'servico') {
            // Serviço não usa estoque.
            $dados['estoque'] = null;
        }

        if ($this->has('tipo') && $this->tipo === 'produto') {
            // Produto não usa duração.
            $dados['duracao_minutos'] = null;
        }

        $this->merge($dados);
    }

    protected function regrasComuns(): array
    {
        return [
            'nome' => ['required', 'string', 'min:3', 'max:120'],
            'descricao' => ['required', 'string', 'min:5', 'max:2000'],
            'tipo' => ['required', Rule::in(array_keys(Produto::TIPOS))],
            'categoria' => ['required', Rule::in(array_keys(Produto::CATEGORIAS))],
            'preco' => ['required', 'numeric', 'gt:0', 'max:999999.99'],
            'status' => ['required', Rule::in(array_keys(Produto::STATUS))],
            'duracao_minutos' => ['nullable', 'integer', 'min:1', 'max:1440'],
            'estoque' => ['nullable', 'integer', 'min:0', 'max:999999'],
        ];
    }

    protected function mensagens(): array
    {
        return [
            'nome.required' => 'O nome do produto/serviço é obrigatório.',
            'nome.min' => 'O nome deve ter pelo menos 3 caracteres.',
            'descricao.required' => 'A descrição é obrigatória.',
            'descricao.min' => 'A descrição deve ter pelo menos 5 caracteres.',
            'tipo.required' => 'Selecione o tipo (produto ou serviço).',
            'tipo.in' => 'Tipo inválido: informe "produto" ou "serviço".',
            'categoria.required' => 'Selecione a categoria.',
            'categoria.in' => 'Categoria inválida.',
            'preco.required' => 'O preço é obrigatório.',
            'preco.numeric' => 'O preço deve ser um número (exemplo: 149,90).',
            'preco.gt' => 'O preço deve ser maior que zero.',
            'status.required' => 'Selecione o status (ativo ou inativo).',
            'status.in' => 'Status inválido: informe "ativo" ou "inativo".',
            'duracao_minutos.required_if' => 'A duração estimada (em minutos) é obrigatória para serviços.',
            'duracao_minutos.integer' => 'A duração deve ser um número inteiro de minutos.',
            'duracao_minutos.min' => 'A duração mínima é de 1 minuto.',
            'estoque.required_if' => 'A quantidade em estoque é obrigatória para produtos.',
            'estoque.integer' => 'O estoque deve ser um número inteiro.',
            'estoque.min' => 'O estoque não pode ser negativo.',
        ];
    }

    protected function atributos(): array
    {
        return [
            'nome' => 'nome',
            'descricao' => 'descrição',
            'tipo' => 'tipo',
            'categoria' => 'categoria',
            'preco' => 'preço',
            'status' => 'status',
            'duracao_minutos' => 'duração estimada',
            'estoque' => 'quantidade em estoque',
        ];
    }
}
