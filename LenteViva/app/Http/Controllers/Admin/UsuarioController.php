<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function index(): View
    {
        return view('admin.usuarios', ['usuarios' => User::orderBy('name')->paginate(20)]);
    }

    public function create(): View
    {
        return view('admin.usuario_form', ['usuario' => new User()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'role' => ['required', 'in:admin,staff'],
        ]);
        $dados['password'] = Hash::make($dados['password']);
        User::create($dados);
        return redirect()->route('admin.usuarios.index')->with('success', 'Usuário criado.');
    }

    public function edit(User $usuario): View
    {
        return view('admin.usuario_form', compact('usuario'));
    }

    public function update(Request $request, User $usuario): RedirectResponse
    {
        $dados = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($usuario)],
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'role' => ['required', 'in:admin,staff'],
        ]);
        abort_if($usuario->is($request->user()) && $dados['role'] !== 'admin', 422, 'Você não pode remover seu próprio acesso administrativo.');
        abort_if($usuario->isAdmin() && $dados['role'] !== 'admin' && User::where('role', 'admin')->count() <= 1, 422, 'O último administrador não pode ser alterado.');
        if (empty($dados['password'])) {
            unset($dados['password']);
        } else {
            $dados['password'] = Hash::make($dados['password']);
        }
        $usuario->update($dados);
        return redirect()->route('admin.usuarios.index')->with('success', 'Usuário atualizado.');
    }

    public function destroy(Request $request, User $usuario): RedirectResponse
    {
        abort_if($usuario->is($request->user()), 422, 'Você não pode excluir a própria conta.');
        abort_if($usuario->isAdmin() && User::where('role', 'admin')->count() <= 1, 422, 'O último administrador não pode ser excluído.');
        $usuario->delete();
        return redirect()->route('admin.usuarios.index')->with('success', 'Usuário excluído.');
    }
}
