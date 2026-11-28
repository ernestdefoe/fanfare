<?php

namespace ErnestDefoe\Fanfare;

use Carbon\Carbon;
use ErnestDefoe\Rosette\Award;
use ErnestDefoe\Rosette\Contest;
use ErnestDefoe\Rosette\Criterion;
use Flarum\Discussion\Discussion;
use Flarum\Http\UrlGenerator;
use Flarum\User\Guest;
use Flarum\User\User;
use Illuminate\Contracts\Cache\Repository;

/**
 * Rosette contest winners, celebrated for a few days: everyone who placed 1st
 * to 3rd, or won a category award, gets the big moment; everyone else a line
 * in Today's birthdays with a Congratulate button.
 *
 * Only contests guests can see are celebrated, and each viewer is shown only
 * the contests they can still open. The last few days' winners are one cached
 * list (forgotten when a contest is recorded). Rosette's classes are only
 * touched while Rosette is enabled.
 */
class Contests
{
    public const DAYS = Courses::DAYS;

    /** The places celebrated: the podium. */
    public const PODIUM = 3;

    public const LIST = 24;

    protected const CACHE = 'ernestdefoe-fanfare.contests';

    public function __construct(
        protected Config $config,
        protected People $people,
        protected Repository $cache,
        protected UrlGenerator $url,
    ) {
    }

    /**
     * Record a finalized contest's podium and award winners, once per member
     * and contest. Skipped when guests can't see the contest's discussion.
     *
     * @param array<int, int> $placed user id => best place
     * @param array<int, list<int>> $awards user id => award ids
     */
    public function record(int $contestId, array $placed, array $awards): int
    {
        $contest = Contest::query()->find($contestId);
        $discussion = $contest ? Discussion::query()->whereVisibleTo(new Guest())->find($contest->discussion_id) : null;
        if (! $discussion) {
            return 0;
        }

        $placed = array_filter($placed, fn ($place) => $place >= 1 && $place <= self::PODIUM);
        $names = $this->awardNames(array_merge([], ...array_values($awards)));
        $rows = [];
        $now = Carbon::now();

        foreach (array_unique([...array_keys($placed), ...array_keys($awards)]) as $userId) {
            $won = array_values(array_filter(array_map(fn ($id) => $names[$id] ?? null, $awards[$userId] ?? [])));
            if (! isset($placed[$userId]) && ! $won) {
                continue;
            }

            $rows[] = [
                'user_id' => (int) $userId,
                'kind' => Achievement::CONTEST,
                'ref_id' => $contestId,
                'title' => mb_substr((string) $discussion->title, 0, 200),
                'code' => (string) $discussion->id,
                'place' => $placed[$userId] ?? null,
                'awards' => $won ? json_encode($won) : null,
                'created_at' => $now,
            ];
        }

        // Members deleted since the results were written are left out.
        $users = User::query()->whereIn('id', array_column($rows, 'user_id'))->pluck('id')->all();
        $rows = array_values(array_filter($rows, fn (array $r) => in_array($r['user_id'], array_map('intval', $users), true)));

        if ($rows) {
            Achievement::query()->insertOrIgnore($rows);
            $this->forget();
        }

        return count($rows);
    }

    /**
     * What each award is called: a category award by its criterion ("Fun"), an
     * honorable mention by its label.
     *
     * @param list<int> $ids
     * @return array<int, array{best?: string, label?: string}>
     */
    protected function awardNames(array $ids): array
    {
        if (! $ids) {
            return [];
        }

        $awards = Award::query()->whereIn('id', array_unique($ids))->get(['id', 'criterion_id', 'label']);
        $criteria = Criterion::query()->whereIn('id', $awards->pluck('criterion_id')->filter()->unique()->all())->pluck('name', 'id');
        $out = [];

        foreach ($awards as $award) {
            if ($award->criterion_id !== null && isset($criteria[$award->criterion_id])) {
                $out[$award->id] = ['best' => mb_substr((string) $criteria[$award->criterion_id], 0, 60)];
            } elseif ($award->label) {
                $out[$award->id] = ['label' => mb_substr((string) $award->label, 0, 60)];
            }
        }

        return $out;
    }

    public function forget(): void
    {
        $this->cache->forget(self::CACHE);
    }

