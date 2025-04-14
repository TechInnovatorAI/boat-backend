<x-admin-layout>
    <div class="row">
        <div class="col-md-4 col-md-offset-4">
            <div class="login-panel panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">{{ __('Reset Password') }}</h3>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')"/>

                <!-- Validation Errors -->
                <x-auth-validation-errors class="mb-4" :errors="$errors"/>

                <div class="panel-body ">
                    @if(isset($token))
                        <center>
                            <div class="alert alert-danger alert-dismissible hidden">
                                <a href="#" class="close">&times;</a>
                                <span class="flash-msg"></span>
                            </div>
                            <div class="alert alert-success hidden" role="alert">
                                <h4 class="alert-heading">Password Changed successfully!</h4>
                                <p class="mb-0">Go back to login into Puriapp. Thanks</p>
                            </div>
                        </center>
                        <form role="form" id="form" action="{{url('reset-password')}}" method="post">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="token" value="{{$token}}">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Password</label>
                                <input type="password" required="true" class="form-control" id="password"
                                       name="password"
                                       placeholder="Password">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputPassword1">Confirm Password</label>
                                <input type="password" required="true" class="form-control" id="cpassword"
                                       name="confirm_password"
                                       placeholder="New Password">
                            </div>

                            <button type="submit" class="btn btn-lg btn-success btn-block">
                                {{ __('Reset Password') }}
                            </button>
                        </form>
                    @else
                        <div class="alert alert-danger alert-dismissible">
                            {{ __('Invalid or expired reset password token') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    </div>
    <script>
        let rules = JSON.parse('<?php echo $rules ?>');
    </script>
    <script src="{{asset('/js/jquery.min.js')}}"></script>
    <script type="text/javascript" src="{{ asset('js/auth/app-reset-password.js') }}"></script>

</x-admin-layout>