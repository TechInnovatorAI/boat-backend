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

        // Safety: ensure the event is for this yacht
        abort_if(
            $event->eventable_type !== Yacht::class || (int)$event->eventable_id !== (int)$yacht->id,
            404
        );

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
            'items.resultStatus',
            'items.targetable',
            'items.works.performedBy',
            'items.effects.measure',
            'items.effects.valueUom',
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
