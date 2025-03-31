<x-admin-layout>
    <div id="page-wrapper" class="page-database">

        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Database tables</h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
            <div class="col-lg-12">
                @foreach($tables as $table)
                    @php
                        $tableData = reset($table);
                        echo "
                        <pre class='database-table' id='database-$tableData'>".$tableData."</pre>
                        <div class='database-table-count' id='database-count-$tableData'></div>
                        <div class='database-table-result' id='database-result-$tableData'>
                            <table>
                                <thead>
                                    <tr>
                                        <th>Field</th>
                                        <th>Type</th>
                                        <th>Null</th>
                                        <th>Default</th>
                                        <th>Key</th>
                                        <th>Extra</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>";
                    @endphp
                @endforeach
            </div>
            <!-- /.row -->

            <!-- /.col-lg-4 -->
        </div>
        <!-- /.row -->
    </div>
    <input type="hidden" name="_token" id="csrf_id" value="{{ csrf_token() }}">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.2.2/jquery.form.min.js"></script>
    <script src="{{asset('js/database/list.js')}}"></script>

</x-admin-layout>