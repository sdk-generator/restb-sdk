<?php
declare(strict_types=1);

namespace RestbSDK\Query\Vision\V2\Multipredict;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    #[Required]
    public string $client_key;
}
