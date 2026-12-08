<?php

declare(strict_types=1);

namespace RestbSDK\Vision\V2;

final class Multipredict extends \RestbSDK\RestbAiVisionAPISDK
{
    /** GET /vision/v2/multipredict [operationId: multipredictByUrl] */
    /**
     * Run several models on an image (image by URL)
     */
    public static function get(?\RestbSDK\Params\Query\Vision\V2\Multipredict\Get $query = null): \RestbSDK\Responses\Vision\V2\Multipredict\MultipredictMapResponse
    {
        return self::client()->resource(\RestbSDK\Resources\Vision\V2\Multipredict::class)->get($query);
    }

    /** POST /vision/v2/multipredict [operationId: multipredictByImage] */
    /**
     * Run several models on an image (image as base64 in the body)
     */
    public static function post(\RestbSDK\Bodies\Form\Vision\V2\Multipredict\Post $body, ?\RestbSDK\Params\Query\Vision\V2\Multipredict\Post $query = null): \RestbSDK\Responses\Vision\V2\Multipredict\PostMap\MultipredictMapResponse
    {
        return self::client()->resource(\RestbSDK\Resources\Vision\V2\Multipredict::class)->post($body, $query);
    }
}
