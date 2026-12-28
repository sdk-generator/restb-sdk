<?php
declare(strict_types=1);

namespace RestbSDK\DTOs\Vision\V2\Multipredict;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required]
    public string $image_base64;

    #[Required]
    public string $model_id;
}
