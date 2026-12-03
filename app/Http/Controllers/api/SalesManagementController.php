<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\api\SalesManagementRequest;
use App\Http\Resources\SalesManagementResource;
use App\Models\Company;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

class SalesManagementController extends Controller
{
    public function store(SalesManagementRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $sourceContractUuid = isset($validated['source_contract_uuid'])
            ? strtolower($validated['source_contract_uuid'])
            : null;
        if ($sourceContractUuid !== null && ($response = $this->existingProjectResponse($sourceContractUuid)) !== null) {
            return $response;
        }

        try {
            $project = DB::transaction(fn (): Project => $this->import($validated, $sourceContractUuid), 3);
        } catch (UniqueConstraintViolationException $exception) {
            if ($sourceContractUuid !== null && ($response = $this->existingProjectResponse($sourceContractUuid)) !== null) {
                return $response;
            }

            throw $exception;
        }

        return response()->json([
            'status' => true,
            'message' => 'Project and customers saved successfully.',
            'data' => new SalesManagementResource(
                $project->load(['user', 'users'])
            ),
        ], 201);
    }

    private function existingProjectResponse(string $sourceContractUuid): ?JsonResponse
    {
        $projectId = Project::withTrashed()->where('source_contract_uuid', $sourceContractUuid)->value('id');

        if ($projectId === null) {
            return null;
        }

        return response()->json([
            'status' => true,
            'message' => 'Project already imported.',
            'data' => ['project' => ['id' => $projectId]],
        ], 201);
    }

    private function import(array $validated, ?string $sourceContractUuid): Project
    {
        $company = Company::updateOrCreate(
            ['uuid' => strtolower($validated['company']['uuid'])],
            [
                'name' => $validated['company']['name'],
                'location' => $validated['company']['location'] ?? null,
                'phone' => $validated['company']['phone'] ?? null,
            ]
        );

        $userIds = [];
        $customerRole = Role::firstOrCreate(['name' => 'customer']);

        foreach ($validated['users'] as $index => $userData) {
            $userData['uuid'] = strtolower($userData['uuid']);
            $existingUserByEmail = User::where('email', $userData['email'])->first();

            if ($existingUserByEmail) {
                if ($existingUserByEmail->uuid === null) {
                    $existingUserByEmail->update([
                        'uuid' => $userData['uuid'],
                        'name' => $userData['name'],
                        'phone' => $userData['phone'],
                    ]);
                    $user = $existingUserByEmail;
                } elseif ($existingUserByEmail->uuid === $userData['uuid']) {
                    $existingUserByEmail->update([
                        'name' => $userData['name'],
                        'phone' => $userData['phone'],
                    ]);
                    $user = $existingUserByEmail;
                } else {
                    throw ValidationException::withMessages([
                        "users.{$index}.email" => 'This email is already registered to a different customer.',
                    ]);
                }
            } else {
                $user = User::firstOrNew(['uuid' => $userData['uuid']]);
                $user->fill([
                    'name' => $userData['name'],
                    'email' => $userData['email'],
                    'phone' => $userData['phone'],
                ]);
                if (! $user->exists) {
                    $user->password = Hash::make($userData['phone']);
                }
                $user->save();
            }

            $user->assignRole($customerRole);
            $user->companies()->syncWithoutDetaching($company->id);

            $userIds[] = $user->id;
        }

        $project = Project::create([
            'name' => $validated['project']['name'],
            'company_id' => $company->id,
            'user_id' => $userIds[0],
            'type' => $validated['project']['type'] ?? null,
            'descreption' => $validated['project']['description'],
            'notes' => $validated['project']['notes'] ?? null,
            'status' => 'active',
            'source_contract_uuid' => $sourceContractUuid,
        ]);

        $project->users()->syncWithoutDetaching($userIds);

        return $project;
    }
}
