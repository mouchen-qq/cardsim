<?php

namespace App\Notifications;

use App\Models\Transactions;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class SuccessfulDeposit extends Notification
{
    use Queueable;

    
    protected $transaction;

    protected $message;

    protected $image;

    /**
     * Create a new notification instance.
     */
    public function __construct(Transactions $transaction)
    {
        $this->transaction = $transaction;  

        $this->message = 'تم إضافة مبلغ '. $transaction->total .' فالمحفظة #'. $transaction->tracking;

        $this->image = asset('assets/images/wallet.jpg');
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
            'title' => 'تم قبول عملية الشحن',
            'data' => $this->message,
            'image' => $this->image,
            'status' => 'completed',
        ];
    }
}
