<?php

declare(strict_types=1);

namespace Tests\Unit\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use ReflectionMethod;
use Tests\TestCase;

class KernelScheduleTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function schedule_message_command_has_proper_configuration(): void
    {
        $schedule = app(Schedule::class);
        $events = $schedule->events();

        $scheduleMessage = collect($events)->first(fn ($event): bool => str_contains((string) $event->command, 'schedule:message'));

        $this->assertNotNull($scheduleMessage, 'schedule:message command not found in schedule');
        $this->assertTrue($scheduleMessage->withoutOverlapping);
        $this->assertTrue($scheduleMessage->onOneServer);
        $this->assertNotNull($scheduleMessage->output);
    }

    /** @test */
    public function tasks_notify_command_has_proper_configuration(): void
    {
        $schedule = app(Schedule::class);
        $events = $schedule->events();

        $tasksNotify = collect($events)->first(fn ($event): bool => str_contains((string) $event->command, 'tasks:notify'));

        $this->assertNotNull($tasksNotify, 'tasks:notify command not found in schedule');
        $this->assertTrue($tasksNotify->withoutOverlapping);
        $this->assertTrue($tasksNotify->onOneServer);
        $this->assertNotNull($tasksNotify->output);
    }

    /** @test */
    public function remove_abandon_command_has_proper_configuration(): void
    {
        $schedule = app(Schedule::class);
        $events = $schedule->events();

        $removeAbandon = collect($events)->first(fn ($event): bool => str_contains((string) $event->command, 'remove:abandon'));

        $this->assertNotNull($removeAbandon, 'remove:abandon command not found in schedule');
        $this->assertTrue($removeAbandon->withoutOverlapping);
        $this->assertTrue($removeAbandon->onOneServer);
    }

    /** @test */
    public function queue_prune_batches_command_has_proper_configuration(): void
    {
        $schedule = app(Schedule::class);
        $events = $schedule->events();

        $queuePruneBatches = collect($events)->first(fn ($event): bool => str_contains((string) $event->command, 'queue:prune-batches'));

        $this->assertNotNull($queuePruneBatches, 'queue:prune-batches command not found in schedule');
        $this->assertTrue($queuePruneBatches->withoutOverlapping);
        $this->assertTrue($queuePruneBatches->onOneServer);
    }

    /** @test */
    public function queue_prune_failed_command_has_proper_configuration(): void
    {
        $schedule = app(Schedule::class);
        $events = $schedule->events();

        $queuePruneFailed = collect($events)->first(fn ($event): bool => str_contains((string) $event->command, 'queue:prune-failed'));

        $this->assertNotNull($queuePruneFailed, 'queue:prune-failed command not found in schedule');
        $this->assertTrue($queuePruneFailed->withoutOverlapping);
        $this->assertTrue($queuePruneFailed->onOneServer);
        $this->assertStringContainsString('--hours=720', $queuePruneFailed->command);
    }

    /** @test */
    public function backup_clean_command_is_not_scheduled(): void
    {
        $schedule = app(Schedule::class);
        $events = $schedule->events();

        $backupClean = collect($events)->first(fn ($event): bool => str_contains((string) $event->command, 'backup:clean'));

        $this->assertNull($backupClean, 'backup:clean command must remain disabled in schedule');
    }

    /** @test */
    public function backup_run_command_is_not_scheduled(): void
    {
        $schedule = app(Schedule::class);
        $events = $schedule->events();

        $backupRun = collect($events)->first(fn ($event): bool => str_contains((string) $event->command, 'backup:run'));

        $this->assertNull($backupRun, 'backup:run command must remain disabled in schedule');
    }

    /** @test */
    public function telescope_prune_command_has_proper_configuration(): void
    {
        $schedule = app(Schedule::class);
        $events = $schedule->events();

        $telescopePrune = collect($events)->first(fn ($event): bool => str_contains((string) $event->command, 'telescope:prune'));

        $this->assertNotNull($telescopePrune, 'telescope:prune command not found in schedule');
        $this->assertTrue($telescopePrune->withoutOverlapping);
        $this->assertTrue($telescopePrune->onOneServer);
    }

    /** @test */
    public function user_profile_delete_command_has_proper_configuration(): void
    {
        $schedule = app(Schedule::class);
        $events = $schedule->events();

        $userProfileDelete = collect($events)->first(fn ($event): bool => str_contains((string) $event->command, 'user:profile-delete'));

        $this->assertNotNull($userProfileDelete, 'user:profile-delete command not found in schedule');
        $this->assertTrue($userProfileDelete->withoutOverlapping);
        $this->assertTrue($userProfileDelete->onOneServer);
    }

    /** @test */
    public function projects_recalculate_health_command_has_proper_configuration(): void
    {
        $schedule = app(Schedule::class);
        $events = $schedule->events();

        $recalculateHealth = collect($events)->first(fn ($event): bool => str_contains((string) $event->command, 'projects:recalculate-health'));

        $this->assertNotNull($recalculateHealth, 'projects:recalculate-health command not found in schedule');
        $this->assertTrue($recalculateHealth->withoutOverlapping);
        $this->assertTrue($recalculateHealth->onOneServer);
    }

    /** @test */
    public function recover_pending_webhooks_command_has_proper_configuration(): void
    {
        $schedule = app(Schedule::class);
        $events = $schedule->events();

        $recoverPending = collect($events)->first(fn ($event): bool => str_contains((string) $event->command, 'webhooks:recover-pending'));

        $this->assertNotNull($recoverPending, 'webhooks:recover-pending command not found in schedule');
        $this->assertTrue($recoverPending->withoutOverlapping);
        $this->assertTrue($recoverPending->onOneServer);
        $this->assertNotNull($recoverPending->output);
    }

    /** @test */
    public function recover_ambiguous_zoom_meetings_command_has_proper_configuration(): void
    {
        $schedule = app(Schedule::class);
        $events = $schedule->events();

        $recoverAmbiguous = collect($events)->first(fn ($event): bool => str_contains((string) $event->command, 'meetings:recover-ambiguous'));

        $this->assertNotNull($recoverAmbiguous, 'meetings:recover-ambiguous command not found in schedule');
        $this->assertTrue($recoverAmbiguous->withoutOverlapping);
        $this->assertTrue($recoverAmbiguous->onOneServer);
        $this->assertTrue($recoverAmbiguous->runInBackground);
        $this->assertNotNull($recoverAmbiguous->output);
    }

    /** @test */
    public function recover_pending_zoom_operations_command_has_proper_configuration(): void
    {
        $schedule = app(Schedule::class);
        $events = $schedule->events();

        $recoverPending = collect($events)->first(fn ($event): bool => str_contains((string) $event->command, 'meetings:recover-pending'));

        $this->assertNotNull($recoverPending, 'meetings:recover-pending command not found in schedule');
        $this->assertTrue($recoverPending->withoutOverlapping);
        $this->assertTrue($recoverPending->onOneServer);
        $this->assertTrue($recoverPending->runInBackground);
        $this->assertNotNull($recoverPending->output);
    }

    /** @test */
    public function recover_subscription_operations_command_has_proper_configuration(): void
    {
        $schedule = app(Schedule::class);
        $events = $schedule->events();

        $recoverSubs = collect($events)->first(fn ($event): bool => str_contains((string) $event->command, 'subscriptions:recover-operations'));

        $this->assertNotNull($recoverSubs, 'subscriptions:recover-operations command not found in schedule');
        $this->assertTrue($recoverSubs->withoutOverlapping);
        $this->assertTrue($recoverSubs->onOneServer);
        $this->assertTrue($recoverSubs->runInBackground);
        $this->assertNotNull($recoverSubs->output);
    }

    /** @test */
    public function scheduler_log_output_uses_file_locally_and_stdout_in_staging_and_production(): void
    {
        $kernel = app(\App\Console\Kernel::class);
        $scheduleMethod = new ReflectionMethod($kernel, 'schedule');
        $scheduleMethod->setAccessible(true);

        $originalEnv = config('app.env');

        try {
            config(['app.env' => 'local']);
            $localSchedule = new Schedule(app());
            $scheduleMethod->invoke($kernel, $localSchedule);
            $localEvent = collect($localSchedule->events())->first(
                fn ($event): bool => str_contains((string) $event->command, 'schedule:message')
            );
            $this->assertNotNull($localEvent);
            $this->assertSame(storage_path('logs/scheduler.log'), $localEvent->output);

            foreach (['staging', 'production'] as $env) {
                config(['app.env' => $env]);
                $envSchedule = new Schedule(app());
                $scheduleMethod->invoke($kernel, $envSchedule);
                $envEvent = collect($envSchedule->events())->first(
                    fn ($event): bool => str_contains((string) $event->command, 'schedule:message')
                );
                $this->assertNotNull($envEvent);
                $this->assertSame('/dev/stdout', $envEvent->output);
            }
        } finally {
            config(['app.env' => $originalEnv]);
        }
    }
}
