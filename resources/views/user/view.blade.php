@extends('layouts.main')
@section('page')
    @php
        $userName = '';

        if (isset($user->first_name)) {
            $userName = $user->first_name;
        }

        if (isset($user->last_name)) {
            $userName = $user->last_name;
        }

        if (isset($user->first_name) && isset($user->last_name)) {
            $userName = $user->first_name . ' ' . $user->last_name;
        }

        if (isset($user->display_name) && !$userName) {
            $userName = $user->display_name;
        }
    @endphp

    <div id="page-wrapper">
        <div class="breadcrumb">
            <a href="/dashboard">Home</a> > <a href="/customers/list">Customers</a> > <a href="#">View {{$userName}}
                user</a>
        </div>
        <!-- /.row -->
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-body">
                        <x-auth-session-status class="mb-4" :status="session('status')"/>

                        <!-- Validation Errors -->
                        <x-auth-validation-errors class="mb-4" :errors="$errors"/>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-12" style="margin-bottom: 8px">
                                        <h2 style="display: inline">View {{$userName}} user</h2>

                                        <!-- @if (!$user)
                                        @endif -->
                                    </div>
                                </div>
                                <hr>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="user-details">
                                            <div class="user-label">ID</div>
                                            <div class="user-separator">:</div>
                                            <div class="user-value">{{isset($user->ID) ? $user->ID : ''}}</div>
                                        </div>

                                        <div class="user-details">
                                            <div class="user-label">User status</div>
                                            <div class="user-separator">:</div>
                                            <div class="user-value">{{isset($user->user_status) ? ($user->user_status ? 'Active' : 'Inactive') : ''}}</div>
                                        </div>

                                        <div class="user-details">
                                            <div class="user-label">Title</div>
                                            <div class="user-separator">:</div>
                                            <div class="user-value">{{isset($user->title) ? $user->title : ''}}</div>
                                        </div>

                                        <div class="user-details">
                                            <div class="user-label">First name</div>
                                            <div class="user-separator">:</div>
                                            <div class="user-value">{{isset($user->first_name) ? $user->first_name : ''}}</div>
                                        </div>

                                        <div class="user-details">
                                            <div class="user-label">Last name</div>
                                            <div class="user-separator">:</div>
                                            <div class="user-value">{{isset($user->last_name) ? $user->last_name : ''}}</div>
                                        </div>

                                        <div class="user-details">
                                            <div class="user-label">Display name</div>
                                            <div class="user-separator">:</div>
                                            <div class="user-value">{{isset($user->display_name) ? $user->display_name : ''}}</div>
                                        </div>

                                        <div class="user-details">
                                            <div class="user-label">Sign in method</div>
                                            <div class="user-separator">:</div>
                                            <div class="user-value">{{isset($user->signin_method) ? ucfirst($user->signin_method) : ''}}</div>
                                        </div>

                                        <div class="user-details">
                                            <div class="user-label">User email</div>
                                            <div class="user-separator">:</div>
                                            <div class="user-value">{{isset($user->email) ? $user->email : ''}}</div>
                                        </div>

                                        <div class="user-details">
                                            <div class="user-label">Social temporary email</div>
                                            <div class="user-separator">:</div>
                                            <div class="user-value">{{isset($user->social_temp_email) ? $user->social_temp_email : ''}}</div>
                                        </div>

                                        <div class="user-details">
                                            <div class="user-label">Social id</div>
                                            <div class="user-separator">:</div>
                                            <div class="user-value">{{isset($user->social_id) ? $user->social_id : ''}}</div>
                                        </div>

                                        <div class="user-details">
                                            <div class="user-label">Date of Birth</div>
                                            <div class="user-separator">:</div>
                                            <div class="user-value">{{isset($user->dob) ? date_format(date_create($user->dob),"d M Y") : ''}}</div>
                                        </div>

                                        <div class="user-details">
                                            <div class="user-label">Country</div>
                                            <div class="user-separator">:</div>
                                            <div class="user-value">{{isset($user->country) ? $user->get_country->name : ''}}</div>
                                        </div>

                                        <div class="user-details">
                                            <div class="user-label">Gender</div>
                                            <div class="user-separator">:</div>
                                            <div class="user-value">{{isset($user->gender) ? $user->gender : ''}}</div>
                                        </div>

                                        <div class="user-details">
                                            <div class="user-label">Phone</div>
                                            <div class="user-separator">:</div>
                                            <div class="user-value">{{isset($user->phone) ? $user->phone : ''}}</div>
                                        </div>

                                        <div class="user-details">
                                            <div class="user-label">Favourite language</div>
                                            <div class="user-separator">:</div>
                                            <div class="user-value">{{isset($user->favourite_language) ? $user->favouriteLanguageData->name : ''}}</div>
                                        </div>

                                        <div class="user-details">
                                            <div class="user-label">Email verified at</div>
                                            <div class="user-separator">:</div>
                                            <div class="user-value">{{isset($user->email_verified_at) ? $user->email_verified_at : ''}}</div>
                                        </div>

                                        <div class="user-details">
                                            <div class="user-label">Created at</div>
                                            <div class="user-separator">:</div>
                                            <div class="user-value">{{isset($user->created_at) ? $user->created_at : ''}}</div>
                                        </div>

                                        <div class="user-details">
                                            <div class="user-label">Updated at</div>
                                            <div class="user-separator">:</div>
                                            <div class="user-value">{{isset($user->updated_at) ? $user->updated_at : ''}}</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <br>
                                        <div class="form-group">
                                            <label>Tokens</label>
                                            <hr>
                                            <br>
                                            @if (count($tokens) > 0)
                                                <div>
                                                    @foreach ($tokens as $key => $input)
                                                        <div><b>{{$input->created_at}}</b> - {{$input->name}}</div>
                                                    @endforeach
                                                </div>
                                            @else
                                                <div>No logs</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <!-- /.row (nested) -->
                    </div>
                    <!-- /.panel-body -->
                </div>
                <!-- /.panel -->
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
    </div>
    <input type="hidden" name="_token" value="{{ csrf_token() }}" id="csrf_id">
@endsection
@section('foot')
@endsection