<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Order;

class OrderPlaced extends Notification
{
    use Queueable;

    protected $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Konfirmasi Pesanan #' . $this->order->id)
            ->greeting('Halo ' . $notifiable->name . '!')
            ->line('Terima kasih atas pesanan Anda!')
            ->line('Pesanan Anda #' . $this->order->id . ' telah berhasil ditempatkan.')
            ->line('Total Pesanan: Rp ' . number_format($this->order->total_price, 0, ',', '.'))
            ->line('Kami akan memberi tahu Anda saat pesanan Anda diproses.')
            ->action('Lihat Pesanan', route('user.orders.show', $this->order->id))
            ->line('Terima kasih sudah berbelanja dengan kami!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'order_id' => $this->order->id,
            'total_price' => $this->order->total_price,
        ];
    }
}
