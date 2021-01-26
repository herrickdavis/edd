@extends('layouts.inicio')

@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="col-2 d-none">
      <div class="row">
        <div class="col h-100" style="overflow-y: scroll;position: absolute">
          <ul>
            <li v-on:dragstart="dragStart" v-on:dragover="allowDrop" v-on:drag="dragging" draggable="true" 
              v-for="informacion in this.$store.state.informaciones" :data-id-parametro="informacion.id" :data-categoria="informacion.categoria" :data-nombre-tabla="informacion.nombre_tabla" :data-nombre="informacion.nombre">@{{informacion.nombre}}</li}>
          </ul>
        </div>
      </div>
    </div>
    <div class="col-12">
      <excel v-show="this.$store.state.mostrar_planilla"></excel>
    </div>
    <div class="col-12">
      <equivalente v-show="this.$store.state.mostrar_equivalente"></equivalente>
    </div>
    <div class="col-12">
      <mapeo v-show="this.$store.state.mostrar_mapeo"></mapeo>
    </div>
  </div>  
</div>
<!-- orientacion -->
<div class="modal fade" id="orientacion" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Orientación de la Planilla</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="form-check">
          <input class="form-check-input" v-model="ori" type="radio" name="exampleRadios" id="exampleRadios1" value="V" checked>
          <label class="form-check-label" for="exampleRadios1">
            Vertical
          </label>
        </div>
        <div class="form-check">
          <input class="form-check-input" v-model="ori" type="radio" name="exampleRadios" id="exampleRadios2" value="H">
          <label class="form-check-label" for="exampleRadios2">
            Horizontal
          </label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-success" @click="setOrientacion">Aceptar</button>
      </div>
    </div>
  </div>
</div>
<!-- Modal Config-->
<div class="modal fade" id="simpleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Condicionales</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <input type="text" class="d-none" name=" columna" ref="columna_seleccionada" v-model="columna_seleccionada" id="columna_seleccionada">
        <input type="text" name="fila" class="d-none"ref="fila_seleccionada" v-model="fila_seleccionada" id="fila_seleccionada">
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
            <?php for ($abc=1;$abc<=50;$abc++): ?>
            <tr class="<?php echo ($abc > 4) ? "d-none":""?>" id="fila<?= $abc ?>" ref="fila<?= $abc ?>">
              <th>
                <select class="selectpicker" data-live-search="true" title="Seleccionar" ref="i1_<?=$abc?>" multiple data-max-options="1">
                  <option name="regla1" v-for="informacion in informaciones" :key="informacion.id" :value="informacion.id">@{{informacion.nombre}}</option>
                </select>
              </th>
              <th>
                <select class="selectpicker" id="regla1" title="Seleccionar" ref="r1_<?=$abc?>" multiple data-max-options="1">
                  <option v-for="regla in this.$store.state.reglas" :key="regla.regla_id" :value="regla.regla_id">@{{regla.nombre_regla}}</option>
                </select>
              </th>
              <th><input class="form-control" ref="c1_<?=$abc?>"></th>
              <th>
                <select class="selectpicker" data-live-search="true" title="Seleccionar" ref="i2_<?=$abc?>" multiple data-max-options="1">
                  <option name="regla2" v-for="informacion in this.$store.state.informaciones" :key="informacion.id" :value="informacion.id">@{{informacion.nombre}}</option>
                </select>
              </th>
              <th>
                <select class="selectpicker" id="regla2" ref="r2_<?=$abc?>" title="Seleccionar" multiple data-max-options="1">
                    <option value="1">Reemplazar por</option>
                    <option value="2">Al inicio</option>
                    <option value="3">Al final</option>
                    <option value="4">Posicion</option>
                    <option value="5">Inicio</option>
                    <option value="6">Final</option>
                    <option value="7">Columna</option>
                    <option value="8">Multiplicar por</option>
                  </select>
              </th>
              <th><input class="form-control" ref="c2_<?=$abc?>"></th>
            </tr>
            <?php endfor; ?>            
          </tbody>
        </table>
        <div class="text-center my-3 h4" id="addSimple" @click="masfilas"><i class="fas fa-plus-circle"></i></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-success" @click="almacenar" id="btn-simple">Aceptar</button>
      </div>
    </div>
  </div>
</div>
<!-- tipo equivalente config -->
<div class="modal fade" id="equivalente" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Equivalente</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label for="exampleInputEmail1">Pais</label>
          <select v-model="id_pais" class="selectpicker" data-live-search="true" multiple data-max-options="1" title="Seleccione País">
            <option v-for="pais in paises" :key="pais.CDAMOSTRA" :value="pais.CDPAIS">@{{pais.NMPAIS}}</option>
          </select>
        </div>
        <div class="form-group">
          <label for="exampleInputEmail1">Empresa</label>
          <input @keyup.enter="getempresa" v-model="buscaempresa" id="empresasss" type="text" class="form-control mb-2" autocomplete="off" placeholder="Buscar Empresa">
          <select v-model="id_empresa" class="form-control" data-live-search="true" multiple placeholder="Seleccionar Empresa">
            <option v-for="empresa in empresas" :key="empresa.IDAUXEMPRESA" :value="empresa.IDAUXEMPRESA">@{{empresa.NMFANTASIA}}</option>
          </select>
        </div>
        <div class="form-group">
          <label for="exampleInputEmail1">Información</label>
          <select class="selectpicker" v-model="tipo_equivalente">
            <option value="1">Variable de Salida</option>
            <option value="2">Metodo</option>
          </select>
          <small class="form-text text-muted">Seleccione la información que desea generar su equivalencia</small>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-success" @click="get_equivalentes">Aceptar</button>
      </div>
    </div>
  </div>
</div>
@endsection
