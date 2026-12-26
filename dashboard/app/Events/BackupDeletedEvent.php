<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BackupDeletedEvent
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public string $fileName,
        public string $disk = 'local',
    ) {
    }
}
