<x-admin-layout>
    <link href="{{asset('/css/jquery_upload.style.css')}}" rel="stylesheet">
    <script src="{{ asset('dist/sweetalert.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('dist/sweetalert.css') }}">

    <div id="page-wrapper">
        <div class="breadcrumb">
            <a href="/dashboard">Home</a> > <a href="/products/list">Products</a> > <a href="#">View</a>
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
                            <div class="col-md-6" style="display: flex; align-items: center;">
                                <h4>Products Progress</h4>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            @foreach($masterProducts as $masterProduct)
                                <div class="col-lg-12">
                                    <h4>Product {{$masterProduct['id']}}</h4>

                                    @foreach($products as $product)
                                        @if ($masterProduct['id'] === $product['master_product_id'])
                                            @php
                                                $generalGraphValues = 0;
                                                $generalTotalGraphValues = 0;
                                                $generalLabels = 0;
                                                $generalTotalLabels = 0;
                                            @endphp

                                            <div class="row"
                                                 style="margin: 0; display: flex; flex-direction: column-reverse;">
                                                <div class="view-progress view-progress-{{$product['id']}}"
                                                     style="display: none; margin-bottom: 8px;">
                                                    @foreach($product['assayTemplates'] as $assayTemplate)
                                                        <div class="row">
                                                            <div class="col-md-5">{{$assayTemplate['master']['name']}}</div>

                                                            @php
                                                                $multipleUnitAssays = 1;
                                                                foreach ($unitAssayArr as $unitAssayItem) {
                                                                    if ($unitAssayItem->masterAssayId === $assayTemplate['master']['id']) {
                                                                        $multipleUnitAssays = count($unitAssayItem->units);
                                                                    }
                                                                }
                                                                $graphValues = 0;
                                                                $totalGraphValues = count($assayTemplate['assayItemTemplates']) * $multipleUnitAssays;
                                                                $labels = 0;
                                                                $totalLabels = count($assayTemplate['itemUnits']) * count($assayTemplate['assayItemTemplates']);
                                                                $generalTotalGraphValues = $generalTotalGraphValues + $totalGraphValues;
                                                                $generalTotalLabels = $generalTotalLabels + $totalLabels;
                                                            @endphp

                                                            @foreach($assayTemplate['assayItemTemplates'] as $assayItemTemplate)
                                                                @foreach($assayItemTemplate['unitValue'] as $assayItemTemplateValue)

                                                                    @php
                                                                        if ($assayItemTemplateValue['value_graph'] !== NULL) { $graphValues++; $generalGraphValues++; }
                                                                        if ($assayItemTemplateValue['label']) { $labels++; $generalLabels++; }
                                                                    @endphp
                                                                @endforeach
                                                            @endforeach

                                                            <div class="col-md-2">{{$labels}}/{{$totalLabels}}labels
                                                            </div>
                                                            <div class="col-md-2">{{$graphValues}}/{{$totalGraphValues}}
                                                                graph values
                                                            </div>
                                                            <div class="col-md-2">
                                                                @if ($labels === $totalLabels && $graphValues === $totalGraphValues)
                                                                    <span style="color:green"><b>Complete</b>
												@else
                                                                            <span style="color:red"><b>Incomplete</b>
												@endif
											</span></div>
                                                            <div class="col-md-1" style="text-align: center"><a
                                                                        href="/assay-template/manage/{{$assayTemplate['id']}}">View</a>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>

                                                <div class="row">
                                                    <div class="col-lg-5"><h5>Version {{$product['version']}}
                                                            - {{$product['name']}}</h5></div>
                                                    <div class="col-md-2"><h5>{{$generalLabels}}/{{$generalTotalLabels}}
                                                            labels</h5></div>
                                                    <div class="col-md-2"><h5>{{$generalGraphValues}}
                                                            /{{$generalTotalGraphValues}} graph values</h5></div>
                                                    <div class="col-md-2">
                                                        @if ($generalLabels === $generalTotalLabels && $generalGraphValues === $generalTotalGraphValues)
                                                            <h5 style="color:green"><b>Complete</b>
                                                                @else
                                                                    <h5 style="color:red"><b>Incomplete</b>
                                                                        @endif
                                                                    </h5></div>
                                                    <div class="col-md-1 view-progress-action view-progress-action-{{$product['id']}}"
                                                         style="cursor:pointer; text-align: center;"><h5><b>Expand</b>
                                                        </h5></div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                    <hr>
                                </div>
                            @endforeach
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
    <script type="text/javascript" src="{{ asset('js/product/progress.js') }}"></script>
</x-admin-layout>