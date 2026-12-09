<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
/**
 * Autenticação da API via Laravel Sanctum (Bearer Token).
 */
class AuthController extends Controller
{
    /**
     * POST /api/login - emite o token de acesso.
     */
    public function login(Request $request): JsonResponse
    {
        $credenciais = $request->validate(
            [
                'email' => ['required', 'string', 'email'],
                'password' => ['required', 'string'],
            ],
            [
                'email.required' => 'Informe o e-mail.',
                'email.email' => 'Informe um e-mail válido.',
                'password.required' => 'Informe a senha.',
            ],
            ['email' => 'e-mail', 'password' => 'senha']
        );

        if (! Auth::attempt($credenciais)) {
            return response()->json([
                'message' => 'Credenciais inválidas. Verifique o e-mail e a senha.',
                'errors' => ['email' => ['Credenciais inválidas. Verifique o e-mail e a senha.']],
            ], 401);
        }

        $usuario = Auth::user();
        $token = $usuario->createToken('lente-viva-api')->plainTextToken;

        return response()->json([
            'message' => 'Autenticação realizada com sucesso.',
            'token_type' => 'Bearer',
            'access_token' => $token,
            'user' => new UserResource($usuario),
        ], 200);
    }

    /**
     * POST /api/logout - revoga o token utilizado.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Token revogado com sucesso.'], 200);
    }

    /**
     * GET /api/user - usuário autenticado.
     */
    public function me(Request $request): UserResource
    {
        return new UserResource($request->user());
    }
}
