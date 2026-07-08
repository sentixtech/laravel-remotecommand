<?php

use Illuminate\Support\Facades\Route;
use Sentix\RemoteCommand\Controllers\RemoteCommandController;

Route::post('/remote-command', [RemoteCommandController::class, 'handle']);
