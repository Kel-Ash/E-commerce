<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Order;

class NewOrderNotification extends Notification
{
    use Queueable;

    protected $order;

    /**
     * Create a new notification instance.
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Order #' . $this->order->id . ' Received!')
            ->greeting('Hello Admin!')
            ->line('A new order has been placed.')
            ->line('Order ID: #' . $this->order->id)
            ->line('Customer: ' . $this->order->user->name)
            ->line('Total Amount: GH₵' . number_format($this->order->grand_total, 2))
            ->line('Shipping: GH₵' . number_format($this->order->shipping_amount, 2))
            ->action('View Order', url('/admin/orders/' . $this->order->id))
            ->line('Thank you for managing our shop!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'order_id' => $this->order->id,
            'customer_name' => $this->order->user->name,
            'total' => $this->order->grand_total,
            'shipping' => $this->order->shipping_amount,
            'items_count' => $this->order->items->count(),
            'message' => 'New order #' . $this->order->id . ' from ' . $this->order->user->name
        ];
    }
}
