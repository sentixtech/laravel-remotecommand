<?php

namespace Sentix\RemoteCommand\Commands;
class SetAppUrl{
    public function execute(array $params = [])
    {
        if (!isset($params['url'])) {
            return [
                'message' => 'URL parameter is required'
            ];
        }

        $url = $params['url'];
        config(['app.bgUrl' => $url]);

        return [
            'message' => 'App URL set successfully',
            'url' => $url
        ];
    }
}