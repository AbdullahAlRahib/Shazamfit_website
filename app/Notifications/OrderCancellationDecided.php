<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Notifications\Notification;

class OrderCancellationDecided extends Notification
{
    public function __construct(public Order $order, public bool $approved)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $message = $this->approved
            ? 'Your cancellation for order ' . $this->order->order_number . ' was approved. Refund is being processed.'
            : 'Your cancellation request for order ' . $this->order->order_number . ' was not approved.';

        return [
            'type'         => 'cancel_decided',
            'order_id'     => $this->order->id,
            'order_number' => $this->order->order_number,
            'title'        => $this->approved ? 'Order Cancelled' : 'Cancellation Request Update',
            'message'      => $message,
            'url'          => route('orders.show', $this->order),
            'icon'         => $this->approved ? 'bi-check-circle' : 'bi-x-circle',
        ];
    }
}
