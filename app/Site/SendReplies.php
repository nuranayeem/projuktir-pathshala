<?php

namespace App\Site;

use Illuminate\Console\Command;

/* A cron job starts this every minute: docs/site/README.md */
class SendReplies extends Command
{
    protected $signature = 'site:send-replies';

    protected $description = 'Send the planned answers to the messages of the website';

    public function handle(): int
    {
        $sent = Reply::sendDue();
        if ($sent > 0) {
            $this->info("$sent sent");
        }

        return self::SUCCESS;
    }
}
