<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    public function store(Request $request)
    {
        // Validació amb missatges personalitzats
        $validated = $request->validate(
            [
                'email' => 'required|string|email',
                'password' => 'required|string',
            ],
            [
                'email.required' => 'El correu és obligatori',
                'email.email' => 'El correu no té un format vàlid',
                'password.required' => 'La contrasenya és obligatòria',
            ]
        );

        try {
            $credentials = [
                'email' => mb_strtolower(trim($validated['email']), 'UTF-8'),
                'password' => $validated['password'],
            ];

            // Intent d'inici de sessió
            if (! Auth::attempt($credentials)) {
                return response()->json([
                    'message' => 'Credencials d\'accés invàlides',
                ], 401);
            }

            // Usuari autenticat
            $user = Auth::guard('sanctum')->user();

            // Crear token d'accés
            $token = $user->createToken('auth_token')->plainTextToken;
            Auth::guard('web')->logout();

            // Resposta JSON
            return response()->json([
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => new UserResource($user->load('role')),
                'status' => 'Login OK successful',
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'S\'ha produït un error al tractar les dades',
                'error_details' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(Request $request)
    {
        try {
            $user = Auth::guard('sanctum')->user();

            if (! $user) {
                return response()->json(['message' => 'Usuari no autenticat'], 401);
            }

            $token = $user->currentAccessToken();
            $token?->delete();

            return response()->json(['message' => 'Logout OK successful']);
        } catch (Exception $e) {
            // GESTIÓ DE L'ERROR
            return response()->json([
                'message' => 'S\'ha produït un error al tractar les dades',
                'error_details' => $e->getMessage(),
            ], 500);
        }
    }
}
