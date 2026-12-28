<?php
declare(strict_types=1);

namespace RestbSDK\Query\Vision\V2\Multipredict;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public string $client_key;

    #[Required]
    public string $image_url;

    #[Required]
    public string $model_id;
}
