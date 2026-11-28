<?php

namespace ErnestDefoe\Fanfare\Job;

use ErnestDefoe\Fanfare\Contests;
use Flarum\Queue\AbstractJob;

/**
 * Records a finalized Rosette contest's winners, off the request that
 * finalized it (Rosette can finalize for whoever opens the contest first).
 */
class CelebrateContest extends AbstractJob
{
    /**
     * @param array<int, int> $placed user id => best place
     * @param array<int, list<int>> $awards user id => award ids
     */
    public function __construct(public int $contestId, public array $placed, public array $awards)
    {
    }

    public function handle(Contests $contests): void
    {
        $contests->record($this->contestId, $this->placed, $this->awards);
    }
}
