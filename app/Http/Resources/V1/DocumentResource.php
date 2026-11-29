<?php

namespace App\Http\Resources\V1;

use App\Models\UserDocument;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\URL;

/**
 * @property-read UserDocument $resource
 */
class DocumentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $expire = now()->addMinutes(30);

        $extension = strtolower(
            pathinfo($this->resource->file_path, PATHINFO_EXTENSION)
        );

        $isImage = in_array($extension, ['jpg', 'jpeg', 'png'], true);

        return [
            'id' => $this->resource->id,
            'type' => $this->resource->getRawOriginal('document_type'),

            'thumbnail_url' => $isImage
                ? URL::temporarySignedRoute(
                    'v1:documents:thumbnail',
                    $expire,
                    ['document' => $this->resource->id]
                )
                : null,

            'full_url' => URL::temporarySignedRoute(
                'v1:documents:full',
                $expire,
                ['document' => $this->resource->id]
            ),
        ];
    }
}
