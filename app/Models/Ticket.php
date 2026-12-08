<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    public const CATEGORIES = ['Hardware', 'Software', 'Jaringan', 'Akun & Akses', 'Printer'];
    public const PRIORITIES = ['low' => 'Rendah', 'normal' => 'Normal', 'high' => 'Tinggi', 'urgent' => 'Darurat'];
    public const STATUSES = ['open' => 'Baru', 'in_progress' => 'Ditangani', 'waiting' => 'Menunggu user', 'resolved' => 'Selesai'];
    /** Target response window per priority, in hours (SLA). */
    public const SLA_HOURS = ['urgent' => 4, 'high' => 8, 'normal' => 24, 'low' => 72];

    protected $fillable = ['code', 'user_id', 'agent_id', 'subject', 'category', 'priority', 'status', 'location', 'description', 'due_at', 'resolved_at'];

    protected function casts(): array
    {
        return ['due_at' => 'datetime', 'resolved_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::creating(function (Ticket $t) {
            $t->code ??= 'TMP-'.uniqid();
            $t->due_at ??= now()->addHours(self::SLA_HOURS[$t->priority] ?? 24);
        });
        static::created(fn (Ticket $t) => $t->updateQuietly(['code' => 'TD-'.str_pad($t->id, 4, '0', STR_PAD_LEFT)]));
        static::saving(function (Ticket $t) {
            if ($t->isDirty('status')) {
                $t->resolved_at = $t->status === 'resolved' ? now() : null;
            }
        });
    }

    public function user() { return $this->belongsTo(User::class); }
    public function agent() { return $this->belongsTo(User::class, 'agent_id'); }
    public function replies() { return $this->hasMany(TicketReply::class)->oldest(); }

    public function isOverdue(): bool { return $this->status !== 'resolved' && $this->due_at->isPast(); }
    public function statusLabel(): string { return self::STATUSES[$this->status]; }
    public function priorityLabel(): string { return self::PRIORITIES[$this->priority]; }

    public function statusTone(): string
    {
        return ['open' => 'brand', 'in_progress' => 'warn', 'waiting' => 'neutral', 'resolved' => 'ok'][$this->status];
    }

    public function priorityTone(): string
    {
        return ['low' => 'neutral', 'normal' => 'neutral', 'high' => 'warn', 'urgent' => 'danger'][$this->priority];
    }
}
