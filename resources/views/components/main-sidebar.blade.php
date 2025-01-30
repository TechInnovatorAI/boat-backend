<!-- /.navbar-top-links -->
<div class="navbar-default sidebar" role="navigation" class="sidebar-navbar">
  <div class="sidebar-nav navbar-collapse">
    <ul class="nav" id="side-menu">
      <li><a href="/dashboard">Dashboard</a></li>
      <li
        class="{{ (in_array($url,['ProductManage','ProductList','CompanyList','CompanyManage','BrandList','BrandManage','ProductCategoryManage'])) ? 'active' : '' }}">
        <a href="#"><i class="fa fa-bar-chart-o fa-fw"></i><span class="fa arrow"></span> Products</a>
        <ul class="nav nav-second-level">
          <li>
            <a href="/companies/list"
              class="{{ ($url == 'CompanyList' || $url == 'CompanyManage') ? 'active' : '' }}"><i class="fa fa-bullhorn"
                aria-hidden="true"></i> <span>Companies </span> </a>

          </li>
          <li>
            <a href="/brands/list" class="{{ ($url == 'BrandList' || $url == 'BrandManage') ? 'active' : '' }}"><i
                class="fa fa-sitemap "></i>
              <span>Brands</span> </a>
          </li>
          <li>
            <a href="/products/list" class="{{ ($url == 'ProductList' OR $url == 'ProductManage') ? 'active' : '' }}"><i
                class="fa fa-file-image-o "></i>
              <span>Products</span> </a>
          </li>
          <li>
            <a href="/products-progress" class="{{ ($url == 'ProductProgress') ? 'active' : '' }}"><i
                class="fa fa-file-image-o "></i>
              <span>Products Progress</span> </a>
          </li>
          <li>
            <a href="/products-version-assay" class="{{ ($url == 'ProductVersionAssay') ? 'active' : '' }}"><i
                class="fa fa-file-image-o "></i>
              <span>Products Version Assay</span> </a>
          </li>
          <li>
            <a href="/product-categories/list"
              class="{{ ($url == 'ProductCategoryList' || $url=='ProductCategoryManage') ? 'active' : '' }}"><i
                class="fa fa-file-image-o "></i>
              <span>Product Categories</span> </a>
          </li>
        </ul>
      </li>
      <li class="{{ (in_array($url,['CustomerList','ResultList'])) ? 'active' : '' }}">
        <a href="#"><i class="fa fa-bar-chart-o fa-fw"></i><span class="fa arrow"></span> Customers</a>
        <ul class="nav nav-second-level">
          <li>
            <a href="/results/list" class="{{ ($url == 'ResultList') ? 'active' : '' }}"><i
                class="fa fa-file-image-o "></i>
              <span>Results</span> </a>
          </li>
          <li>
            <a href="/results-master-assay/list" class="{{ ($url == 'ResultMasterAssayList') ? 'active' : '' }}"><i
                class="fa fa-file-image-o "></i>
              <span>Master Assays Results</span> </a>
          </li>
          <li>
            <a href="/customers/list" class="{{ ($url == 'CustomerList') ? 'active' : '' }}"><i
                class="fa fa-file-image-o "></i>
              <span>Customers</span> </a>
          </li>
        </ul>
      </li>
      <li
        class="{{ (in_array($url,['LanguageTextAdd','MasterAssayList','MasterAssayUpdate','MasterAssayManage','MasterAssayAdd','LanguageTextList','LanguageTextManage','LanguageTextUpdate'])) ? 'active' : '' }}">
        <a href="#"><i class="fa fa-bar-chart-o fa-fw"></i><span class="fa arrow"></span> Master Data</a>
        <ul class="nav nav-second-level">
          <li>
            <a href="/database-tables" class="{{ $url == 'DatabaseTables' ? 'active' : '' }}"><i
                class="fa fa-file-image-o "></i>
              <span>Database</span>
            </a>
          </li>

          <li>
            <a href="/units/list" class="{{ $url == 'UnitList' || $url == 'UnitManage' ? 'active' : '' }}"><i
                class="fa fa-file-image-o "></i>
              <span>Unit of Measure</span>
            </a>
          </li>
          <li>
            <a href="/unit-conversions/list" class="{{ $url == 'UnitConversionList' ? 'active' : '' }}"><i
                class="fa fa-file-image-o "></i>
              <span>Unit of Measure Conversions</span>
            </a>
          </li>
          <li>
            <a href="/language-text/list"
              class="{{ $url == 'LanguageTextList' || $url == 'LanguageTextAdd' || $url == 'LanguageTextManage' || $url == 'LanguageTextUpdate' ? 'active' : '' }}"><i
                class="fa fa-file-image-o "></i>
              <span>Result Descriptions</span>
            </a>
          </li>
          <li>
            <a href="/master-assay/list"
              class="{{ $url == 'MasterAssayList' || $url == 'MasterAssayAdd' || $url =='MasterAssayManage' || $url == 'MasterAssayUpdate' ? 'active' : '' }}"><i
                class="fa fa-file-image-o "></i>
              <span>Master Assay</span>
            </a>
          </li>
          <li>
            <a href="/diagnoses-illness/list"
              class="{{ $url == 'DiagnosesIllnessList' || $url == 'DiagnosesIllnessAdd' || $url =='DiagnosesIllnessManage' || $url == 'DiagnosesIllnessUpdate' ? 'active' : '' }}"><i
                class="fa fa-file-image-o "></i>
              <span>Diagnoses Illness</span>
            </a>
          </li>
          <li>
            <a href="/consent/list" class="{{ $url == 'ConsentList' || $url == 'ConsentStore' || $url == 'ConsentUpdate' || $url == 'ConsentView' ? 'active' : '' }}"><i
                class="fa fa-file-image-o "></i>
              <span>Consents</span>
            </a>
          </li>
          <li>
            <a href="/affiliate/list" class="{{ $url == 'AffiliateList' || $url == 'AffiliateStore' || $url == 'AffiliateUpdate' || $url == 'AffiliateView' ? 'active' : '' }}"><i
                class="fa fa-file-image-o "></i>
              <span>Affiliates</span>
            </a>
          </li>
          <li>
            <a href="/images/list" class="{{ $url == 'ImagesList' ? 'active' : '' }}"><i
                class="fa fa-file-image-o "></i>
              <span>Images</span>
            </a>
          </li>
          <li>
            <a href="/themes/list" class="{{ $url == 'ThemesList' ? 'active' : '' }}"><i
                class="fa fa-file-image-o "></i>
              <span>Themes</span>
            </a>
          </li>
          <li>
            <a href="/country/list" class="{{ $url == 'CountryList' ? 'active' : '' }}"><i
                class="fa fa-file-image-o "></i>
              <span>Countries</span>
            </a>
          </li>
          <li>
            <a href="/subregion/list" class="{{ $url == 'SubregionList' ? 'active' : '' }}"><i
                class="fa fa-file-image-o "></i>
              <span>Subregions</span>
            </a>
          </li>
          <li>
            <a href="/region/list" class="{{ $url == 'RegionList' ? 'active' : '' }}"><i
                class="fa fa-file-image-o "></i>
              <span>Regions</span>
            </a>
          </li>
          <li>
            <a href="/language/list" class="{{ $url == 'LanguageList' ? 'active' : '' }}"><i
                class="fa fa-file-image-o "></i>
              <span>Languages</span>
            </a>
          </li>
        </ul>
      </li>

      <li class="{{ ($url == 'Documentation') ? 'active' : '' }}">
        <a href="#"><i class="fa fa-bar-chart-o fa-fw"></i><span class="fa arrow"></span> Documentations</a>
        <ul class="nav nav-second-level">
          @foreach($branches as $branch)
          <li class="{{ request()->route('branch') == $branch ? 'active' : '' }}">
            <a href="#"><i class="fa fa-bar-chart-o fa-fw"></i><span class="fa arrow"></span>
              {{ ucfirst($branch)}}
            </a>
            <ul class="nav nav-second-level">
              @foreach($folders[$branch] as $folder)
              <li>
                <a href="#" onclick="window.location.href='/documentations/{{$branch}}/{{$folder->folder}}/list'" class="{{ (request()->route(' branch')==$branch && request()->route('folder') == $folder->folder) ?
                  'active' : '' }} ml-4 
                  {{ request()->route('folder') == $folder->folder ? 'active' : '' }}
                  ">
                  <span class="fa arrow"></span>
                  {{ $folder->folder }}
                </a>

                <ul class="nav nav-second-level ml-2 {{ request()->route('folder') == $folder->folder ? 'in' : '' }}">
                  @foreach($folderwithfiles[$branch][$folder->folder] as $f)
                  <li>
                    <a href="/documentation/{{$branch}}/{{$f->id}}" class=" ml-4"><span>
                        {{ $f->title }}
                      </span>
                    </a>
                  </li>
                  @endforeach
                </ul>


              </li>
              @endforeach
            </ul>
          </li>
          @endforeach
        </ul>
      </li>
      <li class="{{ ($url == 'UserSubscriptions' || $url == 'SubscriptionsHistory') ? 'active' : '' }}">
        <a href="#"><i class="fa fa-bar-chart-o fa-fw"></i><span class="fa arrow"></span> Subscriptions</a>
        <ul class="nav nav-second-level">
          <li>
            <a href="/user-subscriptions/list" class="{{ ($url == 'UserSubscriptions') ? 'active' : '' }}"><i
                class="fa fa-file-image-o "></i> <span>User Subscriptions</span> </a>
          </li>
          <li>
            <a href="/subscriptions-history/list" class="{{ ($url == 'SubscriptionsHistory') ? 'active' : '' }}"><i
                class="fa fa-image" aria-hidden="true"></i> <span>Subscriptions Events</span> </a>
          </li>
        </ul>
      </li>
      <li><a href="/reports">Reports</a></li>
      <li><a href="/app-status">App Status</a></li>
      <li><a href="/app-version/list" class="{{ $url == 'AppVersionList' ? 'active' : '' }}">App Versions</a></li>
      <li><a href="/action-log/list" class="{{ $url == 'ActionLogList' ? 'active' : '' }}">Action Log</a></li>
    </ul>
  </div>
  <div class="sidebar-collapse" id="sidebar-collapse">
    <span class="fa collapse-arrow"></span>
  </div>
</div>

<script type="text/javascript">
  $(document).on('click', '.navbar-toggle', function () {
    $(".hamburger").toggleClass("is-active");
    $('body').toggleClass('side-active')
    $('#adminTable').css('width', '100%');
    $(".masterAssayTable").DataTable().ajax.reload();
  });
</script>