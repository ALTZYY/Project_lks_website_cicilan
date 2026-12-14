<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Society;
use App\Models\User;
use App\Models\Validation;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ValidationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'job' => 'required|string',
            'job_description' => 'required|string',
            'income' => 'required|integer|min:0',
            'reason_accepted' => 'nullable|string',
        ]);

        $society = $request->user();

        if (! $society instanceof Society) {
            return response()->json([
                'message' => 'Hanya user society yang dapat mengirim validation.',
            ], 403);
        }

        $validation = $society->validations()->create([
            'society_id' => $society->id,
            'job' => $validated['job'],
            'job_description' => $validated['job_description'],
            'income' => $validated['income'],
            'reason_accepted' => $validated['reason_accepted'] ?? "null",
        ]);

        return response()->json([
            'message' => 'Validation berhasil disimpan.',
            'data' => $validation,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $id): JsonResponse
    {
        $user = $request->user();

        if (! $user instanceof User) {
            return response()->json([
                'message' => 'Hanya user pekerja yang dapat melihat validation.',
            ], 403);
        }

        $validator = $user->validators()
            ->where('role', 'validator')
            ->first();

        if (! $validator) {
            return response()->json([
                'message' => 'Pekerja yang login tidak memiliki data validator.',
            ], 403);
        }
  
        $validation = Validation::with('societies')->findOrFail($id);
        return response()->json([
            'data' => $validation,
        ]);
    }

    public function showall(): JsonResponse
    {
        $validations = Validation::with('societies')->get();

        return response()->json([
            'data' => $validations,
        ]);
    }

    public function societyIndex(Request $request): JsonResponse
    {
        $society = $request->user('society');

        if (! $society instanceof Society) {
            return response()->json([
                'message' => 'Login sebagai society diperlukan.',
            ], 401);
        }

        return response()->json([
            'data' => $society->validations()
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['nullable', 'string', 'in:pending,accepted,rejected'],
            'validator_note' => ['nullable', 'string', 'max:255'],
        ]);

        $user = $request->user();

        if (! $user instanceof User) {
            return response()->json([
                'message' => 'Hanya user pekerja yang dapat mengubah validation.',
            ], 403);
        }

        $validator = $user->validators()
            ->where('role', 'validator')
            ->first();

        if (! $validator) {
            return response()->json([
                'message' => 'Pekerja yang login tidak memiliki data validator.',
            ], 403);
        }

        $validation = Validation::findOrFail($id);
        $validation->update([
            'validator_id' => $validator->id,
            'status' => $validated['status'] ?? $validation->status,
            'validator_notes' => $validated['validator_note'] ?? $validation->validator_note,
        ]);

        return response()->json([
            'message' => 'Validation berhasil diperbarui.',
            'data' => $validation,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
