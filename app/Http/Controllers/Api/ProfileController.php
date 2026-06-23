<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(string $user): JsonResponse
    {
        return response()->json($this->payload(User::with(['unitKerja', 'role'])->findOrFail($user)));
    }

    public function update(Request $request, string $user): JsonResponse
    {
        $model = User::findOrFail($user);
        $model->update([
            'email' => $request->input('email', $model->email),
            'name' => $request->input('name', $model->name),
            'phone' => $request->input('phone', $model->phone),
            'facebook' => $request->input('facebook', $model->facebook),
            'twitter' => $request->input('twitter', $model->twitter),
            'instagram' => $request->input('instagram', $model->instagram),
            'youtube' => $request->input('youtube', $model->youtube),
            'image' => $request->input('image', $model->image),
        ]);

        return response()->json($this->payload($model->refresh()));
    }

    private function payload(User $user): array
    {
        return [
            'id' => (string) $user->id_users,
            'myunilaIdPengguna' => $user->myunila_id_pengguna,
            'ssoId' => $user->sso_id,
            'email' => $user->email,
            'name' => $user->name,
            'phone' => $user->phone,
            'facebook' => $user->facebook,
            'twitter' => $user->twitter,
            'instagram' => $user->instagram,
            'youtube' => $user->youtube,
            'image' => $user->image,
            'unitKerja' => $user->unitKerja,
            'role' => $user->role,
        ];
    }
}
