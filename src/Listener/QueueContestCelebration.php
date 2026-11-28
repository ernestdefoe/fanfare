<?php

namespace ErnestDefoe\Fanfare\Listener;

use ErnestDefoe\Fanfare\Config;
use ErnestDefoe\Fanfare\Contests;
use ErnestDefoe\Fanfare\Job\CelebrateContest;
use ErnestDefoe\Rosette\Event\ContestFinalized;
use Illuminate\Contracts\Queue\Queue;

/**
 * A Rosette contest's places are final (dispatched once per contest): queue
 * the podium and the award winners for their moment. Registered only while
 * Rosette is enabled.
 */
class QueueContestCelebration
{
    public function __construct(protected Config $config, protected Queue $queue)
    {
    }

    public function handle(ContestFinalized $event): void
    {
        if (! $this->config->contests()) {
            return;
        }

        // Read here, while the event's helpers still hold the entries' teams.
        $placed = array_filter($event->placed(), fn (int $place) => $place <= Contests::PODIUM);
        $awards = $event->awards();

        if ($placed || $awards) {
            $this->queue->push(new CelebrateContest((int) $event->contest->id, $placed, $awards));
        }
    }
}
