<?php

namespace App\Services;

use App\Models\ReminderEmailTemplate;
use Illuminate\Support\Arr;

class ReminderEmailTemplateService
{
    public static function updateOrder(array $data = []): void
    {
        $items = Arr::get($data, 'orders', []);

        foreach ($items as $item) {
            $reminderEmailTemplate = ReminderEmailTemplate::find($item['id']);
            $reminderEmailTemplate->update(['order' => $item['order']]);
        }
    }
}