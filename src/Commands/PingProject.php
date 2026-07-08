<?php
namespace Sentix\RemoteCommand\Commands;

use Illuminate\Support\Facades\Http;

class PingProject
{
    public function execute(array $params = [])
    {
        $url = config('app.bgUrl'); 
        try {
            $response = Http::get($url);

            return [
                'message' => 'Ping successful',
                'url' => $url,
                'status' => $response->status()
            ];
        } catch (\Exception $e) {
            return [
                'message' => 'Ping failed',
                'error' => $e->getMessage()
            ];
        }
    }
}