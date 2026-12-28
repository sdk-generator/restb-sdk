# Restb.ai SDK for PHP: operations

[All 4 operations](#operation-index) are available under `RestbSDK\Api`. Each link opens the generated method, including the argument types and return type. See the [quick start](../README.md#quick-start) to configure a connector.

## DTO imports

Named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`Post`](../src/DTOs/Vision/V2/Predict/Post.php) in this SDK.

```php
use \RestbSDK\DTOs\Vision\V2\Predict\Post;
```

## Operation index

| Operation | HTTP | Path | Method under `RestbSDK\Api` |
| --- | --- | --- | --- |
| Run several models on an image (image by URL) | GET | `/vision/v2/multipredict` | [`Vision\V2\MultipredictApi::get()`](../src/Api/Vision/V2/MultipredictApi.php#L16) |
| Run several models on an image (image as base64 in the body) | POST | `/vision/v2/multipredict` | [`Vision\V2\MultipredictApi::post()`](../src/Api/Vision/V2/MultipredictApi.php#L31) |
| Run one model on an image (image by URL) | GET | `/vision/v2/predict` | [`Vision\V2\PredictApi::get()`](../src/Api/Vision/V2/PredictApi.php#L16) |
| Run one model on an image (image as base64 in the body) | POST | `/vision/v2/predict` | [`Vision\V2\PredictApi::post()`](../src/Api/Vision/V2/PredictApi.php#L31) |
