<?php

namespace ErnestDefoe\Fanfare\Tests\integration\api;

use Carbon\Carbon;
use ErnestDefoe\Fanfare\Config;
use ErnestDefoe\Fanfare\Occasions;
use ErnestDefoe\Rosette\Contest;
use ErnestDefoe\Rosette\Event\ContestFinalized;
use Flarum\Settings\SettingsRepositoryInterface;
use Flarum\Testing\integration\RetrievesAuthorizedUsers;
use Flarum\Testing\integration\TestCase;
use Flarum\User\User;
use Illuminate\Contracts\Events\Dispatcher;
use PHPUnit\Framework\Attributes\Test;

/**
 * Fanfare beside Rosette: a finalized contest's podium (1st to 3rd) and award
 * winners get their moment, other members a line with Congratulate, and only
 * for contests guests can see.
 *
 * Members: 3 ana (1st), 4 ben (2nd), 5 cleo (3rd), 6 dev (4th, the Fun award), 7 eve (5th).
 */
class ContestsTest extends TestCase
{
    use RetrievesAuthorizedUsers;

    protected function setUp(): void
    {
        parent::setUp();
        $this->extension('ernestdefoe-rosette', 'ernestdefoe-fanfare');

        $users = [$this->normalUser()];
        foreach ([3 => 'ana', 4 => 'ben', 5 => 'cleo', 6 => 'dev', 7 => 'eve'] as $id => $name) {
            $users[] = ['id' => $id, 'username' => $name, 'email' => "$name@machine.local", 'is_email_confirmed' => 1, 'joined_at' => '2020-01-01'];
        }

        $now = Carbon::now();
        $this->prepareDatabase([
            User::class => $users,
            'group_user' => array_map(fn ($id) => ['user_id' => $id, 'group_id' => 3], [3, 4, 5, 6, 7]),
            'discussions' => [
                ['id' => 1, 'slug' => 'winter-jam', 'title' => 'Winter Jam', 'user_id' => 1, 'created_at' => $now, 'first_post_id' => 1, 'comment_count' => 1, 'is_private' => 0],
                ['id' => 2, 'slug' => 'staff-bake-off', 'title' => 'Staff Bake-off', 'user_id' => 1, 'created_at' => $now, 'first_post_id' => 2, 'comment_count' => 1, 'is_private' => 1],
            ],
            'posts' => [
                ['id' => 1, 'discussion_id' => 1, 'number' => 1, 'user_id' => 1, 'type' => 'comment', 'content' => '<t><p>Rules</p></t>', 'created_at' => $now],
                ['id' => 2, 'discussion_id' => 2, 'number' => 1, 'user_id' => 1, 'type' => 'comment', 'content' => '<t><p>Rules</p></t>', 'created_at' => $now, 'is_private' => 1],
            ],
        ]);
        $this->setting(Config::OCCASIONS, json_encode(array_map(fn () => ['on' => false], Occasions::CATALOGUE)));
    }

    /** A contest on a discussion, judged: five entries placed 1 to 5, dev's with the Fun award. */
    protected function finalize(int $discussion): int
    {
        $db = $this->database();
        $now = Carbon::now();
        $id = (int) $db->table('rosette_contests')->insertGetId([
            'discussion_id' => $discussion, 'user_id' => 1, 'kind' => 'jam', 'published_at' => $now->copy()->subWeek(),
            'opens_at' => $now->copy()->subWeek(), 'submissions_close_at' => $now->copy()->subDays(5), 'judging_close_at' => $now->copy()->subDay(),
            'results_at' => $now, 'final_at' => $now, 'created_at' => $now, 'updated_at' => $now,
        ]);
        $criterion = (int) $db->table('rosette_criteria')->insertGetId(['contest_id' => $id, 'name' => 'Fun', 'weight' => 100]);

        foreach ([3 => 1, 4 => 2, 5 => 3, 6 => 4, 7 => 5] as $user => $place) {
            $entry = (int) $db->table('rosette_entries')->insertGetId([
                'contest_id' => $id, 'user_id' => $user, 'type' => 'link', 'title' => "Game $user", 'approved_at' => $now, 'placement' => $place,
                'created_at' => $now, 'updated_at' => $now,
            ]);
            if ($user === 6) {
                $db->table('rosette_awards')->insert(['contest_id' => $id, 'entry_id' => $entry, 'criterion_id' => $criterion, 'created_at' => $now]);
            }
        }

        $this->app()->getContainer()->make(Dispatcher::class)->dispatch(new ContestFinalized(Contest::query()->findOrFail($id)));

        return $id;
    }

    /** The fanfare payload of the forum page, or null. */
    protected function payload(?int $as, array $query = []): ?array
    {
        $html = $this->send($this->request('GET', '/', $as ? ['authenticatedAs' => $as] : [])->withQueryParams($query))->getBody()->getContents();
        if (($at = strpos($html, '"fanfare":{')) === false) {
            return null;
        }

        // The object starting there, by its braces outside strings.
        $start = $at + strlen('"fanfare":');
        for ($i = $start, $depth = 0, $in = false; $i < strlen($html); $i++) {
            $c = $html[$i];
            if ($in) {
                if ($c === '\\') {
                    $i++;
                } elseif ($c === '"') {
                    $in = false;
                }
            } elseif ($c === '"') {
                $in = true;
            } elseif ($c === '{') {
                $depth++;
            } elseif ($c === '}' && --$depth === 0) {
                return json_decode(substr($html, $start, $i - $start + 1), true);
            }
        }

        return null;
    }

