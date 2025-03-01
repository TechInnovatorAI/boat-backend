<html lang="en">
<x-main-header/>
<div id="wrapper">
  <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
    @php $url = request()->route()->getAction('as'); @endphp
    <x-main-topnav2 :url="$url" />
    <x-main-sidebar :url="$url" />
  </nav>
    @yield('page')
  </div>
<x-main-footer/>
</html>
@yield('foot')
