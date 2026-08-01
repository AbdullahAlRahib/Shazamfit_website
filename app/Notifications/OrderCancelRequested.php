<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Notifications\Notification;

class OrderCancelRequested extends Notification
{
    public function __construct(public Order $order)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'         => 'cancel_requested',
            'order_id'     => $this->order->id,
            'order_number' => $this->order->order_number,
            'title'        => 'Cancellation Requested',
            'message'      => 'Order ' . $this->order->order_number . ' — customer requested a cancellation.',
            'url'          => route('admin.cancellations.index'),
            'icon'         => 'bi-x-circle',
        ];
    }
}
