<?php

namespace App\Events;

use App\Models\LiveClass;
use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class StudentJoinedLiveClass
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public LiveClass $liveClass,
        public User $student,
        public string $source = 'web',
    ) {}
}

