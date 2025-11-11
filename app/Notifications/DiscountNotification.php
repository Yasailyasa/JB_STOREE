<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DiscountNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $diskon;

    /**
     * Create a new notification instance.
     */
    public function __construct($diskon)
    {
        $this->diskon = $diskon;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Diskon Baru Tersedia!')
            ->line('Ada diskon baru yang tersedia: ' . $this->diskon->nama_diskon)
            ->line('Deskripsi: ' . $this->diskon->deskripsi)
            ->action('Lihat Diskon', url('/produk'))
            ->line('Jangan lewatkan kesempatan ini!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Diskon Baru',
            'message' => 'Diskon "' . $this->diskon->nama_diskon . '" sekarang tersedia!',
            'diskon_id' => $this->diskon->id,
            'type' => 'discount',
        ];
    }
}
