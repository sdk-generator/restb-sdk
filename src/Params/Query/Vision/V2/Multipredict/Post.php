<?php

declare(strict_types=1);

namespace RestbSDK\Params\Query\Vision\V2\Multipredict;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'client_key',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'client_key' => 'client_key',
        ],
    ];

    public string $client_key;

    public function __construct(string $client_key)
    {
        $this->client_key = $client_key;
        $this->validateLevel('request');
    }
}
