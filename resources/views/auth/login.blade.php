@extends('layouts.app')

@section('content')

<div class="row">
  <div class="col-md-4 col-md-offset-4">
    <div class="login-panel panel panel-default" style="box-shadow: 0 0 20px 5px rgb(0 0 0 / 20%);">
			<div class="panel-logo" style="text-align: center; padding: 20px 0 10px;">
				<img src="PURI-Logo.png" alt="PURI logo">
      </div>

      <div class="panel-heading">
        <h3 class="panel-title" style="font-size: 22px; margin-bottom: 10px; text-align: center;">{{ __('Sign in') }}</h3>
      </div>

      <x-auth-session-status class="mb-4" :status="session('status')" />

      <!-- Validation Errors -->
      <x-auth-validation-errors class="mb-4" :errors="$errors" />

      <div class="panel-body" style="min-height: 216px; padding: 15px 15px 0;">
        <form data-toggle="validator" role="form" method="post" class="signIn" action="{{route('login')}}" id="form">
          <fieldset>
            <div class="form-group">
              <input type="hidden" name="_token" value="{{ csrf_token() }}">
              <input class="form-control" placeholder="Email" required="true" name="email" type="text" autofocus>
              <div class="help-block with-errors "></div>
            </div>
            <div class="form-group">
              <input class="form-control" placeholder="Password" required="true" name="password" type="password"
                value="">
              <div class="help-block with-errors "></div>
            </div>
            <!-- Change this to a button or input when using this as a form -->
            <button type="submit" class="btn btn-lg btn-success btn-block">Login</button>
            <div class="text-right">
              <a id="showForgot" style="cursor: pointer; padding: 15px 0; display: block;">{{ __('Forgot password?') }} </a>
            </div>

          </fieldset>
        </form>
        {{ Form::open(array('url' => route('password.email'),'method' =>
        'post',"class"=>"form-horizontal",'role'=>"form",'id'=>'form')) }}
        <div class="forget_template" style="display: none;">
          <fieldset style="padding: 0 !important">
            <div class="form-group" style="margin: 0">
              <input class="form-control" placeholder="Enter your email" required name="email" type="text">
              <div class="help-block with-errors "></div>
              <button type="submit" class="btn btn-lg btn-success btn-block">Send Link</button>
              <button type="reset" id="showForgotBack" class="btn btn-lg btn-warning btn-block">Back</button>
            </div>
            <!-- @error('email')
            <span class="invalid-feedback" role="alert">
              <strong>{{ $message }}</strong>
            </span>
            @enderror -->
          </fieldset>
        </div>
        {{ Form::close() }}
      </div>
    </div>
  </div>
</div>
@endsection