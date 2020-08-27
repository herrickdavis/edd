<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>

    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/66b016d0c4.js" crossorigin="anonymous"></script>

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/@mdi/font@4.x/css/materialdesignicons.min.css" rel="stylesheet">
    
    <link href="https://fonts.googleapis.com/css?family=Material+Icons" rel="stylesheet">
    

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
                    <div class="mr-auto p-2">
                        <button class="btn btn-primary" title="Diseñar Plantilla" data-toggle="modal" data-target="#guardar">
                            <i class="far fa-save"></i>
                        </button>
                        <button class="btn btn-primary" title="Diseñar Plantilla" data-toggle="modal" data-target="#inicialModal">
                            <i class="far fa-trash-alt"></i>
                        </button>
                    </div>
                    <div class="p-2">
                        <button class="btn btn-primary" title="Diseñar Plantilla" data-toggle="modal" data-target="#inicialModal">
                            <i class="fas fa-swatchbook fa-fw"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <main class="py-4">
            @yield('content')
        </main>

        <!-- Modal Config-->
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
    </div>
</body>
</html>
