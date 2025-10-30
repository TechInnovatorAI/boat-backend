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

class YachtChecklistSelectSubmit
{
    public function __invoke(User $user, Yacht $yacht, Request $request)
    {
        $data = $request->validate([
         //   'yacht_id'        => ['required','integer','exists:yachts,id'],
            'checklist_id'    => ['required','integer','exists:catalog_checklists,id'],
            // optional metadata from the form:
          //  'title'           => ['nullable','string','max:255'],
            //  'scheduled_at'    => ['nullable','date'],   // if you schedule events
            // 'notes'           => ['nullable','string'],
        ]);

//        $yachtId     = (int) $data['yacht_id'];
        $yachtId     = (int) $yacht->id;
        $templateId  = (int) $data['checklist_id'];

        $template = Checklist::query()
            ->with([
//                'items',
                'items' => function ($q) { $q->orderBy('sort_order')->orderBy('id');},
                // include if you support these on the template
               // 'works',
               // 'effects',
            ])
            ->findOrFail($templateId);

        $yacht = Yacht::findOrFail($yachtId);

        $event = DB::transaction(function () use ($yacht, $template, $data) {
            // 1) Create the event
            $event = Event::create([
                'eventable_type'      => Yacht::class,
                'eventable_id'        => $yacht->id,
                'template_id'         => $template->id,           // keep the link to the source template
                'title'               => $data['title'] ?? ($template->name ?? 'Checklist Event'),
                'status_id'           => 1, // Assessment
                'scheduled_at'        => $data['scheduled_at'] ?? null,
                'started_at'          => null,
                'completed_at'        => null,
                'notes'               => $data['notes'] ?? null,
                'event_type'          => 'checklist',             // if you differentiate types
            ]);

            // 2) Clone template items → runtime check items
            $now = now();
            $rows = [];
            foreach ($template->items as $i => $item) {
                $rows[] = [
                    'event_id'        => $event->id,
                     // 'template_item_id'      => $item->id,          // traceability TO DO

                    // 'title'                 => $item->title ?? null,
                    'label'           => $item->description ?? null,
                    'required'              => (bool)($item->required ?? false),
                  //  'expected_value'        => $item->expected_value ?? null,
                 //   'input_type'            => $item->input_type ?? 'checkbox', // text/number/checkbox/etc.
                    'result_status_id'      => 1,          // assessment
                    // 'result_value'          => null,
                    'comment'                 => null,
                    'sort_order'            => $item->sort_order ?? ($i + 1),
                    'created_at'            => $now,
                    'updated_at'            => $now,
                ];
            }

            if (!empty($rows)) {
                // bulk insert for speed
                EventCheckItem::insert($rows);
            }

            // 3) Optionally stub Works/Effects if your template defines them
            if (method_exists($template, 'works') && $template->works && $template->works->count()) {
                $workRows = [];
                foreach ($template->works as $w) {
                    $workRows[] = [
                        'yacht_event_id' => $event->id,
                        'template_work_id' => $w->id,
                        'title'         => $w->title ?? null,
                        'status'        => 'pending',
                        'assigned_to'   => null,
                        'notes'         => null,
                        'created_at'    => $now,
                        'updated_at'    => $now,
                    ];
                }
                if ($workRows) {
                    EventWork::insert($workRows);
                }
            }

            if (method_exists($template, 'effects') && $template->effects && $template->effects->count()) {
                $effectRows = [];
                foreach ($template->effects as $e) {
                    $effectRows[] = [
                        'yacht_event_id'   => $event->id,
                        'template_effect_id' => $e->id,
                        'title'            => $e->title ?? null,
                        'status'           => 'open',
                        'severity'         => $e->severity ?? null,
                        'notes'            => null,
                        'created_at'       => $now,
                        'updated_at'       => $now,
                    ];
                }
                if ($effectRows) {
                    EventEffect::insert($effectRows);
                }
            }

            return $event;
        });

        return redirect()
            ->route('yacht.event.execute', ['user' => $user->id, 'yacht' => $yacht->id, 'event' => $event->id])
            ->with('success', 'Checklist event created.');

    }
}

/*
return redirect()->route('yacht.checklist.show', [
    'user'      => $user->id,
    'yacht'     => $yacht->id,
    'checklist' => $data['checklist_id'],
]);
*/
