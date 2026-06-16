<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderNotification extends Notification
{
    use Queueable;

    public $order;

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
    public function via($notifiable): array
    {
        return ['mail','database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New order has recieved')
            ->line("Order #{$this->order->id} has been created")
            ->line("Order by {$this->order->user->name}")
            ->line("Product:  {$this->order->items->count()} ")
            ->line("Total items {$this->order->items->sum('quantity')} ")
            ->line("Total amount ₹ {$this->order->total_amount}")
            ->action('View Order', route('admin.orders.show', $this->order->id))
            ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray($notifiable): array
    {
        return [
            'message' => "New order #{$this->order->id} created",
            'order_id' => $this->order->id,
            'created_by' => $this->order->user->name,
            'total' => $this->order->total_amount
        ];
    }
}
