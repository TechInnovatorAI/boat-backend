<x-admin-layout>
	<section>
		<div class="p-6">

			@if (session('status'))
				<div class="text-green-500">{{ session('status') }}</div>
			@endif

			<div class="px-2 flex justify-between mt-3 h-8">
				<h3 class="py-1">Specification Node Type Measure </h3>
				<a href="{{ route('specification.group.create') }}" class="btn-yt1">Create Category</a>
			</div>
	</section>
	<section>
		<div class="flex flex-col mt-5 rounded border border-gray-200 p-2">
			<table class="">
				<thead class="">
				<tr class="">
					<th class="thc">id</th>
					<th class="thl">Name</th>
					<th class="thl">Description</th>
					<th class="thl">Measures</th>
					<th class="thc">Action</th>
				</tr>
				</thead>
				<tbody class="">
						<td class="tdl">
						@foreach ($measures as $m)
								<tr class="hover:bg-stone-100">
						<td class="tdc flex-1">{{ $m->id }}</td>
						<td class="tdl">{{ $m->name }}</td>
						<td class="tdl">{{ $m->description }}</td>
						<td class="tdl">
							@forelse ( $m->measureModels as $mm)
									<li>{{ $mm->measure->name }} (
								@php($uoms = $mm->measure->allowedUoms)
								@if ($uoms->isNotEmpty())
										@foreach ($uoms as $uom)
											 {{ $uom->symbol }}
										@endforeach
									) </li>
								@else
									<span class="text-gray-500">—</span>
									@endif

									@empty

								-
							@endforelse
						</td>
						<td class="tdc">
							<a href="{{ route('specification.group.edit', $m->id ) }}" class="mr-4">Edit</a>
							<a href="{{ url('specifications/'.$m->id.'/delete') }}" class="mr-4">Delete</a>
							<a href="{{ url('specification-groups/'.$m->id) }}"
							   class="">View</a>
						</td>
						@endforeach


</tbody>
</table>
</div>
</section>
</x-admin-layout>