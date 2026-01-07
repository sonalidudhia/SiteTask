<?php

declare(strict_types=1);

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @mixin Builder<self>
 */
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'username',
        'phone_number',
        'is_admin',
        'admin_id',
        'role',
        'observer_can_view_projects',
        'observer_can_edit_tasks',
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
            'observer_can_view_projects' => 'boolean',
            'observer_can_edit_tasks' => 'boolean',
        ];
    }

    /**
     * Get all projects created by this user.
     *
     * @return HasMany<Project>
     */
    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    /**
     * Get all tasks assigned to this user.
     *
     * @return HasMany<Task>
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    /**
     * Get the admin who created this user.
     *
     * @return BelongsTo<User>
     */
    public function createdByAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    /**
     * Get all workers managed by this admin.
     *
     * @return HasMany<User>
     */
    public function workers(): HasMany
    {
        return $this->hasMany(User::class, 'admin_id');
    }

    /**
     * Get only workers (not observers) managed by this admin.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, User>
     */
    public function getWorkersOnly(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->workers()->where('role', 'worker')->get();
    }

    public function isObserver(): bool
    {
        return $this->role === 'observer';
    }

    public function isWorker(): bool
    {
        return $this->role === 'worker' && ! $this->is_admin;
    }

    public function canViewProjects(): bool
    {
        if (! $this->isObserver()) {
            return false;
        }

        return $this->observer_can_view_projects;
    }

    public function canEditTasks(): bool
    {
        if (! $this->isObserver()) {
            return false;
        }

        return $this->observer_can_edit_tasks;
    }
}
