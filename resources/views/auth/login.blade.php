<x-layout-public>

    <div class="row">
        <div class="col-md-4 col-md-offset-4">
            <div class="login-panel panel panel-default">
                <div class="panel-heading">
                    <h3>Sign in to CAT0</h3>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')"/>

                <!-- Validation Errors -->
                <x-auth-validation-errors class="mb-4" :errors="$errors"/>

                <div class="panel-body" style="min-height: 216px; padding: 15px 15px 0;">
                    <form data-toggle="validator" role="form" method="post" class="signIn" action="{{route('login')}}"
                          id="form">
                        <fieldset>
                            <div class="form-group">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <input placeholder="Enter email" required="true" name="email" type="text" autofocus>
                                <div class="help-block with-errors "></div>
                            </div>
                            <div class="form-group">
                                <input placeholder="Password" required="true" name="password" type="password"
                                       value="">
                                <div class="help-block with-errors "></div>
                            </div>
                            <!-- Change this to a button or input when using this as a form -->
                            <button type="submit">Login</button>
                            <div class="text-right">
                                <a id="showForgot"
                                   style="cursor: pointer; padding: 15px 0; display: block;">{{ __('Forgot password?') }} </a>
                            </div>

                        </fieldset>
                    </form>
                    <form> action="{{ route('password.email') }}" 'method'="POST"
                        <div class="forget_template" style="display: none;">
                            <fieldset style="padding: 0 !important">
                                <div class="form-group" style="margin: 0">
                                    <input placeholder="Enter your email" required name="email" type="text">
                                    <div class="help-block with-errors "></div>
                                    <button type="submit" class="btn"
                                    ">Send Link</button>
                                    <button type="reset" id="showForgotBack" class="btn btn-lg btn-warning btn-block">
                                        Back
                                    </button>
                                </div>
                                <!-- @error('email')
                                <span class="invalid-feedback" role="alert">
                                  <strong>{{ $message }}</strong>
            </span>
            @enderror -->
                            </fieldset>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</x-layout-public>