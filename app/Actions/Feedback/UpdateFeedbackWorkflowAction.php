<?php

namespace App\Actions\Feedback;

use App\Actions\ActivityLogs\LogActivityAction;
use App\Models\FeedbackSubmission;

class UpdateFeedbackWorkflowAction
{
    public function __construct(
        protected LogActivityAction $log,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public function handle(FeedbackSubmission $submission, array $data): FeedbackSubmission
    {
        $status = $data['status'];

        $submission->update([
            'status' => $status,
            'internal_notes' => $data['internal_notes'] ?: null,
            'follow_up_status' => $data['follow_up_status'] ?: null,
            'follow_up_due_at' => $data['follow_up_due_at'] ?: null,
            'last_contacted_at' => $data['last_contacted_at'] ?: null,
            'resolved_at' => in_array($status, ['resolved', 'closed'], true) ? now() : null,
        ]);

        $this->log->handle(
            $submission->business,
            'feedback.workflow_updated',
            'Updated feedback workflow details.',
            $submission,
            $submission->business->user_id,
            [
                'feedback_submission_id' => $submission->id,
                'status' => $status,
                'follow_up_status' => $submission->follow_up_status,
            ],
        );

        return $submission->refresh();
    }
}
