<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasCreator;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['version', 'major', 'minor', 'patch', 'summary', 'notes', 'released_at', 'created_by'])]
/**
 * Immutable record of an application release identified by a semantic version.
 * Maps to the `application_versions` database table.
 */
final class ApplicationVersion extends Model
{
    use HasCreator;

    protected $casts = [
        'major' => 'integer',
        'minor' => 'integer',
        'patch' => 'integer',
        'notes' => 'array',
        'released_at' => 'date',
    ];

    /**
     * Order releases newest semantic version first.
     *
     * @param Builder<static> $query
     *
     * @return Builder<static>
     */
    public function scopeNewestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('major')->orderByDesc('minor')->orderByDesc('patch');
    }

    /**
     * The semantic version as a numeric tuple for comparison.
     *
     * @return array{int, int, int}
     */
    public function tuple(): array
    {
        return [$this->major, $this->minor, $this->patch];
    }
}
