<?php

namespace App\Jobs;

use App\Mail\ReviewRequestCampaignMail;
use App\Mail\WinBackCampaignMail;
use App\Models\CampaignMessage;
use App\Support\Campaigns\CampaignTemplateRenderer;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendCampaignMessageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public array $backoff = [60, 300, 900];

    public function __construct(
        public int $campaignMessageId,
    ) {
        $this->onQueue('campaigns');
    }

    public function handle(CampaignTemplateRenderer $renderer): void
    {
        $message = CampaignMessage::query()->with(['campaign.business', 'customer'])->find($this->campaignMessageId);

        if (! $message || ! $message->customer) {
            return;
        }

        if ($message->sent_at || $message->status === 'clicked') {
            return;
        }

        if ($message->customer->trashed() || $message->customer->opted_out_at || ! filled($message->customer->email)) {
            $message->update([
                'status' => 'failed',
                'failure_reason' => 'Customer is no longer eligible to receive campaign emails.',
            ]);

            $this->finalizeCampaign($message);

            return;
        }

        $campaign = $message->campaign;
        $mail = $campaign->isWinBack()
            ? new WinBackCampaignMail(
                campaign: $campaign,
                message: $message,
                renderedSubject: $renderer->renderSubject($campaign->subject, $campaign->business, $message->customer),
                renderedBody: $renderer->renderBody($campaign->body, $campaign->business, $message),
            )
            : new ReviewRequestCampaignMail(
                campaign: $campaign,
                message: $message,
                renderedSubject: $renderer->renderSubject($campaign->subject, $campaign->business, $message->customer),
                renderedBody: $renderer->renderBody($campaign->body, $campaign->business, $message),
            );

        Mail::to($message->customer->email)->send($mail);

        $message->update([
            'status' => 'sent',
            'sent_at' => now(),
        ]);

        $this->finalizeCampaign($message);
    }

    public function failed(?Throwable $exception): void
    {
        $message = CampaignMessage::query()->with('campaign')->find($this->campaignMessageId);

        if (! $message) {
            return;
        }

        $message->update([
            'status' => 'failed',
            'failure_reason' => $exception?->getMessage() ?: 'Campaign send failed after retries.',
        ]);

        $this->finalizeCampaign($message);
    }

    protected function finalizeCampaign(CampaignMessage $message): void
    {
        $campaign = $message->campaign()->with('messages')->first();

        if (! $campaign || $campaign->messages()->where('status', 'pending')->exists()) {
            return;
        }

        $hasSuccessfulMessages = $campaign->messages()->whereIn('status', ['sent', 'clicked'])->exists();

        $campaign->update([
            'status' => $hasSuccessfulMessages ? 'completed' : 'failed',
        ]);
    }
}
