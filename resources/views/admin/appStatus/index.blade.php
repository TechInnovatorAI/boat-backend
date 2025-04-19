<x-admin-layout>
    <div id="page-wrapper">

        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">App details</h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
            <div class="col-lg-12">
                <div style="background-color: #f8f8f8; padding: 20px; border: 1px solid #e9e9e9; margin-bottom: 30px;">
                    <div>
                        <h3 style="margin-top: 0;">App status <i style="font-size: 18px;">(Active or In maintenance
                                mode)</i></h3>

                        <div style="display: flex; justify-content: space-between">
                            <div>
                                <p>Current status: <span
                                            id="appCurrentStatus">{{$app_status['value'] ? 'Active' : 'In maintenance mode'}}</span>
                                </p>

                                <div class="switch">
                                    <input id="cmn-toggle-1" class="cmn-toggle cmn-toggle-round"
                                           {{$app_status['value'] ? 'checked' : ''}} type="checkbox">
                                    <label for="cmn-toggle-1"></label>
                                </div>
                            </div>
                            <div style="background-color: #F7EE22; padding: 10px 20px; font-size: 30px; font-weight: 800; margin-left: 50px; width: fit-content; display: flex; align-items: center;justify-content: center;">
                                !!! CAUTION !!!
                            </div>
                        </div>
                    </div>
                </div>

                <div style="background-color: #f8f8f8; padding: 20px; border: 1px solid #e9e9e9; margin-bottom: 30px;">
                    <div>
                        <h3 style="margin-top: 0;">Maintenance mode details</i></h3>

                        <input hidden id="hidden-maintenance-mode-title" type="text"
                               value="{{$maintenance_mode_title['value']}}"/>
                        <input hidden id="hidden-maintenance-mode-description" type="text"
                               value="{{$maintenance_mode_description['value']}}"/>

                        <div style="margin-top: 10px">
                            <label style="display: block;">Title</label>
                            <input id="maintenanceModeTitle" disabled type="text" style="width: 100%; max-width: 500px;"
                                   value="{{$maintenance_mode_title['value']}}"/>
                        </div>
                        <div style="margin-top: 10px">
                            <label style="display: block;">Description</label>
                            <textarea id="maintenanceModeDescription" disabled type="text"
                                      style="width: 100%; max-width: 500px; resize: none;"
                                      rows="5">{{$maintenance_mode_description['value']}}</textarea>
                        </div>
                        <button id="maintenanceModeUnlock"
                                style="margin-top: 10px; background-color: #c75f5f; color: white; font-size: 20px; padding: 5px 20px; border-radius: 10px; border: 0; box-shadow: 0 0 5px 0px #c75f5f;">
                            Unlock
                        </button>
                        <button id="maintenanceModeLock"
                                style="display: none; margin-top: 10px; background-color: #c75f5f; color: white; font-size: 20px; padding: 5px 20px; border-radius: 10px; border: 0; box-shadow: 0 0 5px 0px #c75f5f;">
                            Reset
                        </button>
                        <button id="maintenanceModeSave"
                                style="display: none; margin-top: 10px; background-color: #0fb300; color: white; font-size: 20px; padding: 5px 20px; border-radius: 10px; border: 0; box-shadow: 0 0 5px 0px #27b525;">
                            Save
                        </button>
                    </div>
                </div>

                <div style="background-color: #f8f8f8; padding: 20px; border: 1px solid #e9e9e9;">
                    <div>
                        <h3 style="margin-top: 0;">Password regex rules</h3>
                        @php
                            foreach ($password_rules as $passKey => $passObjValue) {
                                foreach($passObjValue as $key=>$value) {
                                    echo '<p style="padding: 5px 0 7px;"><b>'.ucfirst($key).'</b> - <span style="background-color: #dddddd; padding: 3px 7px; word-break: break-all;">'.$value.'</span></p>';
                                }
                                echo '<hr style="margin-bottom: 10px;">';
                            }
                        @endphp
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- /.row -->

    <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->
    </div>
    <input type="hidden" name="_token" id="csrf_id" value="{{ csrf_token() }}">
    <script src="{{asset('js/appStatus/list.js')}}"></script>

</x-admin-layout>