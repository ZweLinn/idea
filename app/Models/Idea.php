<?php

namespace App\Models;

use App\IdeaStatus;
use Database\Factories\IdeaFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Idea extends Model
{
    /** @use HasFactory<IdeaFactory> */
    use HasFactory;

    protected $casts = [
        'links' => AsArrayObject::class,
        'status' => IdeaStatus::class,
    ];

    protected $attributes = [
        'status' => 'pending',
        'links' => '[]',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function steps(): HasMany
    {
        return $this->hasMany(Step::class);
    }

    /**
     * Get idea counts keyed by status, including "all" and zero-filled statuses.
     *
     * @param  Builder<Idea>  $query
     * @return array<string, int>
     */
    public function scopeStatusCounts(Builder $query): array
    {
        $counts = $query
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $statusCounts = ['all' => $counts->sum()];

        foreach (IdeaStatus::cases() as $case) {
            $statusCounts[$case->value] = (int) ($counts[$case->value] ?? 0);
        }

        return $statusCounts;
    }
}
