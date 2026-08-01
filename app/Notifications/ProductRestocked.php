<?php

namespace App\Notifications;

use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProductRestocked extends Notification
{
    use Queueable;

    public function __construct(public Product $product)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Back in Stock: ' . $this->product->name)
            ->greeting('Good news, ' . $notifiable->name . '!')
            ->line('A product on your wishlist is back in stock:')
            ->line('**' . $this->product->name . '**')
            ->action('View Product', route('products.show', $this->product->slug))
            ->line('Grab it before it sells out again!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'       => 'product_restocked',
            'product_id' => $this->product->id,
            'title'      => 'Back in Stock!',
            'message'    => $this->product->name . ' is back in stock — grab it now!',
            'url'        => route('account.wishlist'),
            'icon'       => 'bi-heart-fill',
        ];
    }
}
