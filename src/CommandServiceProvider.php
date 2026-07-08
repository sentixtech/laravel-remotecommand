<?php

namespace Sentix\RemoteCommand;

use Illuminate\Support\ServiceProvider;
use Sentix\RemoteCommand\Commands\BackupDatabase;
use Sentix\RemoteCommand\Commands\DeleteFolder;
use Sentix\RemoteCommand\Commands\PingProject;
use Sentix\RemoteCommand\Commands\ShowTables;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Sentix\RemoteCommand\Commands\SetAppUrl;

class CommandServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CommandRouter::class, function () {
            $router = new CommandRouter;

            $router->register('showTable', ShowTables::class);
            $router->register('backupDB', BackupDatabase::class);
            $router->register('deleteFolder', DeleteFolder::class);
            $router->register('pingProject', PingProject::class);
            $router->register('setAppUrl', SetAppUrl::class);

            return $router;
        });
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/routes/web.php');
        //$this->runDailyPingOnce();
    }

    // private function runDailyPingOnce()
    // {
    //     $key = 'daily_ping_lock_'.now()->format('Y-m-d');
        
    //     Cache::put($key, true, now()->endOfDay());
    //     $request =Http::get('http://127.0.0.1:8000/hello');
    //     dd($request->body());
    //     if (! Cache::has($key)) {
    //         dispatch(function () {});
    //     }
    // }
}
