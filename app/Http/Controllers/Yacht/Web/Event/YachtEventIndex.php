<?php

namespace App\Http\Controllers\Yacht\Web\Event;

use App\Models\User;
use App\Models\Yacht;
use App\Models\YachtEvent;
use App\Models\YachtSystemNode;

class YachtEventIndex
{
    public function __invoke(User $User, Yacht $yacht)
    {
        $userId = auth()->id();
        $yachtId = $yacht->id;

        $events = YachtEvent::whereHasMorph(
            'eventable',
            [YachtSystemNode::class, Yacht::class],
            function ($q, $type) use ($yachtId) {
                if ($type === YachtSystemNode::class) {
                    $q->where('yacht_id', $yachtId);
                } elseif ($type === Yacht::class) {
                    $q->whereKey($yachtId);
                }
            }
        )
            ->with([
                'kind:id,name',
                'status:id,name',
                'checkItems:id,event_id,label,required,result_status_id,comment,sort_order',
                // optionally:
                // 'works:id,event_id,action,description,planned,started_at,completed_at,performed_by',
                // 'effects:id,event_id,catalog_measure_id,op,value,value_uom_id,value_base,measured_before_base,measured_after_base,note',
            ])
            ->latest('started_at')
            ->get();

        $events2 = $events->map(function ($event) {
            return [
                'id'        => $event->id,
                'title'     => $event->title,
                'kind'      => optional($event->kind)->name,
                'status'    => optional($event->status)->name,
                'eventable' => [
                    'type' => class_basename($event->eventable_type),
                    'id'   => $event->eventable_id,
                    'name' => $event->eventable->node ?? null,
                ],
                'started_at'    => $event->started_at, // if you want status label
                'completed_at'    => $event->started_at, // if you want status label
                'check_items' => $event->checkItems
                    ->sortBy('sort_order')
                    ->values()
                    ->map(function ($ci) {
                        return [
                            'id'               => $ci->id,
                            'label'            => $ci->label,
                            'required'         => (bool) $ci->required,
                            'result_status_id' => $ci->result_status_id,
                            'comment'          => $ci->comment,
                            'sort_order'       => $ci->sort_order,
                        ];
                    })->all(),
                // optionally include counts for UI badges:
                'check_items_count' => $event->checkItems->count(),
            ];
        })->toArray();

        return view('yacht.event.index', [
            'events' => $events2,
            'yacht' => $yacht,
            'user' => $User,
        ]);
    }
}
