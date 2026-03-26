<?php

declare(strict_types=1);

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

// Aula 04.15
// #[ScopedBy([ActiveScope::class])]

/**
 * @property string cpf
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory,
        Notifiable;

    //        SoftDeletes;

    // Aula 04.14 - SoftDeletes

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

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
            'is_admin' => 'boolean',
            'is_available' => 'boolean',
        ];
    }

    // Aula 04.15
    public function scopeIsAdmin(Builder $builder): void
    {
        $builder->where('is_admin', true);
    }

    public function scopeIsClient(Builder $builder): void
    {
        $builder->where('is_admin', false);
    }

    public function scopeType(Builder $builder, string $type): void
    {
        if ($type === 'admin') {
            $builder->where('is_admin', true);
        } else {
            $builder->where('is_admin', false);
        }
    }

    // Aula 04.17
    public function cpf(): Attribute
    {
        return new Attribute(
            get: fn (string $value): string => Str::of($value)->reverse()->value(),
            set: fn (string $value): string => Str::of($value)->replace(['.', ',', '-', '/'], '')->value(),
        );
    }
}
