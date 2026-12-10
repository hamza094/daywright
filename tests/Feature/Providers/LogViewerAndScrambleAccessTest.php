<?php

declare(strict_types=1);

namespace Tests\Feature\Providers;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class LogViewerAndScrambleAccessTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{0: string}>
     */
    public static function deployedEnvironmentsProvider(): array
    {
        return [
            'staging' => ['staging'],
            'production' => ['production'],
        ];
    }

    #[Test]
    #[DataProvider('deployedEnvironmentsProvider')]
    public function unauthenticated_visitors_cannot_access_log_viewer_ui_or_api(string $environment): void
    {
        $this->withAppEnvironment($environment, function (): void {
            $this->get('/log-viewer')->assertForbidden();
            $this->getJson(route('log-viewer.files'))->assertForbidden();
        });
    }

    #[Test]
    #[DataProvider('deployedEnvironmentsProvider')]
    public function non_admin_users_cannot_access_log_viewer_ui_or_api(string $environment): void
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'web');

        $this->withAppEnvironment($environment, function (): void {
            $this->get('/log-viewer')->assertForbidden();
            $this->getJson(route('log-viewer.files'))->assertForbidden();
        });
    }

    #[Test]
    #[DataProvider('deployedEnvironmentsProvider')]
    public function admin_users_can_access_log_viewer_ui_and_api(string $environment): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin, 'web');

        $this->withAppEnvironment($environment, function (): void {
            $this->get('/log-viewer')->assertOk();
            $this->getJson(route('log-viewer.files'))->assertOk();
        });
    }

    #[Test]
    #[DataProvider('deployedEnvironmentsProvider')]
    public function scramble_docs_ui_and_json_remain_publicly_accessible(string $environment): void
    {
        $this->withAppEnvironment($environment, function (): void {
            $this->get('/docs/api')->assertOk();
            $this->get('/docs/api.json')->assertOk();
        });
    }

    private function withAppEnvironment(string $environment, callable $callback): void
    {
        $originalEnv = $this->app['env'];
        $this->app['env'] = $environment;

        try {
            $callback();
        } finally {
            $this->app['env'] = $originalEnv;
        }
    }
}
