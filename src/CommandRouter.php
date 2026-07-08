<?php
namespace Sentix\RemoteCommand;

class CommandRouter
{
    protected array $commands = [];

    public function register(string $name, $class)
    {
        $this->commands[$name] = $class;
    }

    public function handle(string $name, array $params = [])
    {
        if (!isset($this->commands[$name])) {
            return response()->json(['error' => 'Command not found'], 404);
        }

        return app($this->commands[$name])->execute($params);
    }
}