<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DestroyUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\Comment;
use App\Models\Image;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::with('role')->orderBy('id')->get();

        return UserResource::collection($users)->additional(['meta' => 'Usuaris mostrats correctament']);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $user->load('role')
            ->load(['comments' => function ($query) {
                $query->orderByDesc('created_at');
            }])
            ->load('comments.images');

        return (new UserResource($user))->additional(['meta' => 'Usuari mostrat correctament']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        try {
            // ACTUALITZACIÓ DE LES DADES
            $user->update($request->validated());
            $user->load('role');

            return (new UserResource($user))->additional(['meta' => 'Usuari actualitzat correctament']);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'S\'ha produït un error al tractar les dades',
                'error_details' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DestroyUserRequest $request, User $user)
    {
        try {
            $user->load('role');

            DB::transaction(function () use ($user) {
                $commentIds = Comment::where('user_id', $user->id)->pluck('id');

                if ($commentIds->isNotEmpty()) {
                    Image::whereIn('comment_id', $commentIds)->delete();
                    Comment::where('user_id', $user->id)->delete();
                }

                $user->tokens()->delete();
                DB::table('sessions')->where('user_id', $user->id)->delete();
                $user->delete();
            });

            return (new UserResource($user))->additional(['meta' => 'Usuari eliminat correctament']);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'S\'ha produït un error al tractar les dades',
                'error_details' => $e->getMessage(),
            ], 500);
        }
    }
}
