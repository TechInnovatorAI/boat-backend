<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="">
  <meta name="author" content="">

  <!-- CSRF Token -->
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>{{ config('app.name', 'Laravel') }}</title>

  <!-- Scripts -->
  <link href="{{asset('/css/bootstrap.min.css')}}" rel="stylesheet">

  <!-- MetisMenu CSS -->
  <link href="{{asset('/css/metisMenu.min.css')}}" rel="stylesheet">

  <!-- Custom CSS -->
  <link href="{{asset('/css/startmin.css')}}" rel="stylesheet">

  <!-- Custom Fonts -->
  <link href="{{asset('/css/font-awesome.min.css')}}" rel="stylesheet" type="text/css">
  <link href="{{asset('/css/login.css')}}" rel="stylesheet" type="text/css">

  <!-- Fonts -->
  <link rel="dns-prefetch" href="//fonts.gstatic.com">
  <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

  <!-- Styles -->
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">
  <link href="{{ asset('css/body-login.style.css') }}" rel="stylesheet">
</head>

<body class="body-login">
  <div id="app">
    <div class="container">
      @yield('content')
    </div>
  </div>
  <script src="{{asset('/js/jquery.min.js')}}"></script>

  <!-- Bootstrap Core JavaScript -->
  <script src="{{asset('/js/bootstrap.min.js')}}"></script>

  <!-- Metis Menu Plugin JavaScript -->
  <script src="{{asset('/js/metisMenu.min.js')}}"></script>

  <!-- Custom Theme JavaScript -->
  <script src="{{asset('/js/startmin.js')}}"></script>

  <script src="{{asset('/js/validator.min.js')}}"></script>
  <script type="text/javascript">
    $(document).ready(function () {
      $('#showForgot').click(function () {
        $('.forget_template').slideToggle("fast");
        $('.signIn').slideToggle("fast");
        $('.panel-title').html('Forgot password');
      });

			$('#showForgotBack').click(function () {
        $('.forget_template').slideToggle("fast");
        $('.signIn').slideToggle("fast");
        $('.panel-title').html('Sign in');
      });
    });
  </script>
</body>

</html>
