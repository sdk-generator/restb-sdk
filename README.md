# Restb.ai SDK for PHP

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4.svg)](composer.json)
[![PHPStan level max](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](phpstan.neon)
[![Packagist](https://img.shields.io/packagist/v/sdk-generator/restb-sdk.svg)](https://packagist.org/packages/sdk-generator/restb-sdk)

**Run Restb.ai real-estate computer vision models on property photos from PHP.**

Send a photo by URL or as base64 and get the predictions of one or several Restb.ai models (room type, features, condition, compliance...) with the US or EU endpoint.

> Unofficial. Not affiliated with, endorsed by or supported by Restb.ai. See [NOTICE.md](NOTICE.md).

## Install

Version `0.5.0` requires PHP 8.4 or later. Composer installs [SDK Runtime 5](https://github.com/sdk-generator/sdk-runtime/tree/v5.0.0), [SDK Client](https://github.com/sdk-generator/sdk-client) and [Typed Array 2](https://github.com/sdk-generator/typed-array) with the SDK.

```bash
composer require "sdk-generator/restb-sdk:^0.5.0"
```

## Quick start

Request predictions for a sample image. This call can consume account credits. The key is part of the query string, so avoid logging the URL. Set `RESTB_CLIENT_KEY` in your environment.

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use \RestbSDK\Api\Vision\V2\MultipredictApi;
use \RestbSDK\Query\Vision\V2\Multipredict\Get as PredictionQuery;
use \SDKRuntime\Connector;

$key = getenv('RESTB_CLIENT_KEY') ?: throw new RuntimeException('Set RESTB_CLIENT_KEY.');
$connector = new Connector(MultipredictApi::SERVERS[0]['url'], http_errors: true);

$query = new PredictionQuery([
    'client_key' => $key,
    'model_id' => 're_roomtype_global_v2,re_features_v4',
    'image_url' => 'https://demo.restb.ai/images/demo/demo-1.jpg',
]);
$results = MultipredictApi::get($query, connector: $connector);
echo json_encode($results, JSON_THROW_ON_ERROR), "\n";
```

Run [examples/quickstart.php](examples/quickstart.php) from a checkout after `composer install`. Browse the [operation index](docs/OPERATIONS.md#operation-index) for all 4 calls and their signatures.

## Upgrading from 0.4.0

The generated classes and method signatures have changed. The [previous guide](https://github.com/sdk-generator/restb-sdk/blob/v0.4.0/README.md) covers the earlier release.

- Import resources from `RestbSDK\Api` and check the [DTO imports](docs/OPERATIONS.md#dto-imports). Named DTOs follow the schema hierarchy. Inline DTOs follow their route.
- Replace `Configuration` with `SDKRuntime\Connector`. Pass `connector:` to keep accounts separate, or call `\RestbSDK\RestbSDK::connect($connector)` once to set a default for this SDK.
- PHP checks native types on assignment. The runtime checks request constraints before sending. Extra JSON fields on a response DTO can appear in its next payload. Review them before reusing a response as input.

## Handling errors

Keep `http_errors: true` on the connector. Catch `SDKRuntime\ApiException` for HTTP errors and failed response decoding. Read the status with `$error->response->getStatusCode()`. When available, `$error->error` contains the decoded error. A request that fails model validation raises `SDKRuntime\Models\ValidationException` before any HTTP call.

## What it covers

4 operations. The table lists the largest areas.

| Area | Operations |
| --- | --- |
| `vision` | 4 |

## Good to know

- Restb.ai keeps its documentation behind a client login: this contract is deliberately small and its answers are free-form JSON (see NOTICE.md).
- The quick start was checked with a simulated HTTP response. Run it against a test account or development endpoint before using real data.

## Documentation

- [Operations catalog](docs/OPERATIONS.md)
- [Vendor documentation](https://docs.restb.ai/)
- [sdk-runtime](https://github.com/sdk-generator/sdk-runtime) (what every SDK shares) and [sdk-generator](https://github.com/sdk-generator/sdk-generator)
- [CHANGELOG.md](CHANGELOG.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md)

## License

MIT, see [LICENSE.md](LICENSE.md). The license covers this SDK's code, not the API, its trademarks or its terms: see [NOTICE.md](NOTICE.md).
