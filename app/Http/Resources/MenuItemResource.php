<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class MenuItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'url' => $this->url,
            'icon' => $this->icon,
            'classes' => $this->classes,
            'target' => $this->target,
            'rel' => $this->rel,
            'active' => $this->isActiveOrHasActiveChild(),
            'children' => self::collection($this->whenLoaded('children')),
        ];
    }
}
