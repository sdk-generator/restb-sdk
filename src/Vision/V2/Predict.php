<?php

declare(strict_types=1);

namespace RestbSDK\Vision\V2;

final class Predict extends \RestbSDK\RestbAiVisionAPISDK
{
    /** GET /vision/v2/predict [operationId: predictByUrl] */
    /**
     * Run one model on an image (image by URL)
     */
    public static function get(?\RestbSDK\Params\Query\Vision\V2\Predict\Get $query = null): \RestbSDK\Responses\Vision\V2\Predict\PredictMapResponse
    {
        return self::client()->resource(\RestbSDK\Resources\Vision\V2\Predict::class)->get($query);
    }

    /** POST /vision/v2/predict [operationId: predictByImage] */
    /**
     * Run one model on an image (image as base64 in the body)
     */
    public static function post(\RestbSDK\Bodies\Form\Vision\V2\Predict\Post $body, ?\RestbSDK\Params\Query\Vision\V2\Predict\Post $query = null): \RestbSDK\Responses\Vision\V2\Predict\PostMap\PredictMapResponse
    {
        return self::client()->resource(\RestbSDK\Resources\Vision\V2\Predict::class)->post($body, $query);
    }
}
