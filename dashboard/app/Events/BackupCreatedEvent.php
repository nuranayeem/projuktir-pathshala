<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BackupCreatedEvent
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public string $type,
        public string $disk,
        public ?string $filePath = null,
        public ?int $sizeBytes = null,
    ) {
    }
}
