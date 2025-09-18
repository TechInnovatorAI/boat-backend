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

        {{-- Items table --}}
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
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Expected</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Input</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Required</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Result</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Notes</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse ($event->items as $idx => $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $item->sort_order ?? ($idx+1) }}</td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $item->title ?? $item->label ?? '—' }}</div>
                                @if(!empty($item->description))
                                    <div class="text-sm text-gray-500">{{ $item->description }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $item->expected_value ?? '—' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $item->input_type ?? 'checkbox' }}</td>
                            <td class="px-6 py-4">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ ($item->required ?? false) ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-50 text-gray-600 border' }}">
                                        {{ ($item->required ?? false) ? 'Required' : 'Optional' }}
                                    </span>
                            </td>
                            <td class="px-6 py-4">
                                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium
                                        @switch($item->status)
                                            @case('done') bg-emerald-50 text-emerald-700 border-emerald-200 @break
                                            @case('failed') bg-rose-50 text-rose-700 border-rose-200 @break
                                            @case('n/a') bg-gray-50 text-gray-600 border-gray-200 @break
                                            @default bg-amber-50 text-amber-700 border-amber-200
                                        @endswitch">
                                        {{ $event->status->name ?? 'error' }}
                                    </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $item->result_value ?? '—' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $item->notes ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-sm text-gray-500">No items found on this event.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Optional: Works & Effects --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="rounded-2xl border bg-white shadow">
                <div class="border-b px-6 py-4">
                    <h2 class="text-lg font-medium">Works</h2>
                </div>
                <ul class="divide-y divide-gray-100">
                    @forelse($event->works as $work)
                        <li class="px-6 py-4">
                            <div class="flex items-start justify-between">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $work->title ?? ('Action #'.$work->id) }}</div>
                                    @if($work->description)
                                        <p class="text-sm text-gray-600 mt-1">{{ $work->description }}</p>
                                    @endif
                                    <div class="mt-2 text-xs text-gray-500 space-x-3">
                                        <span>Status: {{ $work->status ?? 'pending' }}</span>
                                        @if($work->performed_by) <span>By: #{{ $work->performed_by }}</span> @endif
                                    </div>
                                </div>
                                <div class="text-xs text-gray-500 text-right space-y-1">
                                    @if($work->started_at) <div>Started: {{ $work->started_at }}</div> @endif
                                    @if($work->completed_at) <div>Done: {{ $work->completed_at }}</div> @endif
                                </div>
                            </div>
                        </li>
                    @empty
                        <li class="px-6 py-6 text-sm text-gray-500">No works.</li>
                    @endforelse
                </ul>
            </div>

            <div class="rounded-2xl border bg-white shadow">
                <div class="border-b px-6 py-4">
                    <h2 class="text-lg font-medium">Effects</h2>
                </div>
                <ul class="divide-y divide-gray-100">
                    @forelse($event->effects as $fx)
                        <li class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $fx->title ?? ('Effect #'.$fx->id) }}</div>
                            @if($fx->notes)
                                <p class="text-sm text-gray-600 mt-1">{{ $fx->notes }}</p>
                            @endif
                            <div class="mt-2 text-xs text-gray-500 space-x-3">
                                @if(!is_null($fx->severity)) <span>Severity: {{ $fx->severity }}</span> @endif
                                @if(!is_null($fx->value)) <span>Value: {{ $fx->value }} {{ optional($fx->valueUom)->symbol }}</span> @endif
                                @if(!is_null($fx->measured_before_base)) <span>Before*: {{ $fx->measured_before_base }}</span> @endif
                                @if(!is_null($fx->measured_after_base)) <span>After*: {{ $fx->measured_after_base }}</span> @endif
                            </div>
                        </li>
                    @empty
                        <li class="px-6 py-6 text-sm text-gray-500">No effects.</li>
                    @endforelse
                </ul>
                <div class="px-6 py-3 text-xs text-gray-400">* base units</div>
            </div>
        </div>
    </div>
</x-user-layout>
