<div class="navbar-header">
	<div class="navbar-brand sidebar-toggle topnav-flex">
		<!-- <button type="button" class="navbar-toggle fullScreen topnav-mt-0">
      <div class="row cf fullScreen">
        <div class="three col">
          <div class="hamburger is-active" id="hamburger-1">
            <span class="line"></span>
            <span class="line"></span>
            <span class="line"></span>
          </div>
        </div>
      </div>
    </button> -->
		<img src="{{ asset('PURI-Logo.png') }}" alt="">
		<span class="topnav-version topnav-version-fs-15">
			<b>Admin Panel</b> <br>
			<span class="topnav-version-fs-15">Version {{ config('app.app_version')}}</span>
		</span>
		<span id="appName">{{ config('app.app_environment')}}</span>
	</div>
</div>

<button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
	<span class="sr-only">Toggle navigation</span>
	<span class="icon-bar"></span>
	<span class="icon-bar"></span>
	<span class="icon-bar"></span>
</button>
<ul class="nav navbar-right navbar-top-links">
	<li>
		<input type="text" name="" value="" placeholder="Search" class="form-control">
	</li>
	<li>
		<a class="dropdown-toggle" data-toggle="dropdown" href="#">
			<i class="fa fa-bell topnav-fs-20"></i> @if (session('username')){{ session('username') }}@endif
		</a>
	</li>
	<li class="dropdown">
		<a class="dropdown-toggle" data-toggle="dropdown" href="#">
			<i class="fa fa-user-circle-o topnav-fs-20"></i> @if (session('username')){{ session('username') }}@endif
		</a>
		<ul class="dropdown-menu dropdown-user topnav-dropdown">
			<li>
				<div class="topnav-dropdown-item">
					<span class="topnav-dropdown-item-label">SETTINGS</span>
				</div>
			</li>
			<li class="topnav-mt-10">
				<a href="/admins/list" class="topnav-flex"><i class="fa fa-gear topnav-fs-24"></i>
					<div class="topnav-margin-8">
						<span class="topnav-version-fs-12"> User Management </span> <br> <span class="topnav-fs-10"> Add
							users,groups and manage access requests </span>
					</div>
				</a>
			</li>
			<li class="topnav-mt-10">
				<a href="#" class="topnav-flex"><i class="fa fa-user topnav-fs-24"></i>
					<div class="topnav-margin-8">
						<span class="topnav-version-fs-12"> Profile </span> <br> <span class="topnav-fs-10"> Manage your language
							and public profile information </span>
					</div>
				</a>
			</li>
			<li class="topnav-mt-10 topnav-mb-10">
				<form action="{{ route('logout') }}" method="POST">
					@csrf
					<button type="submit" class="btn-anchor topnav-flex">
						<i class="fa fa-sign-out topnav-fs-24"></i> <span class="topnav-logout">
							Logout
						</span>
					</button>
				</form>
			</li>
		</ul>
	</li>
</ul>