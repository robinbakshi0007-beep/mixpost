<?php

namespace Inovector\Mixpost\Tests;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Inertia\ServiceProvider;
use Inovector\Mixpost\MixpostServiceProvider;
use Intervention\Image\ImageServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

class TestCase extends Orchestra
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->loadLaravelMigrations();

        Route::get('login', fn() => 'Login Form')->name('login');

        Gate::define('viewMixpost', fn() => true);

        Factory::guessFactoryNamesUsing(
            fn(string $modelName) => 'Inovector\\Mixpost\\Database\\Factories\\' . class_basename($modelName) . 'Factory'
        );
    }

    protected function getPackageProviders($app)
    {
        return [
            MixpostServiceProvider::class,
            ServiceProvider::class,
            ImageServiceProvider::class
        ];
    }

    public function getEnvironmentSetUp($app)
    {
        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);

        config()->set('mixpost.disk', 'mixpost_test');

        config()->set('filesystems.disks.mixpost_test', [
            'driver' => 'local',
            'root' => storage_path('app/public/mixpost'),
            'url' => env('APP_URL') . '/storage/mixpost',
            'visibility' => 'public',
            'throw' => false,
        ]);

        config()->set('inertia.testing.ensure_pages_exist', false);
    }

    protected function publishAssets()
    {
        $this->artisan('mixpost:publish-assets', ['--force' => true])->assertExitCode(0);
    }

    protected function processQueuedJobs()
    {
        Queue::getFacadeRoot()->work(null, ['once' => true]);
    }

    protected function filesystem()
    {
        return Storage::disk(config()->get('mixpost.disk'));
    }
}
