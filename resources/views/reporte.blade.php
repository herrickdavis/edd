@extends('layouts.inicio')

@section('content')
<div class="container">
  <div class="row">
    <div class="col-12">      
      <crear-reporte @reporte_cargado="reporteCargado" ref="crearReporte"></crear-reporte>
    </div>
  </div>  
</div>
@endsection
