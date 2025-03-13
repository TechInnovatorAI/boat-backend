<x-admin-layout>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"></h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <div class="row">
            <div class="col-lg-12">
                <x-auth-session-status class="mb-4" :status="session('status')"/>

                <!-- Validation Errors -->
                <x-auth-validation-errors class="mb-4" :errors="$errors"/>
                <div class="panel panel-default">
                    <div class="flex">
                        <b class="flex-1">Users</b>
                        <a class="btn" href="/users/create">Create</a>
                        <a class="btn" href="{{ route('users.create') }}">Create</a>

                    </div>
                    <div>
                    </div>
                    <input type="hidden" name="_token" value="{{ csrf_token() }}" id="csrf_id">
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <x-auth-validation-errors class="mb-4" :errors="$errors"/>
                        <div>
                            {{ $users->links() }}            <!-- /.col-lg-12 -->

                            <table class="" id="adminTable">
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Signin Method</th>
                                    <th>DOB</th>
                                    <th>Email</th>
                                    <th>Social Id</th>
                                    <th>Country</th>
                                    <th>Language</th>
                                    <th>Status</th>
                                    <th>Registration Date</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($users as $user)
                                    <tr class="">
                                        <td class="grow td-left">{{ $user->ID }}</td>
                                        <td class="grow td-left">{{ $user->first_name }}</td>
                                        <td class="grow td-left">{{ $user->last_name }}</td>
                                        <td class="grow td-left">{{ $user->signin_method }}</td>
                                        <td class="grow td-left">{{ $user->dob }}</td>
                                        <td class="grow td-left">{{ $user->email }}</td>
                                        <td class="grow td-left">{{ $user->social_id }}</td>
                                        <td class="grow td-left">{{ $user->country->name }}</td>
                                        <td class="grow td-left">{{ $user->language->name }}</td>
                                        <td class="grow td-left">{{ $user->user_status }}</td>
                                        <td class="grow td-left">{{ $user->user_registered }}</td>
                                        <td class="grow td-left">{{ $user->language->name }}</td>
                                        <td><a class="btn" href="{{ route('user.show', $user->ID) }}">View</a></td>
                                        <td><a class="btn" href="{{ url('user/'.$user->ID.'/edit/') }}">Edit</a></td>
                                        <td><a class="btn" href="{{ url('user/'.$user->ID.'/delete/') }}">Delete</a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- /.panel-body -->
                </div>
                <!-- /.panel -->
            </div>
            {{ $users->links() }}            <!-- /.col-lg-12 -->
        </div>
    </div>


    <input type="hidden" name="_token" id="csrf_id" value="{{ csrf_token() }}">
</x-admin-layout>