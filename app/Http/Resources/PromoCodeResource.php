<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PromoCodeResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'promotion' => new PromotionResource($this->whenLoaded('promotion')),
            'usage_limit' => $this->usage_limit,
            'used_count' => $this->used_count,
            'min_order_sum' => $this->min_order_sum,
            'is_active' => $this->is_active,
        ];
    }
}
