<?php

namespace Tests\Feature;

use App\Jobs\ModerationNotifierJob;
use App\Models\Moderation;
use App\Models\Role;
use App\Models\User;
use App\Notifications\ModerationNotification;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ModerationScheduleTest extends TestCase
{
    use RefreshDatabase;

    public function test_moderation_notifier_job_and_queue_worker_are_scheduled(): void
    {
        $events = collect(app(Schedule::class)->events());

        $jobEvent = $events->first(
            fn ($event) => str_contains((string) $event->description, ModerationNotifierJob::class)
        );
        $this->assertNotNull($jobEvent);
        $this->assertSame('*/30 * * * *', $jobEvent->expression);

        $workerEvent = $events->first(
            fn ($event) => str_contains((string) $event->command, 'queue:work --stop-when-empty --max-time=50')
        );
        $this->assertNotNull($workerEvent);
        $this->assertSame('* * * * *', $workerEvent->expression);
        $this->assertTrue($workerEvent->withoutOverlapping);
        $this->assertSame(5, $workerEvent->expiresAt);

        $syncEvent = $events->first(
            fn ($event) => str_contains((string) $event->command, 'promotions:sync-featured-progress')
        );
        $this->assertNotNull($syncEvent);
        $this->assertSame('*/30 * * * *', $syncEvent->expression);
    }

    public function test_job_and_notification_configure_retries_and_backoff(): void
    {
        $job = new ModerationNotifierJob;
        $notification = new ModerationNotification('2');

        $this->assertSame(3, $job->tries);
        $this->assertSame([60, 300, 900], $job->backoff);

        $this->assertSame(3, $notification->tries);
        $this->assertSame([60, 300, 900], $notification->backoff);
    }

    public function test_job_notifies_admins_only_when_pending_moderations_exist(): void
    {
        Notification::fake();

        $admin = User::factory()->adminStaff()->create();
        $member = User::factory()->create(['role_id' => null]);

        (new ModerationNotifierJob)->handle();
        Notification::assertNothingSent();

        Moderation::query()->create(['status' => 'pending']);

        (new ModerationNotifierJob)->handle();

        Notification::assertSentTo($admin, ModerationNotification::class);
        Notification::assertNotSentTo($member, ModerationNotification::class);
    }
}
