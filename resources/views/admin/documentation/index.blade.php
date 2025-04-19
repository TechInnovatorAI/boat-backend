@extends('layouts.main')
@section('page')
<style>
  #adminTable_filter {
    display: none;
  }

  .mb-2 {
    margin-bottom: 1rem;
  }
</style>
<div id="page-wrapper">
  <div class="row">
    <div class="col-lg-12">
      <h1 class="page-header"></h1>
    </div>
  </div>
  <div class="row">
    <div class="col-lg-12">
      <x-auth-session-status class="mb-4" :status="session('status')" />

      <!-- Validation Errors -->
      <x-auth-validation-errors class="mb-4" :errors="$errors" />
      <div class="panel panel-default">
        <div class="panel-heading">
          <b> Documentations ({{ucfirst($branch)}}) </b>
        </div>
        <input type="hidden" name="_token" value="{{ csrf_token() }}" id="csrf_id">
        <!-- /.panel-heading -->
        <div class="panel-body">
          <x-auth-validation-errors class="mb-4" :errors="$errors" />
          <div>
            <div class="row mb-2">
              <div class="col-md-3">
                <label for="">Search</label>
                <input id="search" type="text" class="form-control">
              </div>
              <div class="col-md-3">
                <label for="">Filter by Tags</label>
                <select id="filter_by_tag" name="filter_by_tag" class="form-control">
                  <option value="">Select Tag</option>
                  @foreach($tags as $tag)
                  <option value="{{$tag->tag}}">{{$tag->tag}}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <table class="table table-striped table-bordered table-hover" id="adminTable">
              <thead>
                <tr>
                  <th>Title</th>
                  <th>Folder</th>
                  <th>Tag</th>
                  <th>Action</th>
                </tr>
              </thead>
            </table>
          </div>
        </div>
        <!-- /.panel-body -->
      </div>
      <!-- /.panel -->
    </div>
    <!-- /.col-lg-12 -->
  </div>
</div>
<input type="hidden" name="_token" id="csrf_id" value="{{ csrf_token() }}">
<script>
  let branch = "{{$branch}}";
</script>
<script src="{{asset('js/documentation/list.js')}}"></script>
@endsection
@section('foot')
@endsection