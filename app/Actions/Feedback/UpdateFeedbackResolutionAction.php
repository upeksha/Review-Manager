<?php

namespace App\Actions\Feedback;

use App\Actions\ActivityLogs\LogActivityAction;
use App\Models\FeedbackSubmission;

class UpdateFeedbackResolutionAction
{
    public function __construct(
        protected LogActivityAction $log,
    ) {
    }

    public function handle(FeedbackSubmission $submission, bool $resolved): FeedbackSubmission
    {
        $submission->update([
            'resolved_at' => $resolved ? now() : null,
        ]);

        $this->log->handle(
            $submission->business,
            $resolved ? 'feedback.resolved' : 'feedback.reopened',
            $resolved ? 'Marked a feedback submission as resolved.' : 'Reopened a feedback submission.',
            $submission,
            $submission->business->user_id,
            ['feedback_submission_id' => $submission->id]
        );

        return $submission->refresh();
    }
}
