<?php

namespace App\Notifications;

use App\Models\ChargeBalance;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class PlusCharge extends Notification
{
    use Queueable;
    protected $charge;

    protected $message;

    protected $image;

    /**
     * Create a new notification instance.
     */
    public function __construct(ChargeBalance $charge)
    {
        $this->charge = $charge;  

        $this->message = 'تم إضافة مبلغ '. $charge->amount .' فالمحفظة #'. $charge->tracking;

        $this->image = asset('assets/images/addcharge.jpg');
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
                    ->line('The introduction to the notification.')
                    ->action('Notification Action', url('/'))
                    ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'إضافة رصيد',
            'data' => $this->message,
            'image' => $this->image,
            'status' => 'completed',
        ];
    }
}
