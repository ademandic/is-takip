<?php

namespace App\Services;

use App\Models\Is;
use App\Models\Musteri;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class IsService
{
    /**
     * Get paginated work orders with search
     */
    public function getPaginatedIsler(?string $search = null, int $perPage = 15)
    {
        $query = Is::query()->with(['musteri', 'user']);

        if ($search) {
            $query->search($search);
        }

        return $query->orderByDesc('created_at')->paginate($perPage);
    }

    /**
     * Generate next work order number
     */
    public function generateNextIsNo(): string
    {
        $sonIs = Is::where('is_no', 'like', 'UTR-%')
            ->orderByDesc('id')
            ->first();

        if ($sonIs && preg_match('/UTR-(\d+)/', $sonIs->is_no, $matches)) {
            $yeniNumara = intval($matches[1]) + 1;
        } else {
            $yeniNumara = 100;
        }

        return 'UTR-' . str_pad($yeniNumara, 2, '0', STR_PAD_LEFT);
    }

    /**
     * Create a new work order
     */
    public function createIs(array $data): Is
    {
        return DB::transaction(function () use ($data) {
            return Is::create([
                'is_no' => $data['is_no'],
                'musteri_id' => $data['musteri_id'],
                'musteri_referans_no' => $data['musteri_referans_no'] ?? null,
                'sistem_id_no' => $data['sistem_id_no'] ?? null,
                'user_id' => Auth::id(),
                'kayit_tarihi' => now(),
            ]);
        });
    }

    /**
     * Update a work order
     */
    public function updateIs(Is $is, array $data): bool
    {
        return DB::transaction(function () use ($is, $data) {
            return $is->update([
                'is_no' => $data['is_no'],
                'musteri_id' => $data['musteri_id'],
                'musteri_referans_no' => $data['musteri_referans_no'] ?? null,
                'sistem_id_no' => $data['sistem_id_no'] ?? null,
            ]);
        });
    }

    /**
     * Delete a work order
     */
    public function deleteIs(Is $is): bool
    {
        return DB::transaction(function () use ($is) {
            return $is->delete();
        });
    }

    /**
     * Get all customers for dropdown
     */
    public function getAllMusteriler()
    {
        return Musteri::orderBy('ad')->get();
    }
}
