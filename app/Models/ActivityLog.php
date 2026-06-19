<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $fillable = [
        'actor_id',
        'action',
        'auditable_type',
        'auditable_id',
        'description',
        'changes',
        'ip_address',
    ];

    protected $casts = [
        'changes' => 'array',
    ];

    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public function auditable()
    {
        return $this->morphTo();
    }

    public function getIconAttribute()
    {
        return match ($this->action) {

            'purchase_request_created' => 'file-plus',

            'invoice_uploaded' => 'receipt',

            'po_request_sent' => 'send',

            'po_uploaded' => 'file-check',

            default => 'circle'
        };
    }

    public function getIconColorAttribute(): string
    {
        return match($this->action) {

            'purchase_request_created' =>
                'bg-warning/10 text-yellow-700',

            'invoice_uploaded' =>
                'bg-blue-100 text-blue-700',

            'po_request_sent' =>
                'bg-purple-100 text-purple-700',

            'po_uploaded' =>
                'bg-green-100 text-green-700',

            'completed' =>
                'bg-emerald-100 text-emerald-700',

            default =>
                'bg-gray-100 text-gray-700',
        };
    }
}
