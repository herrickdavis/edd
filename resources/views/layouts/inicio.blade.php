<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->
    <script src="{{ mix('js/app.js') }}" defer></script>

    <!-- Font Awesome
    <script src="https://kit.fontawesome.com/66b016d0c4.js" crossorigin="anonymous"></script>-->

    <!-- Styles -->
    <link href="{{ mix('css/app.css') }}" rel="stylesheet">

    <!--<link href="https://cdn.jsdelivr.net/npm/@mdi/font@4.x/css/materialdesignicons.min.css" rel="stylesheet">-->

    <!--<link href="https://fonts.googleapis.com/css?family=Material+Icons" rel="stylesheet">-->


    <!--<script src="https://bossanova.uk/jexcel/v4/jexcel.js"></script>
    <script src="https://bossanova.uk/jsuites/v2/jsuites.js"></script>
    <link rel="stylesheet" href="https://bossanova.uk/jexcel/v4/jexcel.css" type="text/css" />
    <link rel="stylesheet" href="https://bossanova.uk/jsuites/v2/jsuites.css" type="text/css" />-->
</head>
<body>
    <div id="app">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 bg-white d-flex">
                    <div v-if="this.$store.state.pagina_planilla" class="mr-auto p-2">
                        <button class="btn btn-success" title="Guardar Plantilla" data-toggle="modal" data-target="#guardar">
                            <i class="fas fa-save fa-fw"></i>
                        </button>
                        <button class="btn btn-info text-light" @click="ver_plantilla" title="Ver Plantilla" data-toggle="modal">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn btn-info text-light" @click="equivalente" title="Equivalentes" data-toggle="modal">
                            <i class="fas fa-equals fa-fw"></i>
                        </button>
                        <button v-if="!this.$store.state.vertical" @click="mapeo_analitos" class="btn btn-info text-light" title="Mapeo de Analitos" data-toggle="modal">
                            <i class="fas fa-sort fa-fw"></i>
                        </button>
                        <button class="btn btn-danger" v-if="this.$store.state.editando" title="Elimina Plantilla" data-toggle="modal" data-target="#eliminarPlanilla">
                            <i class="fas fa-trash-alt fa-fw"></i>
                        </button>
                        <button class="btn btn-primary" title="Buscar Plantilla" data-toggle="modal" data-target="#buscarPlantilla">
                            <i class="fas fa-search fa-fw"></i>
                        </button>
                    </div>
                    <div class="mr-auto pt-3" v-if="this.$store.state.editando">
                        <h5><b>Editando:</b> @{{nombre_planilla}}</h5>
                    </div>
                    <div v-if="this.$store.state.pagina_reporte" class="mr-auto p-2">
                        <button class="btn btn-success" title="Guardar Reporte" @click="guardarReporte" data-toggle="modal">
                            <i class="fas fa-save fa-fw"></i>
                        </button>
                        <button class="btn btn-danger" title="Eliminar Reporte" data-toggle="modal" data-target="#eliminarReporte">
                            <i class="fas fa-trash-alt fa-fw"></i>
                        </button>
                        <button class="btn btn-primary" title="Buscar Reporte" data-toggle="modal" data-target="#buscarReporte">
                            <i class="fas fa-search fa-fw"></i>
                        </button>
                    </div>
                    <div v-if="this.$store.state.pagina_generar" class="mr-auto p-2">
                    </div>
                    <div class="p-2">
                        <a href="{{url('/')}}"><button class="btn btn-primary" title="Inicio">
                            <i class="fas fa-home fa-fw"></i>
                        </button></a>
                        <a href="{{url('/plantilla')}}">
                            <button class="btn btn-primary" title="Diseñar Plantilla">
                                <i class="fas fa-swatchbook fa-fw"></i>
                            </button>
                        </a>
                        <!--<a href="{{url('/equivalente')}}">
                            <button class="btn btn-primary" title="Equivalencia">
                            <i class="fas fa-equals fa-fw"></i>
                            </button>
                        </a>-->
                        <a href="{{url('/reporte')}}">
                            <button class="btn btn-primary" title="Crear Reporte">
                                <i class="fas fa-clipboard fa-fw"></i>
                            </button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <main class="py-4">
            @yield('content')
        </main>

        <!-- Modal Guardar Planilla-->
        <div class="modal fade" id="guardar" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Guardar</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input class="form-control" v-model="nombre_planilla">
                    <small id="emailHelp" class="form-text text-muted">Ingrese nombre de la planilla</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" @click="guardar" id="btn-simple">Guardar</button>
                </div>
                </div>
            </div>
        </div>
        <!-- Modal Buscar Planilla-->
        <div class="modal fade" id="buscarPlantilla" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Buscar Plantilla</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <select class="selectpicker" v-model="id_planilla" data-live-search="true" multiple data-max-options="1">
                        <option v-for="planilla in planillas" :key="planilla.id" :value="planilla.id">@{{planilla.nombre_planilla}}</option>
                    </select>
                    <small id="emailHelp" class="form-text text-muted">Ingrese nombre de la planilla</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" @click="editar_planilla" id="btn-simple">
                        <div v-if="cargando_planilla" class="spinner-border spinner-border-sm text-light" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                        Editar
                    </button>
                </div>
                </div>
            </div>
        </div>
        <!-- Modal Eliminar Planilla AS 14_02 14-02-->
        <div class="modal fade" id="eliminarPlanilla" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Eliminar Planilla</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p id="exampleModalLabel">¿Está seguro que desea eliminar la Planilla?</p>                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-danger" @click="eliminar" id="btn-simple">                        
                        Eliminar
                    </button>
                </div>
                </div>
            </div>
        </div>
        <!-- Modal Guardar Reporte -->
        <div class="modal fade" id="guardarReporte" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Guardar</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input class="form-control" v-model="nombre_planilla">
                    <small id="emailHelp" class="form-text text-muted">Ingrese nombre de la planilla</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" @click="guardar" id="btn-simple">Guardar</button>
                </div>
                </div>
            </div>
        </div>
        <!-- Modal Buscar Reporte-->
        <div class="modal fade" id="buscarReporte" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Buscar Reporte</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <select class="selectpicker" v-model="id_reporte" data-live-search="true" multiple data-max-options="1">
                        <option v-for="reporte in reportes" :key="reporte.id" :value="reporte.id">@{{reporte.nombre_reporte}}</option>
                    </select>
                    <small id="emailHelp" class="form-text text-muted">Ingrese nombre del Reporte</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" @click="editar_reporte" id="btn-simple">
                        <div v-if="cargando_reporte" class="spinner-border spinner-border-sm text-light" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                        Editar
                    </button>
                </div>
                </div>
            </div>
        </div>
        <!-- Modal Eliminar  Reporte AS 14_02 14-02-->                
        <div class="modal fade" id="eliminarReporte" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Eliminar Reporte</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p id="exampleModalLabel">¿Está seguro que desea eliminar el Reporte?</p>                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-danger" @click="eliminar_Reporte" id="btn-simple">                        
                        Eliminar
                    </button>
                </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="seguardoReporte" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Reporte</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p id="emailHelp" class="form-text">Se guardo correctamente el reporte</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
