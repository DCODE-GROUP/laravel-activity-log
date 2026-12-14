## CHANGELOG

lists items that might need to run manually.

For upgrading to **4.x** (PHP/Composer package split from Vue frontend), see [UPGRADE.md](./UPGRADE.md).

* 20261214
  Fire `ActivityLogUserMentioned` once per mentioned user when a comment is created.
  The event carries the mentioned `user`, the `activityLog` and the commented `model`, is only fired when a mention
  email is sent (i.e. not when a comment is edited), and fires after the comment's description has been rewritten.
  A user mentioned more than once in the same comment now gets one mention email instead of one per mention.
  A user whose `getActivityLogEmail()` returns several addresses now gets one email per address (it used to throw),
  and empty addresses are skipped.

* 20260728
  Added `activity_log_reactions` table for emoji reactions on activity log comments.
  After updating the package, run:

```bash
php artisan migrate
```

  The migration is auto-loaded from the package (`loadMigrationsFrom`). Fresh installs still get the table via the published create tables stub.

* 20260720
  **4.x** — frontend (Vue/JS/CSS) removed from this Composer package.
  Use [`@dcodegroup-au/vue-activity-log`](https://www.npmjs.com/package/@dcodegroup-au/vue-activity-log) instead.
  Full file-by-file upgrade steps: [UPGRADE.md](./UPGRADE.md).

* 20260615
  Add ability to pass prop `auto-grow-input` prop to auto-grow textarea.

* 20260217
  Add ability to pass a new flag through to show the full comment text and not have to expand it.

* 20250612
  The package provides the following listener:

* **`ActivityLogMessageSentListener`**: Listen to the MessageSent event of the Mailable to create the corresponding
  communication log and activity log
* must also register the event in the **`EventServiceProvider`**

```php

use Dcodegroup\ActivityLog\Listeners\ActivityLogMessageSentListener;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Mail\Events\MessageSent;


class EventServiceProvider extends ServiceProvider
{
    protected $listen = [

        MessageSent::class => [
            ActivityLogMessageSentListener::class,
        ],
    ];
}

```

* 20250509

Added – Support for `extra_models` parameter in the Activity Log API endpoint.
`extra_models`: A comma-separated list of relationship method names to include related models' activities.

When provided, the system will dynamically load specified relationships, and include related models' activities in the
query using `orWhere` clauses.
This enhancement allows for broader and more flexible activity retrieval across related models.

* 20250502

Add index to the `type` column in the `activity_logs` table.

Migration file below

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->index('type');
        });
    }
};
```

```php

* 20250320

The package provides the following events:

* **`ActivityLogCommentCreated`**: This event is fired when an activity log comment is created. The event receives the
  activity log
  instance.
* **`ActivityLogCommentDeleted`**: This event is fired when an activity log comment is deleted. The event receives the
  activity log instance.
* **`ActivityLogCommentUpdated`**:  This event is fired when an activity log comment is update. The event receives the
  activity log instance.
* **`ActivityLogCommunicationRead`**:  This event is fired when an communication log is marked read. The event receives
  the
  activity log instance.


* 20250317

Ensure these pacakges are in `package.json`

```json
...
"floating-vue": "^5.2.2",
"vue-markdown-render": "^2.1.1",
"@dcodegroup/vue-mention": "^0.0.2",
```

* 20250313

Ensure these pacakges are in `package.json`

```json
...
"floating-vue": "^2.0.0-beta.1",
"vue-markdown-render": "^2.1.1",
"@dcodegroup/vue-mention": "^0.0.1",
```

* 20240618
  Added the exception block to the language file.

```php
    'exceptions' => [
        'model_key' => 'No model key has been found for :model',
    ],

````

*20240221
Might need a local migration to add title to the local app.

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->string('title')->nullable()->default('make a change');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropColumn('title');
        });
    }
};
```
