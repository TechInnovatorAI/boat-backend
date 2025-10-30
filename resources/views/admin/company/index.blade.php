<x-admin-layout>
    <div class="py-10 px-6 max-w-8xl mx-auto bg-white">
        <!-- Page Title + Actions -->
        <section class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6">
            <div>
                <h2 class="">Companies</h2>
            </div>
            <div>
                <a class="btn-create" data-toggle="modal" data-target="#addCompany">
                    &nbsp;Add Company</a>
            </div>
        </section>
        <!-- /.panel-heading -->
        <div class="panel-body">
            <x-auth-session-status class="mb-4" :status="session('status')"/>

            <!-- Validation Errors -->
            <x-auth-validation-errors class="mb-4" :errors="$errors"/>
            <div>
                <!-- Company List -->
                <section>
                    <div class="overflow-x-auto rounded-lg shadow-sm border border-gray-200">
                        <table class="table-auto">
                            <!-- Table Header -->
                            <thead>
                            <tr>
                                <th class="thl">Id</th>
                                <th class="thl w-xl">Name</th>
                                <th class="thl w-xl">Description</th>
                                <th class="thl">Address</th>
                                <th class="thl">Email (Primary)</th>
                                <th class="thl">Website</th>
                                <th class="thc">Approval</th>
                                <th class="thc">Action</th>
                            </tr>
                            </thead>

                            <!-- Table Body -->
                            <tbody>
                            @foreach ($companies as $company)
                                <tr>
                                    <td class="tdc">{{ $company->id }}</td>
                                    <td class="tdl">{{ $company->name }}</td>
                                    <td class="tdl">{{ $company->description }}</td>


                                    <td class="tdl">{{ $company->address }}</td>
                                    <td class="tdl">{{ $company->primaryEmail->email ?? '-' }}</td>
                                    <td class="tdl">{{ $company->website }}</td>
                                    <td>{{ $company->approval_status ? 'Approved' : 'Pending' }}</td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('admin.company.show', $company->id) }}"
                                           class="text-blue-600 hover:text-blue-800 font-semibold transition">
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach                                                            </tbody>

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
    </div>
    </section>
    <input type="hidden" name="_token" id="csrf_id" value="{{ csrf_token() }}">
    <script src="{{asset('js/company/list.js')}}"></script>

</x-admin-layout>