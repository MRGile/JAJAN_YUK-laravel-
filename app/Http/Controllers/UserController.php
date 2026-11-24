<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.user.user', [
            'tenants' => Tenant::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function data(): JsonResponse
    {
        return response()->json(User::query()->with('tenant:id,name')->orderBy('name')->get());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validatedData($request);
        $data['password'] = Hash::make($data['password']);
        unset($data['password_confirmation']);

        return response()->json(User::create($data)->load('tenant:id,name'), 201);
    }

    public function update(Request $request, User $user): JsonResponse
    {
        $data = $this->validatedData($request, $user);
        if ($user->ownedTenant()->exists() && $data['role'] !== 'owner') {
            throw ValidationException::withMessages([
                'role' => 'Reassign or remove this owner\'s tenant before changing their role.',
            ]);
        }

        if (filled($data['password'] ?? null)) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        unset($data['password_confirmation']);

        $user->update($data);

        return response()->json($user->refresh()->load('tenant:id,name'));
    }

    public function destroy(User $user): JsonResponse
    {
        if ($user->ownedTenant()->exists()) {
            return response()->json([
                'message' => 'Reassign or remove this owner\'s tenant before removing their account.',
            ], 422);
        }

        $user->delete();

        return response()->json(['message' => 'User removed.']);
    }

    private function validatedData(Request $request, ?User $user = null): array
    {
        $creating = $user === null;
        $role = $request->input('role');

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'password' => [$creating ? 'required' : 'nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'owner', 'cashier', 'student'])],
            'gender' => ['required', Rule::in(['male', 'female'])],
            'phone' => ['required', 'string', 'max:30'],
            'tenant_id' => [$role === 'cashier' ? 'required' : 'nullable', 'integer', 'exists:tenants,id'],
            'nisn' => [$role === 'student' ? 'required' : 'nullable', 'string', 'max:30', Rule::unique('users', 'nisn')->ignore($user?->id)],
            'class_name' => [$role === 'student' ? 'required' : 'nullable', 'string', 'max:80'],
            'status' => ['sometimes', Rule::in(['active', 'pending', 'inactive'])],
        ]);
    }
}
