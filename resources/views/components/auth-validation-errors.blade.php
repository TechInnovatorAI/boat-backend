@props(['errors'])

@if ($errors->any())
<div {{ $attributes }}>
  <div class="alert alert-danger" style="border-radius: 0">
    <ul class="m-0 p-0" style="list-style-type: none; padding: 0; text-align: center;">
      @foreach ($errors->all() as $error)
      <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
</div>
@endif