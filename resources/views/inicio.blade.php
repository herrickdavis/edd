@extends('layouts.inicio')

@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="col-2">
      <div class="row">
        <div class="col h-100" style="overflow-y: scroll;position: absolute">
          <ul>
            <li v-on:dragstart="dragStart" v-on:dragover="allowDrop" v-on:drag="dragging" draggable="true" 
              v-for="informacion in this.$store.state.informaciones" :data-id-parametro="informacion.id" :data-categoria="informacion.categoria" :data-nombre-tabla="informacion.nombre_tabla" :data-nombre="informacion.nombre">@{{informacion.nombre}}</li}>
          </ul>
        </div>
      </div>
    </div>
    <div class="col-10">
      <excel></excel>      
    </div>
  </div>  
</div>
<!-- Modal Config-->
<div class="modal fade" id="simpleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Condicionales</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <input type="text" name="columna" ref="columna_seleccionada" v-model="columna_seleccionada" id="columna_seleccionada">
        <input type="text" name="fila" ref="fila_seleccionada" v-model="fila_seleccionada" id="fila_seleccionada">
        <table>
          <thead>
            <tr class="text-center">
              <th class="pb-2">Información 1</th>
              <th class="pb-2">Regla1</th>
              <th class="pb-2">Campo 1</th>
              <th class="pb-2">Información 2</th>
              <th class="pb-2">Regla 2</th>
              <th class="pb-2">Campo 2</th>              
            </tr>
          </thead>
          <tbody id="filas-simple">
            <?php for($abc=1;$abc<=10;$abc++): ?>
            <tr class="<?php echo ($abc > 4) ? "d-none":""?>" id="fila<?= $abc ?>">
              <th>
                <select class="selectpicker" data-live-search="true" title="Seleccionar" ref="i1_<?=$abc?>">
                  <option name="regla1" v-for="informacion in informaciones" :key="informacion.id" :value="informacion.id">@{{informacion.nombre}}</option>
                </select>
              </th>
              <th>
                <select class="selectpicker" id="regla1" title="Seleccionar" ref="r1_<?=$abc?>">
                  <option v-for="regla in this.$store.state.reglas" :key="regla.regla_id" :value="regla.regla_id">@{{regla.nombre_regla}}</option>
                </select>
              </th>
              <th><input class="form-control" ref="c1_<?=$abc?>"></th>
              <th>
                <select class="selectpicker" data-live-search="true" title="Seleccionar" ref="i2_<?=$abc?>">
                  <option name="regla2" v-for="informacion in this.$store.state.informaciones" :key="informacion.id" :value="informacion.id">@{{informacion.nombre}}</option>
                </select>
              </th>
              <th>
                <select class="selectpicker" id="regla2" ref="r2_<?=$abc?>" title="Seleccionar">
                    <option value="1">POR</option>
                    <option value="2">AL INICIO</option>
                    <option value="3">AL FINAL</option>
                    <option value="4">REEMPLAZAR POR</option>
                    <option value="5">Posicion</option>
                    <option value="6">Inicio</option>
                    <option value="7">Final</option>
                    <option value="8">Columna</option>
                  </select>
              </th>
              <th><input class="form-control" ref="c2_<?=$abc?>"></th>
            </tr>
            <?php endfor; ?>            
          </tbody>
        </table>
        <div class="text-center my-3 h4" id="addSimple"><i class="fas fa-plus-circle"></i></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-primary" @click="almacenar" id="btn-simple">Guardar</button>
      </div>
    </div>
  </div>
</div>
@endsection
