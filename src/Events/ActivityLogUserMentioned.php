<?php

namespace Dcodegroup\ActivityLog\Events;

use Dcodegroup\ActivityLog\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Fired once per mentioned user when a new comment mentions them, alongside the mention
 * email. Comment edits do not fire it, matching the email.
 *
 * It fires after the comment's description has been rewritten with the mention links, so
 * `$activityLog->description` is final; the raw comment text is in `$activityLog->meta`.
 */
class ActivityLogUserMentioned
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(
        public readonly Model $user,
        public readonly ActivityLog $activityLog,
        public readonly Model $model,
    ) {}
}
