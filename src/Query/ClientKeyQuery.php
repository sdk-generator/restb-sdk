<?php
declare(strict_types=1);

namespace RestbSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class ClientKeyQuery extends QueryParams
{
    #[Required]
    public string $client_key;
}
