<?php

namespace App\Notifications;

use App\Models\Ad;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdApprovedNotification extends Notification implements ShouldQueue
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
            ->subject('Your Ad Has Been Approved: ' . $this->ad->title)
            ->line('Great news! Your ad request has been approved and is now active.')
            ->line('Type: ' . ucfirst(str_replace('_', ' ', $this->ad->ad_type)))
            ->line('Expires on: ' . $this->ad->expires_at->toFormattedDateString())
            ->action('View Ad Performance', route('ads.index'))
            ->line('Thank you for advertising with us!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'ad_id' => $this->ad->id,
            'title' => $this->ad->title,
            'status' => 'active',
            'message' => 'Your ad "' . $this->ad->title . '" has been approved.'
        ];
    }
}
