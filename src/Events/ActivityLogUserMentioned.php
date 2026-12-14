<?php

namespace Dcodegroup\ActivityLog\Events;

use Dcodegroup\ActivityLog\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Fired once per mentioned user when a new comment mentions them (including the author
 * mentioning themselves), alongside the mention emails. It fires even if the user has no
 * usable email address. Comment edits do not fire it, matching the emails.
 *
 * It fires after the comment's description has been rewritten with the mention links, so
 * `$activityLog->description` is final; the raw comment text is in `$activityLog->meta`.
 *
 * It is dispatched inside the comment request, after the comment is saved. Make listeners
 * queued (`ShouldQueue`), so a failing listener can't turn a saved comment into an error.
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
