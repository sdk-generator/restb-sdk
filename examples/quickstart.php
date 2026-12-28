<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use \RestbSDK\Api\Vision\V2\MultipredictApi;
use \RestbSDK\Query\Vision\V2\Multipredict\Get as PredictionQuery;
use \SDKRuntime\Connector;

$key = getenv('RESTB_CLIENT_KEY') ?: throw new RuntimeException('Set RESTB_CLIENT_KEY.');
$connector = new Connector(MultipredictApi::SERVERS[0]['url'], http_errors: true);

$query = new PredictionQuery([
    'client_key' => $key,
    'model_id' => 're_roomtype_global_v2,re_features_v4',
    'image_url' => 'https://demo.restb.ai/images/demo/demo-1.jpg',
]);
$results = MultipredictApi::get($query, connector: $connector);
echo json_encode($results, JSON_THROW_ON_ERROR), "\n";
