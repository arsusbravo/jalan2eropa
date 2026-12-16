<?php

use App\Providers\AppServiceProvider;
use Illuminate\Database\Console\Seeds\SeedCommand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

afterEach(function () {
    DB::prohibitDestructiveCommands(false);
    SeedCommand::prohibit(false);
});

test('commands that destroy or overwrite data are blocked in production', function (string $command) {
    $this->app['env'] = 'production';
    (new AppServiceProvider($this->app))->boot();

    $this->artisan($command, ['--force' => true])
        ->expectsOutputToContain('This command is prohibited from running in this environment.')
        ->assertFailed();
})->with(['db:seed', 'db:wipe', 'migrate:fresh', 'migrate:refresh', 'migrate:reset']);

test('https is detected behind a proxy on a private network', function () {
    Route::get('proxy-check', fn (Request $request) => url('/negara'));

    $this->withServerVariables(['REMOTE_ADDR' => '172.20.0.5'])
        ->get('http://jalan2eropa.test/proxy-check', ['X-Forwarded-Proto' => 'https'])
        ->assertContent('https://jalan2eropa.test/negara');
});

test('forwarded headers from a public address are ignored', function () {
    Route::get('proxy-check', fn (Request $request) => url('/negara'));

    $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.7'])
        ->get('http://jalan2eropa.test/proxy-check', ['X-Forwarded-Proto' => 'https'])
        ->assertContent('http://jalan2eropa.test/negara');
});
