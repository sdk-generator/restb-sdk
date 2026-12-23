<?php
declare(strict_types=1);

namespace RestbSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MultipredictByImageBody extends DTO
{
    #[Required]
    public string $image_base64;

    #[Required]
    public string $model_id;
}
