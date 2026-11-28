<?php

namespace ErnestDefoe\Fanfare;

use Carbon\Carbon;
use Flarum\Database\AbstractModel;
use Flarum\User\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Something a member achieved in another extension, celebrated for a few days:
 * a Syllabus course they completed, or a Rosette contest they placed in or won
 * an award in. One row per member and course or contest, ever.
 *
 * @property int $id
 * @property int $user_id
 * @property string $kind
 * @property int $ref_id
 * @property string $title
 * @property string|null $code a course's certificate code; a contest's discussion id
 * @property int|null $place
 * @property list<array{best?: string, label?: string}>|null $awards
 * @property Carbon $created_at
 * @property User|null $user
 */
class Achievement extends AbstractModel
{
    public const COURSE = 'course';

    public const CONTEST = 'contest';

    protected $table = 'fanfare_achievements';

    public $timestamps = false;

    protected $casts = ['created_at' => 'datetime', 'ref_id' => 'integer', 'user_id' => 'integer', 'place' => 'integer', 'awards' => 'array'];

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
