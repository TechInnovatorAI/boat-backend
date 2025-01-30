@props(['status'])

@if ($status)
<div {{ $attributes->merge(['class' => 'alert alert-danger']) }}>
  {{ $status }}
</div>
@endif

@if(Session::has('message'))
<p class="alert {{ Session::get('alert-class', 'alert-info') }}">{{ Session::get('message') }}</p>
@endif