    protected function set(string $key, mixed $value): void
    {
        $this->app()->getContainer()->make(SettingsRepositoryInterface::class)->set($key, $value);
    }

    #[Test]
    public function a_finalized_contest_celebrates_its_podium_and_award_winners_once()
    {
        $this->finalize(1);
        $this->app()->getContainer()->make(Dispatcher::class)->dispatch(new ContestFinalized(Contest::query()->firstOrFail()));

        $rows = $this->database()->table('fanfare_achievements')->where('kind', 'contest')->orderBy('user_id')->get(['user_id', 'place', 'awards', 'title'])->map(fn ($r) => (array) $r)->all();
        $this->assertEquals([
            ['user_id' => 3, 'place' => 1, 'awards' => null, 'title' => 'Winter Jam'],
            ['user_id' => 4, 'place' => 2, 'awards' => null, 'title' => 'Winter Jam'],
            ['user_id' => 5, 'place' => 3, 'awards' => null, 'title' => 'Winter Jam'],
            ['user_id' => 6, 'place' => null, 'awards' => '[{"best":"Fun"}]', 'title' => 'Winter Jam'],
        ], $rows, '1st to 3rd and the award winner, once; 5th place is not celebrated');

        $ana = $this->payload(3);
        $this->assertSame(['title' => 'Winter Jam', 'place' => 1, 'awards' => []], array_intersect_key($ana['myContests'][0], array_flip(['title', 'place', 'awards'])));
        $this->assertStringEndsWith('/d/1', $ana['myContests'][0]['url']);
        $this->assertSame([4, 5, 6], array_column($ana['contests']['list'], 'user'), 'the others, best place first; not herself');

        $this->assertSame([['best' => 'Fun']], $this->payload(6)['myContests'][0]['awards']);
        $this->assertArrayNotHasKey('myContests', $this->payload(7));
        $this->assertNull($this->payload(null)['contests'] ?? null, 'guests need See today\'s birthdays');
    }

    #[Test]
    public function a_contest_guests_cannot_see_is_not_celebrated()
    {
        $this->finalize(2);

        $this->assertSame(0, $this->database()->table('fanfare_achievements')->count());
        $this->assertArrayNotHasKey('myContests', $this->payload(3) ?? []);
    }

    #[Test]
    public function a_contest_made_private_later_is_no_longer_shown()
    {
        $this->finalize(1);
        $this->database()->table('discussions')->where('id', 1)->update(['is_private' => 1]);

        $this->assertNull($this->payload(2)['contests'] ?? null);
        $this->assertArrayNotHasKey('myContests', $this->payload(3) ?? []);
    }

    #[Test]
    public function congratulating_a_win_once_notifies_and_twice_does_not()
    {
        $this->finalize(1);
        $id = (int) $this->database()->table('fanfare_achievements')->where('user_id', 3)->value('id');
        $wish = fn (int $as, int $to, int $ref) => $this->send($this->request('POST', '/api/fanfare-wishes', ['authenticatedAs' => $as, 'json' => ['data' => ['type' => 'fanfare-wishes', 'attributes' => ['userId' => $to, 'kind' => 'contest', 'achievementId' => $ref]]]]));

        $this->assertSame(201, $wish(2, 3, $id)->getStatusCode());
        $this->assertSame(201, $wish(2, 3, $id)->getStatusCode(), 'a second congratulation answers like the first');
        $this->assertSame(422, $wish(2, 4, $id)->getStatusCode(), 'someone else\'s win');
        $this->assertSame(422, $wish(3, 3, $id)->getStatusCode(), 'your own');

        $this->assertSame(1, $this->database()->table('notifications')->where('type', 'fanfareWish')->where('user_id', 3)->count());
        $alert = $this->database()->table('notifications')->where('type', 'fanfareWish')->where('user_id', 3)->first();
        $this->assertSame(['contest', 'Winter Jam'], [json_decode($alert->data, true)['kind'], json_decode($alert->data, true)['title']]);
        $this->assertContains('contest:'.$id, $this->payload(2)['wished']);
    }

    #[Test]
    public function turned_off_nothing_is_recorded_or_shown()
    {
        $this->app();
        $this->set(Config::CONTESTS, false);
        $this->finalize(1);

        $this->assertSame(0, $this->database()->table('fanfare_achievements')->count());
    }

    #[Test]
    public function an_admin_previews_a_contest_win()
    {
        $this->assertSame([['id' => 0, 'title' => '', 'place' => 1, 'awards' => [], 'url' => null]], array_map(fn ($c) => array_diff_key($c, ['at' => 1]), $this->payload(1, ['fanfare' => 'contest'])['myContests']));
    }
}
