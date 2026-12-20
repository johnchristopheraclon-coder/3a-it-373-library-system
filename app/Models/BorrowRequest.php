<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BorrowRequest extends Model
{
    public const LOAN_DAYS = 7;
    public const MAX_ACTIVE = 3;

    protected $fillable = ['user_id', 'book_id', 'status', 'note', 'due_date', 'approved_at', 'returned_at'];

    protected function casts(): array
    {
        return [
            'due_date'    => 'date',
            'approved_at' => 'datetime',
            'returned_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['pending', 'approved']);
    }

    public function isOverdue(): bool
    {
        return $this->status === 'approved'
            && $this->due_date !== null
            && $this->due_date->lt(today());
    }

    public function statusLabel(): string
    {
        if ($this->isOverdue()) {
            return 'Overdue';
        }

        return match ($this->status) {
            'approved' => 'Borrowed',
            default    => ucfirst($this->status),
        };
    }

    public function statusClass(): string
    {
        return $this->isOverdue() ? 'overdue' : $this->status;
    }
}