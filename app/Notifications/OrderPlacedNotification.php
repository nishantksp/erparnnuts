<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Filament\Notifications\Notification as FilamentNotification;

class OrderPlacedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public int $orderId,
        public string $roles // admin | sales | customer
    ) {}

    /**
     * Channels
     */
    public function via($notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Database (Filament in-app)
     */
    public function toDatabase($notifiable): array
    {
        return [
            'title' => 'New Order Placed',
            'body'  => match ($this->roles) {
                'admin'    => "A new order #{$this->orderId} has been placed.",
                'sales'    => "New sales order #{$this->orderId} assigned.",
                'customer' => "Your order #{$this->orderId} has been placed successfully.",
            },
            'order_id' => $this->orderId,
        ];
    }

    /**
     * Email (Optional but recommended)
     */
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Order Confirmation')
            ->line(
                match ($this->roles) {
                    'admin'    => "A new order #{$this->orderId} has been placed.",
                    'sales'    => "A new order #{$this->orderId} requires processing.",
                    'customer' => "Thank you! Your order #{$this->orderId} has been placed.",
                }
            )
            ->action('View Order', url('/'))
            ->line('Thank you.');
    }
}
