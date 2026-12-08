<?php

declare(strict_types=1);

namespace RestbSDK\Params\Query\Vision\V2\Multipredict;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'client_key',
        'image_url',
        'model_id',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'client_key' => 'client_key',
            'image_url' => 'image_url',
            'model_id' => 'model_id',
        ],
    ];

    public string $client_key;
    public string $image_url;
    public string $model_id;

    public function __construct(string $client_key, string $image_url, string $model_id)
    {
        $this->client_key = $client_key;
        $this->image_url = $image_url;
        $this->model_id = $model_id;
        $this->validateLevel('request');
    }
}
