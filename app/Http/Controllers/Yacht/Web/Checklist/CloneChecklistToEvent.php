<?php

namespace App\Http\Controllers\Yacht\Web\Checklist;

use App\Models\Checklist;
use App\Models\User;
use App\Models\Yacht;
use App\Models\Event;
use App\Models\EventCheckItem;
use App\Models\EventEffect;
use App\Models\EventWork;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CloneChecklistToEvent
{
    public function __invoke(User $user, Yacht $yacht, Checklist $checklist)
    {
        $checklist->load(['items' => fn($q) => $q->orderBy('sort_order')->orderBy('id')]);
        $now = now();

        $event = DB::transaction(function () use ($yacht, $checklist, $user, $now) {
            // 1) Create the event
            $event = Event::create([
                'eventable_type'      => Yacht::class,
                'eventable_id'        => $yacht->id,
                'event_kind_id'       => 2, // Inspect
                'title'               => $checklist->name ?? 'Checklist Event',
                'status_id'           => 1, // Assessment
                'checklist_id'        => $checklist->id,           // keep the link to the source template
                'created_by'          => auth()->id(),
                'assigned_to'         => auth()->id(),
                'notes'               => null,
                'started_at'          => $now,
            ]);

            // 2) Clone template items → runtime check items
            foreach ($checklist->items as $i => $item) {
                $eci = EventCheckItem::create([
                    'event_id' => $event->id,
                    'checklist_item_id' => $item->id,
                    'targetable_type' => $item->targetable_type, // carries template’s target if any
                    'targetable_id' => $item->targetable_id,
                    'label' => $item->label ?? null,
                    'required' => (bool)($item->required ?? false),
                    'result_status_id' => 1,          // assessment
                    'comment' => $item->description ?? null,
                    'sort_order' => $item->pivot->sort_order ?? ($i + 1),
               //     'created_at' => $now,
               //     'updated_at' => $now,
                ]);

                // Clone works
/*
                $checklist->loadMissing([
                    'items' => fn($q) => $q->orderBy('sort_order')->orderBy('id'),
                    'works',
                    'effects',
                ]);
*/
                EventWork::updateOrCreate(
                    [
                        'event_id' => $event->id,
                        'event_check_item_id' => $eci->id,
                    ],
                    [
                        'action_id' => 1, // test
                        'description' => 'to do',
                        'planned' => false,
                        'started_at' => $now,
                        'completed_at' => null,
                        'performed_by' => $user->id,
                    ]
                );

                // FORCE UPDATE: one effect row per item+measure (if defined)
                if (!empty($item->catalog_measure_id)) {
                    EventEffect::updateOrCreate(
                        [
                            'event_id'            => $event->id,
                            'event_check_item_id' => $eci->id,
                            'catalog_measure_id'  => $item->catalog_measure_id,
                        ],
                        [
                            'op'                   => 'set',    // default; adjust if you have template op
                            'value'                => 0,
                            'value_uom_id'         => null,
                            'value_base'           => 0,       // NOT NULL in schema
                            'measured_before_base' => null,
                            'measured_after_base'  => null,
                            'note'                 => null,
                        ]
                    );
                }
            }

            return $event;
        });

        return redirect()
            ->route('yacht.event.execute', ['user' => $user->id, 'yacht' => $yacht->id, 'event' => $event->id])
            ->with('success', 'Checklist event created.');

    }
}