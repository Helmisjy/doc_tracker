<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\PurchaseRequest;
use App\Models\Invoice;

class Vendor extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'vendor_code',
        'slug',
        'tax_id',
        'contact_name',
        'contact_email',
        'phone',
        'address',
        'website',
        'payment_term_id',
        'is_recurring',
        'status',
        'created_by',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'is_recurring' => 'boolean',
    ];

    /**
     * Get the purchase requests for this vendor.
     */
    public function purchaseRequests()
    {
        return $this->hasMany(PurchaseRequest::class);
    }

    /**
     * Get the invoices for this vendor.
     */
    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    /**
     * Get the user who created this vendor.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Activity Log Relationship
    public function activities()
    {
        return $this->morphMany(
            ActivityLog::class,
            'auditable'
        );
    }
}
