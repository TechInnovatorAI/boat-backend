<table class="table">
  @foreach($assays as $assay)
  <tr>
    <td> {{ $assay->assay_label }} </td>
    <td class="text-center ">
      <div class="bgColored" style="background-color:{{$assay->background_color}}">
        {{ $assay->value }}
      </div>
    </td>
    <td> {{ isset($assay->uom->name) ? $assay->uom->name : '' }} </td>
  </tr>
  @endforeach
</table>