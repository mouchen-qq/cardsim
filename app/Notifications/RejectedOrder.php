<?php

namespace App\Notifications;

use App\Models\Orders;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class RejectedOrder extends Notification
{
    use Queueable;

    protected $order;

    protected $message;

    protected $image;


    /**
     * Create a new notification instance.
     */
    public function __construct(Orders $order)
    { 
        $this->order = $order;  

        $this->message = '#'. $this->order->id . ' ' .$order->reason;

        $this->image = asset('assets/images/order.jpg');
    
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
      
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'طلب مرفوض',
            'data' => $this->message,
            'image' => $this->image,
            'status' => 'rejected',
        ];
    }
}