    /**
     * The actor's own contest wins of the last few days, newest first.
     *
     * @return list<array{id: int, title: string, place: ?int, awards: list<array<string, string>>, url: string, at: string}>
     */
    public function mine(User $actor): array
    {
        if ($actor->isGuest() || ! $this->config->contests()) {
            return [];
        }

        $rows = array_values(array_filter($this->recent(), fn (array $r) => $r['user'] === $actor->id));

        return array_map(fn (array $r) => $this->present($r), $this->visible($rows, $actor));
    }

    /**
     * Who won lately, as the viewer may see it: members in good standing, in
     * contests the viewer can open. The viewer's own are left out.
     *
     * @return array{list: list<array<string, mixed>>, more: int, users: array<int, array<string, mixed>>}|null
     */
    public function forViewer(User $viewer): ?array
    {
        if (! $this->config->contests()) {
            return null;
        }

        $rows = $this->visible(array_values(array_filter($this->recent(), fn (array $r) => $r['user'] !== $viewer->id)), $viewer);
        if (! $rows) {
            return null;
        }

        $shown = array_slice($rows, 0, self::LIST);
        $users = [];
        foreach ($shown as $r) {
            $users[$r['user']] = $r['profile'];
        }

        return [
            'list' => array_map(fn (array $r) => ['user' => $r['user']] + $this->present($r), $shown),
            'more' => count($rows) - count($shown),
            'users' => $users,
        ];
    }

    /** A win the actor may congratulate: recent, by a listable member, in a contest the actor can see. */
    public function congratulable(User $actor, User $to, int $achievementId): ?Achievement
    {
        foreach ($this->forViewer($actor)['list'] ?? [] as $row) {
            if ($row['id'] === $achievementId && $row['user'] === $to->id) {
                return Achievement::query()->find($achievementId);
            }
        }

        return null;
    }

    /**
     * The rows whose contest the viewer can still open: one query, only when there are rows.
     *
     * @param list<array<string, mixed>> $rows
     * @return list<array<string, mixed>>
     */
    protected function visible(array $rows, User $viewer): array
    {
        if (! $rows) {
            return [];
        }

        $open = Discussion::query()->whereVisibleTo($viewer)->whereIn('id', array_unique(array_column($rows, 'discussion')))
            ->pluck('id')->map(fn ($id) => (int) $id)->all();

        return array_values(array_filter($rows, fn (array $r) => in_array($r['discussion'], $open, true)));
    }

    /**
     * The last few days' winners who are listable members, best place first
     * within a contest, newest contest first. Cached until the next one.
     *
     * @return list<array<string, mixed>>
     */
    protected function recent(): array
    {
        return $this->cache->remember(self::CACHE, 900, function () {
            $rows = Achievement::query()
                ->where('kind', Achievement::CONTEST)
                ->where('created_at', '>=', Carbon::now()->subDays(self::DAYS))
                ->whereIn('user_id', $this->people->listable(User::query())->select('users.id'))
                ->with('user')
                ->orderByDesc('created_at')
                ->limit(Courses::KEEP)
                ->get()
                // Within a contest: 1st, 2nd, 3rd, then award winners.
                ->sortBy(fn (Achievement $a) => [-$a->created_at->getTimestamp(), -$a->ref_id, $a->place ?? 99, $a->id])
                ->values();

            $profiles = $this->people->profiles($rows->pluck('user')->filter()->unique('id')->values()->all());
            $out = [];

            foreach ($rows as $a) {
                if (! $a->user) {
                    continue;
                }

                $out[] = [
                    'id' => $a->id,
                    'user' => $a->user_id,
                    'contest' => $a->ref_id,
                    'discussion' => (int) $a->code,
                    'title' => $a->title,
                    'place' => $a->place,
                    'awards' => $a->awards ?? [],
                    'at' => $a->created_at->toIso8601String(),
                    'profile' => $profiles[$a->user_id],
                ];
            }

            return $out;
        });
    }

    /** @param array<string, mixed> $row */
    protected function present(array $row): array
    {
        return [
            'id' => $row['id'],
            'title' => $row['title'],
            'place' => $row['place'],
            'awards' => $row['awards'],
            'url' => $this->url->to('forum')->route('discussion', ['id' => $row['discussion']]),
            'at' => $row['at'],
        ];
    }
}
