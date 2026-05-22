<?php

namespace App\Traits;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @mixin Model
 *
 * Explicit @method stubs so Intelephense resolves
 * inherited Eloquent methods inside traits.
 *
 * @method BelongsTo belongsTo(string $related, ?string $foreignKey = null, ?string $ownerKey = null, ?string $relation = null)
 * @method mixed     getAttribute(string $key)
 */
trait HasAuthor
{
    public function authorRelation(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function author(): ?User
    {
        // Explicitly call getResults() instead of using the
        // magic property ($this->authorRelation) so Intelephense
        // can type-check the return value without a P1014 error.
        /** @var User|null $author */
        $author = $this->authorRelation()->getResults();

        return $author;
    }

    public function isAuthoredBy(User $user): bool
    {
        return $this->author()->matches($user);
    }

    public function authoredBy(User $author): static
    {
        $this->authorRelation()->associate($author);

        return $this;
    }
}
