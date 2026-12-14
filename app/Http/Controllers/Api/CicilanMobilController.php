<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Society;
use App\Models\AvailableMonth;
use App\Models\Brand;
use App\Models\InstalmentApplySociety;
use App\Models\InstalmentApplyStatus;
use App\Models\Instalment;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CicilanMobilController extends Controller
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
            'instalment_id' => ['required', 'integer', 'exists:instalment,id'],
            'month' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string'],
        ]);

        $society = $request->user();

        if (! $society instanceof Society) {
            return response()->json([
                'message' => 'Hanya user biasa yang dapat mengajukan cicilan.',
            ], 403);
        }

        $availableMonth = AvailableMonth::where('instalment_id', $validated['instalment_id'])
            ->where('month', $validated['month'])
            ->first();

        if (! $availableMonth) {
            return response()->json([
                'message' => 'Pilihan bulan tidak tersedia untuk cicilan ini.',
            ], 422);
        }

        // $application = new InstalmentApplySociety();
        // $application->society_id = $society->getKey();
        // $application->instalment_id = $validated['instalment_id'];
        // $application->available_month_id = $availableMonth->getKey();
        // $application->notes = $validated['notes'] ?? null;
        // $application->create();

        $validation = $society->instalment_apply_societies()->create([
            'society_id' => $society->id,
            'instalment_id' => $validated['instalment_id'],
            'available_month' => $validated['month'],
            'notes' => $validated['notes'] ?? "null",
        ]);

        return response()->json([
            'message' => 'Pengajuan cicilan berhasil disimpan.',
            'data' => [
                'instalment_id' => $validation->instalment_id,
                'month' => $validation->available_month,
                'notes' => $validation->notes,
            ],
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function showall(Request $request): JsonResponse
    {   
        if (! $request->user() instanceof Society) {
            return response()->json([
                'message' => 'Hanya user biasa yang dapat melihat data cicilan.',
            ], 403);
        }

        $instalment = Instalment::with(['brand', 'available_month'])->get();
        return response()->json([
            'data' => $instalment,
        ]);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        if (! $request->user() instanceof Society) {
            return response()->json([
                'message' => 'Hanya user biasa yang dapat melihat data cicilan.',
            ], 403);
        }

        $instalment = Instalment::with(['brand', 'available_month'])->findOrFail($id);
        return response()->json([
            'data' => $instalment,
        ]);
    }

    public function showapplications(Request $request, string $id): JsonResponse
    {
        $user = $request->user();

        if (! $user instanceof Society) {
            return response()->json([
                'message' => 'Hanya user biasa yang dapat melihat data cicilan.',
            ], 403);
        }

        $instalment = Instalment::with([
            'brand',
            'instalment_apply_societies','instalment_apply_status',
        ])->findOrFail($id);

        $applications = $instalment->instalment_apply_societies
            ->where('society_id', $user->getKey())
            ->map(function (InstalmentApplySociety $application) use ($instalment) {
                $latestStatus = $application->instalment_apply_status
                    ->sortByDesc('date')
                    ->first();
                $month = (int) $application->available_month;

                return [
                    'month' => (string) $month,
                    'nominal' => $month > 0
                        ? number_format((float) $instalment->price / $month, 0, '.', '')
                        : null,
                    'apply_status' => $latestStatus?->status ?? 'pending',
                    'notes' => $application->notes,
                    'date' => $latestStatus?->date
                        ?? $application->created_at?->toDateString(),
                ];
            })
            ->values();

        return response()->json([
            'instalments' => [[
                'id' => $instalment->id,
                'car' => $instalment->car,
                'brand' => $instalment->brand?->brand,
                'price' => $instalment->price,
                'description' => $instalment->description,
                'applications' => $applications,
            ]],
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'date' => ['required', 'date', 'after_or_equal:today'],
            'status' => ['nullable', 'string', 'in:pending,accepted,rejected'],
        ]);

        $user = $request->user();

        if (! $user instanceof User) {
            return response()->json([
                'message' => 'Hanya user pekerja yang dapat melihat validation.',
            ], 403);
        }

        $applySociety = InstalmentApplySociety::findOrFail($id);

        $availableMonth = AvailableMonth::where('instalment_id', $applySociety->instalment_id)
            ->where('month', $applySociety->available_month)
            ->first();

        if (! $availableMonth) {
            return response()->json([
                'message' => 'Data bulan cicilan tidak ditemukan.',
            ], 422);
        }

        $validation = InstalmentApplyStatus::updateOrCreate([
            'society_id' => $applySociety->society_id,
            'instalment_apply_societies_id' => $applySociety->id,
            'available_month_id' => $availableMonth->id,
            'instalment_id' => $applySociety->instalment_id,
            'date' => $validated['date'],
            'status' => $validated['status'] ?? 'pending',
        ]);

        return response()->json([
            'message' => 'Status pengajuan berhasil diperbarui.',
            'data'    => $validation,
        ]);
    }
    public function instalmentsociety(Request $request): JsonResponse
    {
        $society = $request->user('society');

        if (! $society instanceof Society) {
            return response()->json([
                'message' => 'Login sebagai society diperlukan.',
            ], 401);
        }

        $applications = $society->instalment_apply_societies()
            ->with([
                'instalment.brand',
                'instalment_apply_status' => fn ($query) => $query->orderByDesc('date'),
            ])
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'data' => $applications,
        ]);
    }

    public function showallSociety(Request $request): JsonResponse
    {
        $society = $request->user('society');

        if (! $society instanceof Society) {
            return response()->json([
                'message' => 'Login sebagai society diperlukan.',
            ], 401);
        }

        $instalments = Instalment::with(['brand', 'available_month'])->get();

        return response()->json([
            'data' => $instalments,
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
