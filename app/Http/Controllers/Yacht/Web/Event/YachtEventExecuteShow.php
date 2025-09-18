<?php

namespace App\Http\Controllers\Yacht\Web\Event;

// use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Yacht;
use App\Models\Event;

class YachtEventExecuteShow
{
    public function __invoke(User $user, Yacht $yacht, Event $event)
    {
        // Eager-load relations for the execute page
        $event->load([
            'eventable',
            'items'   => fn ($q) => $q->orderBy('sort_order')->orderBy('id'),
            'works',
            'effects',
            'template',
            'status',
            'kind',
            'createdBy',
            'assignee',
        ]);

        // Basic progress stats
        $total     = $event->items->count();
        $done      = $event->items->where('status', 'done')->count();
        $pending   = $event->items->where('status', 'pending')->count();
        $failed    = $event->items->where('status', 'failed')->count();
        $na        = $event->items->where('status', 'n/a')->count();

        $progress = [
            'total'   => $total,
            'done'    => $done,
            'pending' => $pending,
            'failed'  => $failed,
            'na'      => $na,
        ];

        return view('yacht.event.execute', [
            'event'    => $event,
            'progress' => $progress,
        ]);
    }
}
