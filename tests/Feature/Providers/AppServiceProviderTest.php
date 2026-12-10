<?php

declare(strict_types=1);

namespace Tests\Feature\Providers;

use App\Providers\AppServiceProvider;
use App\Services\Config\ConfigValidator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use LogicException;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class AppServiceProviderTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_boots_in_non_production_without_public_key(): void
    {
        $this->app->detectEnvironment(fn (): string => 'local');
        Config::set('cashier.public_key');
        Config::set('services.paddle.monthly');
        Config::set('services.paddle.yearly');
        Config::set('services.paddle.subscription_name');
        Config::set('services.paddle.vendor_id');
        Config::set('services.paddle.vendor_auth_code');

        $provider = new AppServiceProvider($this->app);
        $provider->boot(new ConfigValidator);

        $this->expectNotToPerformAssertions();
    }

    #[Test]
    public function it_boots_in_production_with_public_key_configured(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');
        Config::set('cashier.public_key', 'paddle_pub_test_key');
        Config::set('cashier.webhook', 'https://api.example.test/paddle/webhook');
        Config::set('services.paddle.monthly', '12345');
        Config::set('services.paddle.yearly', '67890');
        Config::set('services.paddle.subscription_name', 'DayWright');
        Config::set('services.paddle.vendor_id', 'vendor_123');
        Config::set('services.paddle.vendor_auth_code', 'auth_code');

        $provider = new AppServiceProvider($this->app);
        $provider->boot(new ConfigValidator);

        $this->expectNotToPerformAssertions();
    }

    #[Test]
    public function it_fails_to_boot_in_production_without_public_key(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');
        Config::set('cashier.public_key');
        Config::set('services.paddle.monthly');
        Config::set('services.paddle.yearly');
        Config::set('services.paddle.subscription_name');
        Config::set('services.paddle.vendor_id');
        Config::set('services.paddle.vendor_auth_code');

        $provider = new AppServiceProvider($this->app);

        ConfigValidator::$overrideConsoleCheckForTests = true;

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('The following Paddle configuration values are missing in production environment: PADDLE_PUBLIC_KEY, CASHIER_WEBHOOK (cashier.webhook), Monthly_Plan (services.paddle.monthly), Yearly_Plan (services.paddle.yearly), PADDLE_SUBSCRIPTION_NAME (services.paddle.subscription_name), PADDLE_VENDOR_ID (services.paddle.vendor_id), PADDLE_VENDOR_AUTH_CODE (services.paddle.vendor_auth_code)');

        try {
            $provider->boot(new ConfigValidator);
        } finally {
            ConfigValidator::$overrideConsoleCheckForTests = false;
        }
    }

    #[Test]
    public function it_fails_to_boot_in_production_with_non_https_webhook_url(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');
        Config::set('cashier.public_key', 'paddle_pub_test_key');
        Config::set('cashier.webhook', 'http://api.example.test/paddle/webhook');
        Config::set('services.paddle.monthly', '12345');
        Config::set('services.paddle.yearly', '67890');
        Config::set('services.paddle.subscription_name', 'DayWright');
        Config::set('services.paddle.vendor_id', 'vendor_123');
        Config::set('services.paddle.vendor_auth_code', 'auth_code');

        $provider = new AppServiceProvider($this->app);

        ConfigValidator::$overrideConsoleCheckForTests = true;

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('CASHIER_WEBHOOK must be HTTPS');

        try {
            $provider->boot(new ConfigValidator);
        } finally {
            ConfigValidator::$overrideConsoleCheckForTests = false;
        }
    }

    #[Test]
    public function it_fails_to_boot_in_production_with_webhook_url_not_ending_in_paddle_webhook(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');
        Config::set('cashier.public_key', 'paddle_pub_test_key');
        Config::set('cashier.webhook', 'https://api.example.test/api/v1/webhooks/paddle');
        Config::set('services.paddle.monthly', '12345');
        Config::set('services.paddle.yearly', '67890');
        Config::set('services.paddle.subscription_name', 'DayWright');
        Config::set('services.paddle.vendor_id', 'vendor_123');
        Config::set('services.paddle.vendor_auth_code', 'auth_code');

        $provider = new AppServiceProvider($this->app);

        ConfigValidator::$overrideConsoleCheckForTests = true;

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('CASHIER_WEBHOOK must end with /paddle/webhook');

        try {
            $provider->boot(new ConfigValidator);
        } finally {
            ConfigValidator::$overrideConsoleCheckForTests = false;
        }
    }

    #[Test]
    public function it_skips_paddle_validation_in_local_environment(): void
    {
        $this->app->detectEnvironment(fn (): string => 'local');
        Config::set('cashier.public_key');
        Config::set('cashier.webhook');

        $provider = new AppServiceProvider($this->app);

        ConfigValidator::$overrideConsoleCheckForTests = true;

        try {
            $provider->boot(new ConfigValidator);
            $this->addToAssertionCount(1);
        } finally {
            ConfigValidator::$overrideConsoleCheckForTests = false;
        }
    }

    #[Test]
    public function it_fails_to_boot_in_staging_without_public_key(): void
    {
        $this->app->detectEnvironment(fn (): string => 'staging');
        Config::set('cashier.public_key');
        Config::set('services.paddle.monthly');
        Config::set('services.paddle.yearly');
        Config::set('services.paddle.subscription_name');
        Config::set('services.paddle.vendor_id');
        Config::set('services.paddle.vendor_auth_code');

        $provider = new AppServiceProvider($this->app);

        ConfigValidator::$overrideConsoleCheckForTests = true;

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('The following Paddle configuration values are missing in production environment:');

        try {
            $provider->boot(new ConfigValidator);
        } finally {
            ConfigValidator::$overrideConsoleCheckForTests = false;
        }
    }

    #[Test]
    public function it_accepts_paddle_sandbox_credentials_in_staging(): void
    {
        $this->app->detectEnvironment(fn (): string => 'staging');
        Config::set('cashier.sandbox', true);
        Config::set('cashier.public_key', 'paddle_pub_sandbox_key');
        Config::set('cashier.webhook', 'https://staging.example.test/paddle/webhook');
        Config::set('services.paddle.monthly', '12345');
        Config::set('services.paddle.yearly', '67890');
        Config::set('services.paddle.subscription_name', 'DayWright');
        Config::set('services.paddle.vendor_id', 'sandbox_vendor_123');
        Config::set('services.paddle.vendor_auth_code', 'sandbox_auth_code');

        $provider = new AppServiceProvider($this->app);

        ConfigValidator::$overrideConsoleCheckForTests = true;

        try {
            $provider->boot(new ConfigValidator);
            $this->assertTrue(config('cashier.sandbox'));
        } finally {
            ConfigValidator::$overrideConsoleCheckForTests = false;
        }
    }
}
