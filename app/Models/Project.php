<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['name', 'type', 'user_id', 'company_id', 'descreption', 'notes', 'status', 'source_contract_uuid'])]
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory, SoftDeletes;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    public function responsibleUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->whereDoesntHave('roles', fn ($query) => $query->whereRaw('LOWER(name) = ?', ['customer']));
    }

    public function customerUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->whereHas('roles', fn ($query) => $query->whereRaw('LOWER(name) = ?', ['customer']));
    }
}
