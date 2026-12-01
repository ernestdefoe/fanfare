<?php

namespace ErnestDefoe\Fanfare\Tests\integration\api;

use Flarum\Testing\integration\TestCase;
use PHPUnit\Framework\Attributes\Test;

/**
 * Syllabus declared Ernestdefoe\Syllabus\ (lower-case d) before 1.6.2, and from 1.6.3 it also dispatches each
 * event under that old name for listeners written before the rename. This extension listens to the new
 * name only, so it hears each event exactly once.
 */
class NamespaceListenersTest extends TestCase
{
    #[Test]
    public function the_syllabus_events_are_heard_under_the_new_name_only(): void
    {
        $this->extension('ernestdefoe-syllabus', 'ernestdefoe-fanfare');
        $events = $this->app()->getContainer()->make('events');

        $this->assertArrayHasKey('ErnestDefoe\\Syllabus\\Event\\CourseCompleted', $events->getRawListeners());
        $this->assertArrayNotHasKey('Ernestdefoe\\Syllabus\\Event\\CourseCompleted', $events->getRawListeners(), 'only Syllabus\'s own re-dispatch may use the old name');
    }
}
