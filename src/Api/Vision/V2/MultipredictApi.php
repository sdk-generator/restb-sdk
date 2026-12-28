<?php
declare(strict_types=1);

namespace RestbSDK\Api\Vision\V2;

use \UnexpectedValueException;
use \RestbSDK\RestbSDK;
use \RestbSDK\Collections\ValueMap;
use \RestbSDK\DTOs\Vision\V2\Multipredict\Post as MultipredictPost;
use \RestbSDK\Query\Vision\V2\Multipredict\{Get, Post};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MultipredictApi extends RestbSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ValueMap {
        return self::call(
            method: Methods::GET,
            uri: '/vision/v2/multipredict',
            query: $query,
            auth: [],
            responses: [200 => ValueMap::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        Post $query,
        MultipredictPost $body,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ValueMap {
        return self::call(
            method: Methods::POST,
            uri: '/vision/v2/multipredict',
            query: $query,
            body: $body,
            contentType: 'application/x-www-form-urlencoded',
            auth: [],
            responses: [200 => ValueMap::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
