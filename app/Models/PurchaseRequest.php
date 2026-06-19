<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class PurchaseRequest extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $fillable = [
        'request_no',
        'user_id',
        'vendor_id',
        'period',
        'location',
        'description',
        'top',
        'amount',
        'delivery_time',
        'delivery_place',
        'status',
        'email_sent_at',
    ];

    protected $casts = [
        'email_sent_at' => 'datetime',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function activities()
    {
        return $this->morphMany(ActivityLog::class,'auditable')->latest();
    }

    public function uploadToken()
    {
        return $this->hasOne(UploadToken::class);
    }

    public function getAgeDaysAttribute()
    {
        return $this->created_at
            ? $this->created_at->diffInDays(now())
            : 0;
    }

    public function getPeriodFormattedAttribute(): string
    {
        return Carbon::createFromFormat(
            'Y-m',
            $this->period
        )->format('F Y');
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {

            'draft' => [
                'label' => 'Draft',
                'class' => 'bg-gray-100 text-gray-700'
            ],

            'invoice_uploaded' => [
                'label' => 'Invoice Uploaded',
                'class' => 'bg-blue-100 text-blue-700'
            ],

            'email_generated' => [
                'label' => 'Email Generated',
                'class' => 'bg-indigo-100 text-indigo-700'
            ],

            'waiting_po' => [
                'label' => 'Waiting PO',
                'class' => 'bg-yellow-100 text-yellow-700'
            ],

            'po_uploaded' => [
                'label' => 'PO Uploaded',
                'class' => 'bg-green-100 text-green-700'
            ],

            'completed' => [
                'label' => 'Completed',
                'class' => 'bg-emerald-100 text-emerald-700'
            ],

            'cancelled' => [
                'label' => 'Cancelled',
                'class' => 'bg-red-100 text-red-700'
            ],

            default => [
                'label' => ucfirst($this->status),
                'class' => 'bg-gray-100 text-gray-700'
            ]
        };
    }

    public function getAgeAttribute(): string
    {
        if (!$this->created_at) {
            return '-';
        }

        $diff = $this->created_at->diff(now());

        $days = $diff->days;
        $hours = $diff->h;
        $minutes = $diff->i;

        if ($days > 0) {
            return "{$days}D {$minutes}m";
        }

        if ($hours > 0) {
            return "{$hours}h {$minutes}m";
        }

        return "{$minutes}m";
    }
}
