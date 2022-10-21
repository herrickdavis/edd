@extends('layouts.usuario')

@section('content')
<div class="container">
  <div class="row">
    <div class="col-12">      
      <generar-reporte :trans="{{json_encode((trans('messages')))}}"></generar-reporte>
    </div>
  </div>  
</div>
@endsection
