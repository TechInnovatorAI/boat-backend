<x-admin-layout>
    <!-- page title -->
    <section id="">

        <div class="p-6">

            @if (session('status'))
                <div class="text-green-500">{{ session('status') }}</div>
            @endif

            <div class="px-2 flex justify-between mt-3 h-8">
                <h2 class="py-1">Users</h2>
                <a class="btn-yt1" href="{{ route('users.create') }}">Create</a>
            </div>
        </div>
    </section>
    <!-- user table -->
    <section>
        <div class="flex flex-col mt-5 rounded border border-gray-200 p-2">
            <table class="" id="">
                <thead>
                <tr>
                    <th class="thc">ID</th>
                    <th class="thl">Title</th>
                    <th class="thl">First Name</th>
                    <th class="thl">Last Name</th>
                    <th class="thl">Display Name</th>
                    <th class="thl">Signin Method</th>
                    <th class="thc">DOB</th>
                    <th class="thl">Email</th>
                    <th class="thl">Current Team Id</th>
                    <th class="thl">Roles</th>
                    <th class="thl">Social Id</th>
                    <th class="thl">Country</th>
                    <th class="thl">Language</th>
                    <th class="thl">Status</th>
                    <th class="thc">Registration Date</th>
                    <th class="thc">Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($users as $user)
                    <tr class="hover:bg-stone-100">
                        <td class="tdc">{{ $user->ID }}</td>
                        <td class="tdl">{{ $user->title }}</td>
                        <td class="tdl">{{ $user->first_name }}</td>
                        <td class="tdl">{{ $user->last_name }}</td>
                        <td class="tdl">{{ $user->display_name }}</td>
                        <td class="tdc">{{ $user->signin_method }}</td>
                        <td class="tdc">{{ $user->dob }}</td>
                        <td class="tdl">{{ $user->email }}</td>
                        <td class="tdl">{{ $user->current_team_id }}</td>
                        <td class="tdl">
                            @if (!empty($user->getRoleNames()))
                                @foreach ($user->getRolenames() as $rolename)
                                    <label class="">{{ $rolename }}</label>
                                @endforeach
                            @endif
                        </td>
                        <td class="tdc">{{ $user->social_id }}</td>
                        <td class="tdl">{{ $user->country->name }}</td>
                        <td class="tdl">{{ $user->language->name }}</td>
                        <td class="tdc">{{ $user->user_status }}</td>
                        <td class="tdc">{{ $user->user_registered }}</td>
                        <td class="tdc">
                            <a class="px-2" href="{{ url('users/'.$user->ID) }}">View</a>
                            <a class="px-2" href="{{ url('users/'.$user->ID.'/edit/') }}">Edit</a>
                            <a class="px-2" href="{{ url('users/'.$user->ID.'/add-roles/') }}">Assign Roles</a>
                            <a class="px-2" href="{{ url('user/'.$user->ID.'/delete/') }}">Delete</a>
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
    </section>


    <input type="hidden" name="_token" id="csrf_id" value="{{ csrf_token() }}">
</x-admin-layout>