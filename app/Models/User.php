<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;


#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

   public function rules(): BelongsToMany
    {
        return $this->belongsToMany(Rule::class)
            ->withPivot(['due_date', 'notes'])
            ->withTimestamps()
            ->orderByRaw('rule_user.due_date IS NULL, rule_user.due_date ASC');
    }

    public function compliedRules(): BelongsToMany
    {
        return $this->rules();
    }
    
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->email === 'josh@joshmalik.com';
    }
}