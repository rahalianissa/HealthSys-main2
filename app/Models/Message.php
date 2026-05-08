<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    protected $fillable = [
        'sender_id', 
        'receiver_id', 
        'service_id',
        'subject',
        'message', 
        'priority',
        'status',
        'is_read', 
        'read_at'
    ];

    protected $casts = [
        'read_at' => 'datetime',
    ];

    /**
     * Boot logic for automatic routing
     */
    protected static function booted()
    {
        static::creating(function ($message) {
            // Si un service est spécifié mais pas de destinataire, 
            // on route vers la secrétaire du service
            if ($message->service_id && !$message->receiver_id) {
                $service = Service::find($message->service_id);
                $secretary = $service?->responsibleSecretary();
                if ($secretary) {
                    $message->receiver_id = $secretary->id;
                }
            }
        });
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function markAsRead()
    {
        $this->update(['is_read' => true, 'read_at' => now()]);
    }
}
