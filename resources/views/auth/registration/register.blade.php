@extends('layouts.auth')

@section('content')
<main class="auth-main">
  <div class="auth-block">
    <h1>Bienvenido a Diagnóstico Institucional</h1>
    {{--<a href="{{ route('login') }}" class="auth-link">¿Ya tienes cuenta? ¡Ingresa!</a>--}}

    <form class="form-horizontal" method="POST" action="{{ route('register') }}">
        
        @csrf
        
      <div class="form-group">
        <label for="name" class="col-sm-2 control-label">Nombre</label>

        <div class="col-sm-10">
          <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="" required>
            
            @error('name')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
      </div>
      <div class="form-group">
        <label for="email" class="col-sm-2 control-label">Email</label>

        <div class="col-sm-10">
          <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="" required>
            
            @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
      </div>
      <div class="form-group">
        <label for="intitution" class="col-sm-2 control-label">Institución</label>

        <div class="col-sm-10">
          <input type="text" class="form-control" id="institution" name="institution" value="{{ old('institution') }}" placeholder="" required>
        </div>
      </div>  
      <div class="form-group">
        <label for="phone-number" class="col-sm-2 control-label">Teléfono</label>

        <div class="col-sm-10">
          <input type="text" class="form-control" id="phone-number" name="phone-number" value="{{ old('phone-number') }}" placeholder="" required>
        </div>
      </div>  
      <div class="form-group">
        <label for="password" class="col-sm-2 control-label">Contraseña</label>

        <div class="col-sm-10">
          <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="" required>
            
            @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
      </div>
        <div class="form-group">
        <label for="password-confirm" class="col-sm-2 control-label">Confirmar Contraseña</label>

        <div class="col-sm-10">
          <input type="password" class="form-control" id="password-confirm" name="password_confirmation" placeholder="" required>
        </div>
      </div>
      <div class="form-group">
        <div class="col-sm-offset-2 col-sm-10">
          <button type="submit" class="btn btn-default btn-auth">Enviar</button>
        </div>
      </div>
    </form>
      
      <div class="line"></div>
      
      <div class="banner_ntc">
          <a href="{{ route('login') }}" class="auth-link"><h2>¿Ya tienes cuenta? ¡Ingresa!</h2></a>
      </div>

    {{--<div class="auth-sep"><span><span>or Sign up with one click</span></span></div>

    <div class="al-share-auth">
      <ul class="al-share clearfix">
        <li><i class="socicon socicon-facebook" title="Share on Facebook"></i></li>
        <li><i class="socicon socicon-twitter" title="Share on Twitter"></i></li>
        <li><i class="socicon socicon-google" title="Share on Google Plus"></i></li>
      </ul>
    </div>--}}
  </div>
</main>

<script type="text/javascript">
    /*Random Background Image-
    By JavaScript Kit (www.javascriptkit.com)
    More free JavaScripts here!
    */

    var randombgs = ["{{ URL::to('assets/img/pepe-reyes-0GBxtiFvzXE-unsplash.jpg') }}", "{{ URL::to('assets/img/nursultan-rakysh-IunHchTIsM8-unsplash.jpg') }}", "{{ URL::to('assets/img/cloud-reflections-in-water-15881-1920x1080.jpg') }}", "{{ URL::to('assets/img/gaelle-marcel-gIj7RJPAkJA-unsplash.jpg') }}", "{{ URL::to('assets/img/yogui-guter-MD1kCL1A8z4-unsplash.jpg') }}", "{{ URL::to('assets/img/mushroom-4831465_1920.jpg') }}", "{{ URL::to('assets/img/getty_480003814_2000134020009280208_328924.jpg') }}", "{{ URL::to('assets/img/getty_641330626_364419.jpg') }}", "{{ URL::to('assets/img/getty_641330626_364419.jpg') }}", "{{ URL::to('assets/img/THE-FIVE-TIERS-OF-BRAND-RESILIENCE.jpg') }}", "{{ URL::to('assets/img/getty_641330626_364419.jpg') }}", "{{ URL::to('assets/img/Business Resilience.png') }}"];

    document.body.style.background='white url('+randombgs[Math.floor(Math.random()*randombgs.length)]+') no-repeat center center';
</script>

@endsection