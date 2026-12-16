<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Rule extends Model
{
    protected $fillable = [
        'rule_number',
        'title',
        'body',
        'field_note',
        'field_note_label',
        'department',
        'photo_path',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    protected function policyCode(): Attribute
    {
        return Attribute::make(
            get: fn () => 'POLICY #' . str_pad((string) $this->rule_number, 3, '0', STR_PAD_LEFT),
        );
    }

    public function compliers(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function isCompliedBy(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        return $this->compliers()->where('user_id', $user->id)->exists();
    }
}