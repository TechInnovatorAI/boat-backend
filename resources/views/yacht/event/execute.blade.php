<x-user-layout>
    <div class="px-6 py-6 space-y-6">
        {{-- Header --}}
        <div class="flex items-start justify-between">
            <div>
                <a href="{{ url()->previous() }}" class="text-sm text-gray-500 hover:text-gray-700">&larr; Back</a>
                <h1 class="mt-2 text-2xl font-semibold tracking-tight">
                    {{ $event->title ?? 'Checklist Event' }}
                </h1>
                <div class="mt-2 flex flex-wrap items-center gap-3 text-sm text-gray-600">
                    @if($event->kind)
                        <span class="inline-flex items-center rounded-full border px-2 py-0.5">
                            Kind: {{ $event->kind->name }}
                        </span>
                    @endif
                    @if($event->status)
                        <span class="inline-flex items-center rounded-full border px-2 py-0.5">
                            Status: {{ $event->status->name }}
                        </span>
                    @endif
                    @if($event->eventable)
                        <span class="inline-flex items-center rounded-full border px-2 py-0.5">
                            On: {{ class_basename($event->eventable_type) }} #{{ $event->eventable_id }}
                        </span>
                    @endif
                    @if($event->createdBy)
                        <span class="inline-flex items-center rounded-full border px-2 py-0.5">
                            Created by: {{ $event->createdBy->name ?? ('User #'.$event->created_by) }}
                        </span>
                    @endif
                    @if($event->assignee)
                        <span class="inline-flex items-center rounded-full border px-2 py-0.5">
                            Assigned to: {{ $event->assignee->name ?? ('User #'.$event->assigned_to) }}
                        </span>
                    @endif
                </div>
                @if($event->notes)
                    <p class="mt-3 max-w-3xl text-gray-700">{{ $event->notes }}</p>
                @endif
            </div>

            {{-- Simple progress card --}}
            <div class="rounded-2xl border bg-white p-4 shadow">
                <div class="text-sm text-gray-500">Progress</div>
                <div class="mt-2 text-3xl font-semibold">
                    {{ $progress['done'] }}/{{ $progress['total'] }}
                </div>
                <div class="mt-2 text-xs text-gray-500 space-x-3">
                    <span>Pending: {{ $progress['pending'] }}</span>
                    <span>Failed: {{ $progress['failed'] }}</span>
                    <span>N/A: {{ $progress['na'] }}</span>
                </div>
            </div>
        </div>

        {{-- Items table (now shows per-item works/effects) --}}
        <div class="rounded-2xl border bg-white shadow">
            <div class="border-b px-6 py-4">
                <h2 class="text-lg font-medium">Checklist Items</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">#</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Item</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Required</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Works</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Effects</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Notes</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse ($event->items as $idx => $item)
                        <tr class="align-top hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $item->sort_order ?? ($idx + 1) }}</td>

                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $item->label ?? '—' }}</div>
                                @if($item->targetable)
                                    <div class="text-xs text-gray-500">
                                        Target: {{ class_basename($item->targetable_type) }} #{{ $item->targetable_id }}
                                    </div>
                                @endif
                            </td>

                            <td class="px-6 py-4">
            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ ($item->required ?? false) ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-50 text-gray-600 border' }}">
              {{ ($item->required ?? false) ? 'Required' : 'Optional' }}
            </span>
                            </td>

                            <td class="px-6 py-4">
                                @php $statusName = optional($item->resultStatus)->name ?? 'Pending'; @endphp
                                <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium
              @switch(Str::lower($statusName))
                @case('done') bg-emerald-50 text-emerald-700 border-emerald-200 @break
                @case('failed') bg-rose-50 text-rose-700 border-rose-200 @break
                @case('n/a') bg-gray-50 text-gray-600 border-gray-200 @break
                @default bg-amber-50 text-amber-700 border-amber-200
              @endswitch">
              {{ $statusName }}
            </span>
                            </td>

                            <td class="px-6 py-4 text-sm">
                                <div class="font-medium">{{ $item->works->count() }} work{{ $item->works->count() === 1 ? '' : 's' }}</div>
                                @if($item->works->isNotEmpty())
                                    <ul class="mt-1 space-y-1 text-xs text-gray-600">
                                        @foreach($item->works as $w)
                                            <li class="flex items-center justify-between">
                                                <span>{{ $w->description ?? '—' }}</span>
                                                <span class="text-[11px] text-gray-500">
                      @if($w->started_at) started {{ $w->started_at->diffForHumans() }} @endif
                                                    @if($w->completed_at) • done {{ $w->completed_at->diffForHumans() }} @endif
                    </span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-sm">
                                <div class="font-medium">{{ $item->effects->count() }} effect{{ $item->effects->count() === 1 ? '' : 's' }}</div>
                                @if($item->effects->isNotEmpty())
                                    <ul class="mt-1 space-y-1 text-xs text-gray-600">
                                        @foreach($item->effects as $fx)
                                            <li class="flex items-center justify-between">
                    <span>
                      {{ optional($fx->catalogMeasure)->name ?? '—' }}
                        @if(!is_null($fx->value))
                            — {{ $fx->value }} {{ optional($fx->valueUom)->symbol }}
                        @endif
                    </span>
                                                <span class="text-[11px] text-gray-500">
                      @if(!is_null($fx->measured_after_base)) after*: {{ $fx->measured_after_base }}
                                                    @endif
                    </span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-sm text-gray-700">{{ $item->comment ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-sm text-gray-500">No items found on this event.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

</x-user-layout>
