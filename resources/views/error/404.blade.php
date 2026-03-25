@extends('layouts.error')

@section('content')
<div class="page-not-found-modal">
  <h1>Error 404</h1>

  <p>Disculpa, esa página no existe. <a href="{{ URL::to('/') }}">Ir a página principal.</a></p>
</div>
@endsection