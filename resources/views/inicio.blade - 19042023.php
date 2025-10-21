@extends('layouts.inicio')

@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="col-2 d-none">
      <div class="row">
        <div class="col h-100" style="overflow-y: scroll;position: absolute">
          <ul>
            <li v-on:dragstart="dragStart" v-on:dragover="allowDrop" v-on:drag="dragging" draggable="true"
              v-for="informacion in this.$store.state.informaciones" :data-id-parametro="informacion.id" :data-categoria="informacion.categoria" :data-nombre-tabla="informacion.nombre_tabla" :data-nombre="informacion.nombre">@{{informacion.nombre}}</li>
          </ul>
        </div>
      </div>
    </div>
    <div class="col-12">
      <excel :trans="{{json_encode((trans('messages')))}}" v-show="this.$store.state.mostrar_planilla"></excel>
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
        <h5 class="modal-title" id="exampleModalLabel">{{trans('messages.spreadsheet_orientation')}}</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="form-check">
          <input class="form-check-input" v-model="ori" type="radio" name="exampleRadios" id="exampleRadios1" value="V" checked>
          <label class="form-check-label" for="exampleRadios1">
            {{trans('messages.vertical')}}
          </label>
        </div>
        <div class="form-check">
          <input class="form-check-input" v-model="ori" type="radio" name="exampleRadios" id="exampleRadios2" value="H">
          <label class="form-check-label" for="exampleRadios2">
          {{trans('messages.horizontal')}}
          </label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">{{trans('messages.close')}}</button>
        <button type="button" class="btn btn-success" @click="setOrientacion">{{trans('messages.accept')}}</button>
      </div>
    </div>
  </div>
</div>
<!-- Modal Config-->
<div class="modal fade" id="simpleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">{{trans('messages.conditionals')}}</h5>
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
              <th class="pb-2">{{trans('messages.information_1')}}</th>
              <th class="pb-2">{{trans('messages.rule_1')}}</th>
              <th class="pb-2">{{trans('messages.field_1')}}</th>
              <th class="pb-2">{{trans('messages.information_2')}}</th>
              <th class="pb-2">{{trans('messages.rule_2')}}</th>
              <th class="pb-2">{{trans('messages.field_1')}}</th>
            </tr>
          </thead>
          <tbody id="filas-simple">
            <?php for ($abc=1;$abc<=60;$abc++): ?>  <!--AS - 14_04-->
            <tr class="<?php echo ($abc > 4) ? "d-none":""?>" id="fila<?= $abc ?>" ref="fila<?= $abc ?>">
              <th>
                <select class="selectpicker" data-live-search="true" title="{{trans('messages.select')}}" ref="i1_<?=$abc?>" multiple data-max-options="1">
                  <option name="regla1" v-for="informacion in informaciones" :key="informacion.id" :value="informacion.id">@{{informacion.nombre}}</option>
                </select>
              </th>
              <th>
                <select class="selectpicker" id="regla1" title="{{trans('messages.select')}}" ref="r1_<?=$abc?>" multiple data-max-options="1">
                  <option v-for="regla in this.$store.state.reglas" :key="regla.regla_id" :value="regla.regla_id">@{{regla.nombre_regla}}</option>
                    <!--Consume de BD tabla Reglas-->
                </select>
              </th>
              <th><input class="form-control" ref="c1_<?=$abc?>"></th>
              <th>
                <select class="selectpicker" data-live-search="true" title="{{trans('messages.select')}}" ref="i2_<?=$abc?>" multiple data-max-options="1">
                  <option name="regla2" v-for="informacion in this.$store.state.informaciones" :key="informacion.id" :value="informacion.id">trans.@{{informacion.nombre}}</option>
                </select>
              </th>
              <th>
                <select class="selectpicker" id="regla2" ref="r2_<?=$abc?>" title="{{trans('messages.select')}}" multiple data-max-options="1">
                    <option value="1">{{trans('messages.replace_by')}}</option>
                    <option value="2">{{trans('messages.at_beginning')}}</option>
                    <option value="3">{{trans('messages.the_end')}}</option>
                    <option value="4">{{trans('messages.position')}}</option>
                    <option value="5">{{trans('messages.start')}}</option>
                    <option value="6">{{trans('messages.final')}}</option>
                    <option value="7">{{trans('messages.column')}}</option>
                    <option value="8">{{trans('messages.multiply_by')}}</option>  
                    <option value="9">{{trans('messages.equivalent')}}</option>
                     <!--Agregar mas valores, tabla SubReglas vacio se colocan manual en Resources\lang\es\Messages.php-->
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
        <button type="button" class="btn btn-secondary" data-dismiss="modal">{{trans('messages.close')}}</button>
        <button type="button" class="btn btn-success" @click="almacenar" id="btn-simple">{{trans('messages.accept')}}</button>
      </div>
    </div>
  </div>
</div>
<!-- tipo equivalente config -->
<div class="modal fade" id="equivalente" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">{{trans('messages.equivalent')}}</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label for="exampleInputEmail1">{{trans('messages.country')}}</label>
          <select v-model="id_pais" class="selectpicker" data-live-search="true" multiple data-max-options="1" title="{{trans('messages.select_contry')}}">
            <option v-for="pais in paises" :key="pais.CDAMOSTRA" :value="pais.CDPAIS">@{{pais.NMPAIS}}</option>
          </select>
        </div>
        <div class="form-group">
          <label for="exampleInputEmail1">{{trans('messages.client')}}</label>
          <input @keyup.enter="getempresa" v-model="buscaempresa" id="empresasss" type="text" class="form-control mb-2" autocomplete="off" placeholder="{{trans('messages.select_client')}}">
          <select v-model="id_empresa" class="form-control" data-live-search="true" multiple placeholder="{{trans('messages.select_client')}}">
            <option v-for="empresa in empresas" :key="empresa.IDAUXEMPRESA" :value="empresa.IDAUXEMPRESA">@{{empresa.NMFANTASIA}}</option>
          </select>
        </div>
        <div class="form-group">
          <label for="exampleInputEmail1">{{trans('messages.information')}}</label>
          <select class="selectpicker" v-model="tipo_equivalente">
            <option value="1">{{trans('messages.output_variable')}}</option>
            <option value="2">{{trans('messages.method')}}</option>
            <option value="3">{{trans('messages.method_variable')}}</option>
          </select>
          <small class="form-text text-muted">{{trans('messages.select_the_information_you_want_to_generate_your_equivalence')}}</small>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">{{trans('messages.close')}}</button>
        <button type="button" class="btn btn-success" @click="get_equivalentes">{{trans('messages.accept')}}</button>
      </div>
    </div>
  </div>
</div>
@endsection
