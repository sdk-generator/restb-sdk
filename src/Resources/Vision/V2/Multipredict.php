<?php

declare(strict_types=1);

namespace RestbSDK\Resources\Vision\V2;

final class Multipredict extends \RestbSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/vision/v2/multipredict',
        'responseType' => '\\stdClass',
    ];

    /**
     * Run several models on an image (image by URL)
     */
    public function get(?\RestbSDK\Params\Query\Vision\V2\Multipredict\Get $query = null): \stdClass
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \stdClass $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/vision/v2/multipredict',
        'responseType' => '\\stdClass',
        'requestMediaType' => 'application/x-www-form-urlencoded',
    ];

    /**
     * Run several models on an image (image as base64 in the body)
     */
    public function post(\RestbSDK\Bodies\Form\Vision\V2\Multipredict\Post $body, ?\RestbSDK\Params\Query\Vision\V2\Multipredict\Post $query = null): \stdClass
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \stdClass $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body, query: $query);
        return $result;
    }
}
