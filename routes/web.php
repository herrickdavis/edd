<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/*Route::get('/', function () {
    return view('welcome');
});*/
Route::get('/', 'GenerarController@index')->name('generar');
Route::get('/generar', 'GenerarController@generar')->name('generarUsuario');
Route::get('/plantilla', 'InicioController@index')->name('editar');

Route::get('/reporte', 'ReporteController@index')->name('reporte');
Route::get('/equivalente', 'EquivalentesController@index')->name('equivalente');

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');
//Route::apiResource('api', 'Api/ApiController');
Route::apiResource('api/GetDataBatch', 'Api\GetDataBatchController');
Route::apiResource('api/GetDataConfiguracion', 'Api\GetDataConfiguracionController');
Route::apiResource('api/SetDataPlanilla', 'Api\SetDataPlanillaController');
Route::apiResource('api/GetDataPais', 'Api\GetDataPaisController');
Route::apiResource('api/GetTipoServicio', 'Api\GetTipoServicioController');
Route::apiResource('api/GetDataMatriz', 'Api\GetDataMatrizController');
Route::apiResource('api/GetDataEmpresa', 'Api\GetDataEmpresaController');
Route::apiResource('api/GetDataPlanilla', 'Api\GetDataPlanillaController');
Route::apiResource('api/GetDataEquivalente', 'Api\GetDataEquivalenteController');
Route::apiResource('api/GetReporte', 'Api\GetReporteController');
Route::apiResource('api/GetReporteH', 'Api\GetReporteHController');
Route::apiResource('api/DownloadReporte', 'Api\DownloadReporteController');
Route::apiResource('api/GetDataReporte', 'Api\GetDataReporteController');
Route::apiResource('api/SetDataReporte', 'Api\SetDataReporteController');
