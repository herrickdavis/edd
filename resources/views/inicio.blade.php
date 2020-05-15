@extends('layouts.inicio')

@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="col-2">
      <div class="accordion" id="accordionExample">
        <div class="card">
          <div class="card-header p-0" id="headingOne" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
            <h2 class="mb-0">
              <button class="btn btn-link" type="button" >
                <i class="fas fa-chevron-right"></i> Muestra
              </button>
            </h2>
          </div>
          <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionExample">
            <div class="card-body">              
                <div v-on:dragstart="dragStart" v-on:dragover="allowDrop" v-on:drag="dragging" draggable="true" v-for="muestra in parametros.muestras"  :data-id-parametro="muestra.id" :data-nombre="muestra.parametro"><i class="fas fa-tag tag"></i> @{{muestra.parametro}}</div>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header p-0" id="headingTwo" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
            <h2 class="mb-0">
              <button class="btn btn-link collapsed" type="button">
                <i class="fas fa-chevron-right"></i> Grupo
              </button>
            </h2>
          </div>
          <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionExample">
            <div class="card-body">
              <ul class="list-unstyled">
                <li v-on:dragstart="dragStart" v-on:drag="dragging" draggable="true" v-for="grupo in parametros.grupos" :data-id-parametro="grupo.id" :data-nombre="grupo.parametro"><i class="fas fa-tag tag"></i> @{{grupo.parametro}}<li>
              </ul>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header p-0" id="headingThree" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
            <h2 class="mb-0">
              <button class="btn btn-link collapsed" type="button">
                <i class="fas fa-chevron-right"></i> Proceso
              </button>
            </h2>
          </div>
          <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordionExample">
            <div class="card-body">
              <ul class="list-unstyled">
                <li v-on:dragstart="dragStart" v-on:drag="dragging" draggable="true" v-for="proceso in parametros.procesos" :data-id-parametro="proceso.id" :data-nombre="proceso.parametro"><i class="fas fa-tag tag"></i> @{{proceso.parametro}}<li>
              </ul>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header p-0" id="headingFour" data-toggle="collapse" data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
            <h2 class="mb-0">
              <button class="btn btn-link collapsed" type="button">
                <i class="fas fa-chevron-right"></i> Metodos
              </button>
            </h2>
          </div>
          <div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#accordionExample">
            <div class="card-body">
              <ul class="list-unstyled">
                <li v-on:dragstart="dragStart" v-on:drag="dragging" draggable="true" v-for="metodo in parametros.metodos" :data-id-parametro="metodo.id" :data-nombre="metodo.parametro"><i class="fas fa-tag tag"></i> @{{metodo.parametro}}<li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-8">
      <excel></excel>
      <!--<div class="celdas">**</div>
      <div class="cell cabecera" v-for="(columna,indexc) in columnas" :style="'position:absolute;left:'+((indexc)*100+30)+'px;top:0px'">@{{indexc}}</div>
      <div class="cell cabecera" v-for="(columna,indexf) in filas" :style="'position:absolute;left:0px;top:'+(indexf+1)*24+'px;width: 30px;'">@{{indexf}}</div>
      <div v-for="(fila,indexf) in filas" style="">
        <div class="cell" v-for="(columna,indexc) in columnas" :style="'position:absolute;left:'+((indexc)*100+30)+'px;top:'+(indexf+1)*24+'px'"><input v-on:drop="drop"
         v-on:dragover="allowDrop" :data-fila="indexf" :data-columna="indexc" type="text" style="width:100%" :value="tabla[indexc][indexf].valor"></td></div>
      </div>-->
    </div>
    <div class="col-2">
      <div class="accordion" id="accordionExample2">
        <div class="card">
          <div class="card-header p-0" id="headingOne2" data-toggle="collapse" data-target="#collapseOne2" aria-expanded="true" aria-controls="collapseOne2">
            <h2 class="mb-0">
              <button class="btn btn-link" type="button" >
                <i class="fas fa-chevron-right"></i> Configuracion
              </button>
            </h2>
          </div>
          <div id="collapseOne2" class="collapse show" aria-labelledby="headingOne2" data-parent="#accordionExample2">
            <div class="card-body">
              <ul class="list-unstyled">
                <li v-on:dragstart="dragStart" v-on:drag="dragging" draggable="true" v-for="configuracion in parametros.configuraciones" :data-id-parametro="configuracion.id" :data-nombre="configuracion.nombre">@{{configuracion.nombre}}<li>
              </ul>
            </div>
          </div>
        </div>        
      </div>
    </div>
  </div>
  <div class="row">
    <!--<vue-simple-context-menu
      :elementId="'myFirstMenu'"
      :options="optionsArray1"
      :ref="'vueSimpleContextMenu1'"
      @option-clicked="optionClicked1"
    >
    </vue-simple-context-menu>

    <vue-simple-context-menu
      :elementId="'mySecondMenu'"
      :options="optionsArray2"
      :ref="'vueSimpleContextMenu2'"
      @option-clicked="optionClicked2"
    >
    </vue-simple-context-menu>-->
  </div>
</div>
@endsection
