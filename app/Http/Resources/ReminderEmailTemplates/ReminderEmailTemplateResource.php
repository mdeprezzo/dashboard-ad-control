<?php

namespace App\Http\Resources\ReminderEmailTemplates;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReminderEmailTemplateResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id ?? null,
            'title' => $this->title ?? '',
            'subject' => $this->subject ?? '',
            'body' => $this->body ?? '',
            'price' => $this->price ?? 0,
            'order' => $this->order ?? 0              
        ];
    }
}
