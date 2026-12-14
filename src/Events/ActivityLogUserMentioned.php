<?php

namespace Dcodegroup\ActivityLog\Events;

use Dcodegroup\ActivityLog\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Fired once per mentioned user when a new comment mentions them, at the same point the
 * mention email is queued. Comment edits do not fire it, matching the email.
 *
 * Synchronous listeners run before the comment's description is rewritten with the
 * mention links, so read the raw comment from `$activityLog->meta`. Queued listeners
 * re-fetch the model and see the final description.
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
