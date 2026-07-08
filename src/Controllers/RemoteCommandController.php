<?php

namespace Sentix\RemoteCommand\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Sentix\RemoteCommand\CommandRouter;

class RemoteCommandController extends Controller
{
    protected CommandRouter $router;

    public function __construct(CommandRouter $router)
    {
        $this->router = $router;
    }

    public function handle(Request $request)
    {
        $request->validate([
            'command' => 'required|string',
            'params' => 'nullable|array'
        ]);

        return $this->router->handle(
            $request->command,
            $request->params ?? []
        );
    }
}