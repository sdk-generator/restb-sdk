<?php

declare(strict_types=1);

namespace RestbSDK\Params\Query\Vision\V2\Multipredict;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'client_key',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public string $client_key;

    public function __construct(string $client_key)
    {
        $this->client_key = $client_key;
        $this->validateLevel('request');
    }
}
