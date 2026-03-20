<?php

namespace App\Notifications;

use App\Models\Ad;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdSubmittedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $ad;

    public function __construct(Ad $ad)
    {
        $this->ad = $ad;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Ad Submission #' . $this->ad->id)
            ->line('A new ad request has been submitted by ' . $this->ad->user->name)
            ->line('Type: ' . ucfirst(str_replace('_', ' ', $this->ad->ad_type)))
            ->line('Title: ' . $this->ad->title)
            ->action('Review Ad', url('/admin/ads/' . $this->ad->id))
            ->line('Please review and approve pending ads.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'ad_id' => $this->ad->id,
            'title' => $this->ad->title,
            'user_id' => $this->ad->user_id,
            'message' => 'New ad submitted: ' . $this->ad->title
        ];
    }
}
