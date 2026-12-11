<?php

declare(strict_types=1);

namespace RestbSDK\Resources\Vision\V2;

final class Predict extends \RestbSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/vision/v2/predict',
        'responseType' => '\\stdClass',
    ];

    /**
     * Run one model on an image (image by URL)
     */
    public function get(?\RestbSDK\Params\Query\Vision\V2\Predict\Get $query = null): \stdClass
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
        'path' => '/vision/v2/predict',
        'responseType' => '\\stdClass',
        'requestMediaType' => 'application/x-www-form-urlencoded',
    ];

    /**
     * Run one model on an image (image as base64 in the body)
     */
    public function post(\RestbSDK\Bodies\Form\Vision\V2\Predict\Post $body, ?\RestbSDK\Params\Query\Vision\V2\Predict\Post $query = null): \stdClass
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \stdClass $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body, query: $query);
        return $result;
    }
}
