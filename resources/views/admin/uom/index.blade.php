<x-admin-layout>
	<section>
		<div class="p-6">

			@if (session('status'))
				<div class="text-green-500">{{ session('status') }}</div>
			@endif

			<div class="px-2 flex justify-between mt-3 h-8">
				<h3 class="py-1">Units of Measure (UOM) </h3>
				<a href="{{ route('specification.group.create') }}" class="btn-yt1">Create Category</a>
			</div>
	</section>
	<section>
		<div class="flex flex-col mt-5 rounded border border-gray-200 p-2">
			<table class="">
				<thead class="">
				<tr class="">
					<th class="thc">id</th>
					<th class="thl">
						<span class="block">Name</span>
						<span class="block">Description</span>
						<span class="block">Symbol</span>
						<span class="block">Is Base</span>
					</th>
					<th class="thl flex-1">
						<span class="block">System</span>
						<span class="block">Kind</span></th>
					<th class="thl">Measures</th>
					<th class="thl">Kind</th>
					<th class="thc">System</th>
					<th class="thc">Is Base</th>
					<th class="thc">Measures</th>
					<th class="thc">Action</th>
				</tr>
				</thead>
				<tbody class="">

				@foreach ($uoms as $uom)
					<tr class="hover:bg-stone-100">
						<td class="tdc flex-1">{{ $uom->id }}</td>
						<td class="tdl">
							<span class="block">{{ $uom->name }}</span>
							<span class="block">{{ $uom->description }}</span>
							<span class="block">{{ $uom->symbol }}</span>
							<span class="block">{{ $uom->is_base }}</span>
						</td>
						<td class="tdl">
							<span class="block">{{ $uom->system->code }}</span>
							<span class="block">{{$uom->kind->code }}</span>
						</td>

						<td class="tdl">
						@forelse ( $uom->uomMeasures as $measure)
							<li>{{ $measure->measure->name }} (id {{ $measure->measure->id }})</li>
						@empty
							-
						@endforelse
						</td>

						<td class="tdl">
							@forelse ($uom->uomMeasures as $cmu)
								@foreach (optional($cmu->measure)->modelAssignments ?? [] as $assignment)
									<li> {{ class_basename($assignment->typable_type) }} id {{ $assignment->typable_id }} {{ $assignment->typable->name ?? '—' }}</li>
								@endforeach
							@empty
								<li>—</li>
							@endforelse											</td>
                        	<td class="tdc">
							<a href="{{ route('specification.group.edit', $uom->id ) }}" class="mr-4">Edit</a>
							<a href="{{ url('specifications/'.$uom->id.'/delete') }}" class="mr-4">Delete</a>
							<a href="{{ url('specification-groups/'.$uom->id) }}"
							   class="">View</a>
						</td>
					</tr>
				@endforeach
				</tbody>
			</table>
		</div>
	</section>
</x-admin-layout>