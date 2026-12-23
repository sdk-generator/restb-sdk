<?php
declare(strict_types=1);

namespace RestbSDK\Api;

use \UnexpectedValueException;
use \RestbSDK\RestbSDK;
use \RestbSDK\Collections\ValueMap;
use \RestbSDK\DTO\MultipredictByImageBody;
use \RestbSDK\Query\{ClientKeyImageUrlModelIdQuery, ClientKeyQuery};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class VisionV2MultipredictApi extends RestbSDK
{
    public static function get(
        ClientKeyImageUrlModelIdQuery $query,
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
        ClientKeyQuery $query,
        MultipredictByImageBody $body,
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
