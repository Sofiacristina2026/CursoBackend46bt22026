<?php

namespace App\Http\Requests;

use App\Models\Cliente;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Requisição base (Pilar 1) - regras e normalização dos dados do Cliente.
 * As classes Store/Update estendem esta e só acrescentam regras de unicidade.
 */
abstract class ClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normaliza a entrada antes da validação (máscaras de telefone/CPF e e-mail em minúsculas).
     */
    protected function prepareForValidation(): void
    {
        $dados = [];

        if ($this->filled('nome')) {
            $dados['nome'] = trim(preg_replace('/\s+/', ' ', $this->string('nome')));
        }

        if ($this->filled('email')) {
            $dados['email'] = strtolower(trim($this->string('email')));
        }

        if ($this->filled('telefone')) {
            $dados['telefone'] = self::formatarTelefone($this->string('telefone'));
        }

        if ($this->filled('cpf')) {
            $dados['cpf'] = self::formatarCpf($this->string('cpf'));
        }

        $this->merge($dados);
    }

    protected static function formatarTelefone(string $telefone): string
    {
        $digitos = preg_replace('/\D/', '', $telefone);

        // Remove o DDI 55 quando informado.
        if (strlen($digitos) === 12 && str_starts_with($digitos, '55')) {
            $digitos = substr($digitos, 2);
        }

        if (strlen($digitos) === 10 || strlen($digitos) === 11) {
            $ddd = substr($digitos, 0, 2);
            $numero = substr($digitos, 2);

            if (strlen($numero) === 9) {
                return sprintf('(%s) %s-%s', $ddd, substr($numero, 0, 5), substr($numero, 5));
            }

            return sprintf('(%s) %s-%s', $ddd, substr($numero, 0, 4), substr($numero, 4));
        }

        return $telefone;
    }

    protected static function formatarCpf(string $cpf): string
    {
        $digitos = preg_replace('/\D/', '', $cpf);

        if (strlen($digitos) !== 11) {
            return $cpf;
        }

        return sprintf(
            '%s.%s.%s-%s',
            substr($digitos, 0, 3),
            substr($digitos, 3, 3),
            substr($digitos, 6, 3),
            substr($digitos, 9, 2)
        );
    }

    protected function regrasComuns(): array
    {
        $cliente = $this->route('cliente');

        $email = Rule::unique('clientes', 'email');
        $cpf = Rule::unique('clientes', 'cpf');

        if ($cliente) {
            $email->ignore($cliente);
            $cpf->ignore($cliente);
        }

        return [
            'nome' => ['required', 'string', 'min:3', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255', $email],
            'telefone' => ['required', 'string', 'regex:/^\(\d{2}\)\s?\d{4,5}-\d{4}$/'],
            'cpf' => ['nullable', 'string', 'regex:/^\d{3}\.\d{3}\.\d{3}-\d{2}$/', $cpf],
            'data_nascimento' => ['nullable', 'date', 'before:today'],
            'tipo_ensaio_preferido' => ['required', Rule::in(array_keys(Cliente::TIPOS_ENSAIO))],
            'observacoes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    protected function mensagens(): array
    {
        return [
            'nome.required' => 'O nome do cliente é obrigatório.',
            'nome.min' => 'O nome deve ter pelo menos 3 caracteres.',
            'nome.max' => 'O nome pode ter no máximo 120 caracteres.',
            'email.required' => 'O e-mail é obrigatório.',
            'email.email' => 'Informe um e-mail válido (exemplo: cliente@email.com).',
            'email.unique' => 'Já existe um cliente cadastrado com este e-mail.',
            'telefone.required' => 'O telefone é obrigatório.',
            'telefone.regex' => 'Informe um telefone válido no formato (11) 98765-4321.',
            'cpf.regex' => 'Informe um CPF válido no formato 123.456.789-00.',
            'cpf.unique' => 'Já existe um cliente cadastrado com este CPF.',
            'data_nascimento.before' => 'A data de nascimento deve ser anterior à data de hoje.',
            'tipo_ensaio_preferido.required' => 'Selecione o tipo de ensaio preferido.',
            'tipo_ensaio_preferido.in' => 'Tipo de ensaio preferido inválido.',
            'observacoes.max' => 'As observações podem ter no máximo 2000 caracteres.',
        ];
    }

    protected function atributos(): array
    {
        return [
            'nome' => 'nome',
            'email' => 'e-mail',
            'telefone' => 'telefone',
            'cpf' => 'CPF',
            'data_nascimento' => 'data de nascimento',
            'tipo_ensaio_preferido' => 'tipo de ensaio preferido',
            'observacoes' => 'observações',
        ];
    }
}
