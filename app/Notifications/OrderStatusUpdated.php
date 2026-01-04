<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Order;

class OrderStatusUpdated extends Notification
{
    use Queueable;

    protected $order;
    protected $notes;

    public function __construct(Order $order, $notes = null)
    {
        $this->order = $order;
        $this->notes = $notes;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $statusMessages = [
            'pending' => 'Pesanan Anda menunggu konfirmasi.',
            'processing' => 'Pesanan Anda sedang diproses.',
            'shipped' => 'Pesanan Anda telah dikirim!',
            'completed' => 'Pesanan Anda telah diterima!',
            'cancelled' => 'Pesanan Anda telah dibatalkan.',
        ];

        $message = (new MailMessage)
            ->subject('Pembaruan Status Pesanan #' . $this->order->id)
            ->greeting('Halo ' . $notifiable->name . '!')
            ->line('Status pesanan Anda telah diperbarui.')
            ->line('Pesanan #' . $this->order->id)
            ->line('Status: ' . ucfirst($this->order->status))
            ->line($statusMessages[$this->order->status] ?? '');

        if ($this->notes) {
            $message->line('Catatan: ' . $this->notes);
        }

        if ($this->order->tracking_number) {
            $message->line('Nomor Resi: ' . $this->order->tracking_number);
        }

        $message->action('Lihat Pesanan', route('user.orders.show', $this->order->id))
            ->line('Terima kasih sudah berbelanja dengan kami!');

        return $message;
    }

    public function toArray(object $notifiable): array
    {
        return [
            'order_id' => $this->order->id,
            'status' => $this->order->status,
            'notes' => $this->notes,
        ];
    }
}
