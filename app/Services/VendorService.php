<?php

namespace App\Services;

use App\Models\Vendor;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use App\Services\ActivityLogService;
use Illuminate\Support\Facades\DB;



class VendorService
{
    /**
     * Get all vendors with pagination
     */
    public function getAll(int $perPage = 20): LengthAwarePaginator
    {
        return Vendor::paginate($perPage);
    }

    /**
     * Get all active vendors
     */
    public function getActive(): Collection
    {
        return Vendor::whereNull('deleted_at')->get();
    }

    /**
     * Search vendors by name or email
     */
    public function search(string $query, int $perPage = 20): LengthAwarePaginator
    {
        return Vendor::where('name', 'like', "%{$query}%")
            ->orWhere('contact_email', 'like', "%{$query}%")
            ->orWhere('phone', 'like', "%{$query}%")
            ->paginate($perPage);
    }

    /**
     * Get vendor by ID
     */
    public function getById(int $id): ?Vendor
    {
        return Vendor::find($id);
    }

    /**
     * Create a new vendor
     */
    public function create(array $data): Vendor
    {
        return DB::transaction(function () use ($data) {

            $vendor = Vendor::create($data);

            ActivityLogService::log(
                action: 'vendor_created',
                model: $vendor,
                description: "Vendor {$vendor->vendor_name} created",
                changes: [
                    'after' => $vendor->toArray()
                ]
            );

            return $vendor;
        });
    }
    // public function create(array $data): Vendor
    // {
    //     return Vendor::create($data);
    // }

    /**
     * Update an existing vendor
     */
    public function update(Vendor $vendor, array $data): Vendor
    {
        $vendor->update($data);
        return $vendor->refresh();
    }

    /**
     * Delete a vendor (soft delete)
     */
    public function delete(Vendor $vendor): bool
    {
        return $vendor->delete();
    }

    /**
     * Restore a deleted vendor
     */
    public function restore(Vendor $vendor): bool
    {
        return $vendor->restore();
    }

    /**
     * Permanently delete a vendor
     */
    public function forceDelete(Vendor $vendor): bool
    {
        return $vendor->forceDelete();
    }

    /**
     * Get vendor with related purchase requests and invoices
     */
    public function getWithRelations(Vendor $vendor): Vendor
    {
        return $vendor->load('purchaseRequests', 'invoices');
    }

    /**
     * Count total vendors
     */
    public function count(): int
    {
        return Vendor::count();
    }

    /**
     * Check if vendor email already exists
     */
    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        $query = Vendor::where('contact_email', $email);
        
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        return $query->exists();
    }
}
