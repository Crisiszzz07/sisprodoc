<?php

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

Route::get('/', function () {
   return view('welcome');
})->name('inicio');

//Route::get('/', 'HomeController@index')->name('home');

Route::get('/clear-cache', function () {
   echo Artisan::call('config:clear');
   return back()->withInput()->with('UpdateMessage','Proceso realizado correctamente.');
})->name('limpiarcache');

Auth::routes(['register' => true]);

Route::get('/home', 'HomeController@index')->name('home');

Route::get('/notificacion', 'HomeController@notificacionindex')->name('Notificacion');

//InvestigacionAsociada
Route::get('/propuestasasociadas', 'Procesos\Estudiante\InvestigacionAsociadaController@index')
    ->name('InvestigacionAsociada.index')->middleware('permission:PropuestaInvestigacion.index');

Route::get('/propuestasasociadas/{propuesta_investigacion}/aceptar', 'Procesos\Estudiante\InvestigacionAsociadaController@aceptar')
    ->name('InvestigacionAsociada.aceptar')->middleware('permission:PropuestaInvestigacion.edit');

Route::get('/propuestasasociadas/{propuesta_investigacion}/rechazar', 'Procesos\Estudiante\InvestigacionAsociadaController@rechazar')
    ->name('InvestigacionAsociada.rechazar')->middleware('permission:PropuestaInvestigacion.edit');

//Usuarios
Route::get('/usuarios', 'Configuracion\UsuarioController@index')
    ->name('Usuario.index')->middleware('permission:Usuario.index');

Route::get('/usuarios/{usuario}/ver', 'Configuracion\UsuarioController@show')
    ->name('Usuario.show')->middleware('permission:Usuario.show');

Route::get('/usuarios/nuevo', 'Configuracion\UsuarioController@create')
    ->name('Usuario.create')->middleware('permission:Usuario.create');

Route::post('/usuarios', 'Configuracion\UsuarioController@store')
    ->name('Usuario.store')->middleware('permission:Usuario.create');

Route::get('/usuarios/{usuario}/editar', 'Configuracion\UsuarioController@edit')
    ->name('Usuario.edit')->middleware('permission:Usuario.edit');

Route::put('/usuarios/{usuario}', 'Configuracion\UsuarioController@update')
    ->name('Usuario.update')->middleware('permission:Usuario.edit');

Route::delete('/usuarios/{usuario}', 'Configuracion\UsuarioController@destroy')
    ->name('Usuario.destroy')->middleware('permission:Usuario.destroy');

//Perfiles
Route::get('/perfiles', 'Configuracion\PerfilController@index')
    ->name('Perfil.index')->middleware('permission:Perfil.index');

Route::get('/perfiles/{perfil}/ver', 'Configuracion\PerfilController@show')
    ->name('Perfil.show')->middleware('permission:Perfil.show');

Route::get('/perfiles/nuevo', 'Configuracion\PerfilController@create')
    ->name('Perfil.create')->middleware('permission:Perfil.create');

Route::post('/perfiles', 'Configuracion\PerfilController@store')
    ->name('Perfil.store')->middleware('permission:Perfil.create');

Route::get('/perfiles/{perfil}/editar', 'Configuracion\PerfilController@edit')
    ->name('Perfil.edit')->middleware('permission:Perfil.edit');

Route::put('/perfiles/{perfil}', 'Configuracion\PerfilController@update')
    ->name('Perfil.update')->middleware('permission:Perfil.edit');

Route::delete('/perfiles/{perfil}', 'Configuracion\PerfilController@destroy')
    ->name('Perfil.destroy')->middleware('permission:Perfil.destroy');

//Parámetros del sistema
Route::get('/parametrossistema', 'ParametrosSistemaController@index')
    ->name('ParametrosSistema.index')->middleware('permission:ParametrosSistema.index');

Route::get('/parametrossistema/{parametro}/editar', 'ParametrosSistemaController@edit')
    ->name('ParametrosSistema.edit')->middleware('permission:ParametrosSistema.edit');

Route::put('/parametrossistema/{parametro_sistema}', 'ParametrosSistemaController@update')
    ->name('ParametrosSistema.update')->middleware('permission:ParametrosSistema.edit');

//Servidor de correo electrónico
Route::get('/servidorcorreoelectronico/editar', 'Configuracion\ServidorCorreoElectronicoController@edit')
    ->name('ServidorCorreoElectronico.edit')->middleware('permission:ServidorCorreoElectronico.edit');

Route::put('/servidorcorreoelectronico', 'Configuracion\ServidorCorreoElectronicoController@update')
    ->name('ServidorCorreoElectronico.update')->middleware('permission:ServidorCorreoElectronico.edit');    

Route::get('/servidorcorreoelectronico/test', 'Configuracion\ServidorCorreoElectronicoController@test')
    ->name('ServidorCorreoElectronico.test')->middleware('permission:ServidorCorreoElectronico.edit');

//Calendario Académico
Route::get('/calendarioacademico', 'PeriodoAcademicoController@index')
    ->name('CalendarioAcademico.index')->middleware('permission:CalendarioAcademico.index');
    
Route::put('/calendarioacademico', 'PeriodoAcademicoController@update')
    ->name('CalendarioAcademico.update')->middleware('permission:CalendarioAcademico.edit');

//Lineas de investigación
Route::get('/lineasinvestigacion', 'Configuracion\LineaInvestigacion\LineaInvestigacionController@index')
    ->name('LineaInvestigacion.index')->middleware('permission:LineaInvestigacion.index');

Route::get('/lineasinvestigacion/{linea_investigacion}/ver', 'Configuracion\LineaInvestigacion\LineaInvestigacionController@show')
    ->name('LineaInvestigacion.show')->middleware('permission:LineaInvestigacion.show');

Route::get('/lineasinvestigacion/nuevo', 'Configuracion\LineaInvestigacion\LineaInvestigacionController@create')
    ->name('LineaInvestigacion.create')->middleware('permission:LineaInvestigacion.create');

Route::post('/lineasinvestigacion', 'Configuracion\LineaInvestigacion\LineaInvestigacionController@store')
    ->name('LineaInvestigacion.store')->middleware('permission:LineaInvestigacion.create');

Route::get('/lineasinvestigacion/{linea_investigacion}/editar', 'Configuracion\LineaInvestigacion\LineaInvestigacionController@edit')
    ->name('LineaInvestigacion.edit')->middleware('permission:LineaInvestigacion.edit');

Route::put('/lineasinvestigacion/{linea_investigacion}', 'Configuracion\LineaInvestigacion\LineaInvestigacionController@update')
    ->name('LineaInvestigacion.update')->middleware('permission:LineaInvestigacion.edit');

Route::delete('/lineasinvestigacion/{linea_investigacion}', 'Configuracion\LineaInvestigacion\LineaInvestigacionController@destroy')
    ->name('LineaInvestigacion.destroy')->middleware('permission:LineaInvestigacion.destroy');

//Subineas de investigación
Route::get('/sublineasinvestigacion', 'Configuracion\LineaInvestigacion\SublineaInvestigacionController@index')
    ->name('SublineaInvestigacion.index')->middleware('permission:SublineaInvestigacion.index');

Route::get('/sublineasinvestigacion/{sublinea_investigacion}/ver', 'Configuracion\LineaInvestigacion\SublineaInvestigacionController@show')
    ->name('SublineaInvestigacion.show')->middleware('permission:SublineaInvestigacion.show');

Route::get('/sublineasinvestigacion/nuevo', 'Configuracion\LineaInvestigacion\SublineaInvestigacionController@create')
    ->name('SublineaInvestigacion.create')->middleware('permission:SublineaInvestigacion.create');

Route::post('/sublineasinvestigacion', 'Configuracion\LineaInvestigacion\SublineaInvestigacionController@store')
    ->name('SublineaInvestigacion.store')->middleware('permission:SublineaInvestigacion.create');

Route::get('/sublineasinvestigacion/{sublinea_investigacion}/editar', 'Configuracion\LineaInvestigacion\SublineaInvestigacionController@edit')
    ->name('SublineaInvestigacion.edit')->middleware('permission:SublineaInvestigacion.edit');

Route::put('/sublineasinvestigacion/{sublinea_investigacion}', 'Configuracion\LineaInvestigacion\SublineaInvestigacionController@update')
    ->name('SublineaInvestigacion.update')->middleware('permission:SublineaInvestigacion.edit');

Route::delete('/sublineasinvestigacion/{sublinea_investigacion}', 'Configuracion\LineaInvestigacion\SublineaInvestigacionController@destroy')
    ->name('SublineaInvestigacion.destroy')->middleware('permission:SublineaInvestigacion.destroy');

//Campos de investigación
Route::get('/camposinvestigacion', 'Configuracion\LineaInvestigacion\CampoInvestigacionController@index')
    ->name('CampoInvestigacion.index')->middleware('permission:CampoInvestigacion.index');

Route::get('/camposinvestigacion/{campo_investigacion}/ver', 'Configuracion\LineaInvestigacion\CampoInvestigacionController@show')
    ->name('CampoInvestigacion.show')->middleware('permission:CampoInvestigacion.show');

Route::get('/camposinvestigacion/nuevo', 'Configuracion\LineaInvestigacion\CampoInvestigacionController@create')
    ->name('CampoInvestigacion.create')->middleware('permission:CampoInvestigacion.create');

Route::post('/camposinvestigacion', 'Configuracion\LineaInvestigacion\CampoInvestigacionController@store')
    ->name('CampoInvestigacion.store')->middleware('permission:CampoInvestigacion.create');

Route::get('/camposinvestigacion/{campo_investigacion}/editar', 'Configuracion\LineaInvestigacion\CampoInvestigacionController@edit')
    ->name('CampoInvestigacion.edit')->middleware('permission:CampoInvestigacion.edit');

Route::put('/camposinvestigacion/{campo_investigacion}', 'Configuracion\LineaInvestigacion\CampoInvestigacionController@update')
    ->name('CampoInvestigacion.update')->middleware('permission:CampoInvestigacion.edit');

Route::delete('/camposinvestigacion/{campo_investigacion}', 'Configuracion\LineaInvestigacion\CampoInvestigacionController@destroy')
    ->name('CampoInvestigacion.destroy')->middleware('permission:CampoInvestigacion.destroy');

//Tema propuesto
Route::get('/temaspropuestos', 'Configuracion\LineaInvestigacion\TemaPropuestoController@index')
    ->name('TemaPropuesto.index')->middleware('permission:TemaPropuesto.index');

Route::get('/temaspropuestos/{tema_propuesto}/ver', 'Configuracion\LineaInvestigacion\TemaPropuestoController@show')
    ->name('TemaPropuesto.show')->middleware('permission:TemaPropuesto.show');

Route::get('/temaspropuestos/nuevo', 'Configuracion\LineaInvestigacion\TemaPropuestoController@create')
    ->name('TemaPropuesto.create')->middleware('permission:TemaPropuesto.create');

Route::post('/temaspropuestos', 'Configuracion\LineaInvestigacion\TemaPropuestoController@store')
    ->name('TemaPropuesto.store')->middleware('permission:TemaPropuesto.create');

Route::get('/temaspropuestos/{tema_propuesto}/editar', 'Configuracion\LineaInvestigacion\TemaPropuestoController@edit')
    ->name('TemaPropuesto.edit')->middleware('permission:TemaPropuesto.edit');

Route::put('/temaspropuestos/{tema_propuesto}', 'Configuracion\LineaInvestigacion\TemaPropuestoController@update')
    ->name('TemaPropuesto.update')->middleware('permission:TemaPropuesto.edit');

Route::delete('/temaspropuestos/{tema_propuesto}', 'Configuracion\LineaInvestigacion\TemaPropuestoController@destroy')
    ->name('TemaPropuesto.destroy')->middleware('permission:TemaPropuesto.destroy');

//Area
Route::get('/areas', 'AreaController@index')
    ->name('Area.index')->middleware('permission:Area.index');

Route::get('/areas/{area}/ver', 'AreaController@show')
    ->name('Area.show')->middleware('permission:Area.show');

Route::get('/areas/nuevo', 'AreaController@create')
    ->name('Area.create')->middleware('permission:Area.create');

Route::post('/areas', 'AreaController@store')
    ->name('Area.store')->middleware('permission:Area.create');

Route::get('/areas/{area}/editar', 'AreaController@edit')
    ->name('Area.edit')->middleware('permission:Area.edit');

Route::put('/areas/{area}', 'AreaController@update')
    ->name('Area.update')->middleware('permission:Area.edit');

Route::delete('/areas/{area}', 'AreaController@destroy')
    ->name('Area.destroy')->middleware('permission:Area.destroy');

//Componente
Route::get('/componentes', 'Configuracion\ComponenteController@index')
    ->name('Componente.index')->middleware('permission:Componente.index');

Route::get('/componentes/{componente}/ver', 'Configuracion\ComponenteController@show')
    ->name('Componente.show')->middleware('permission:Componente.show');

Route::get('/componentes/nuevo', 'Configuracion\ComponenteController@create')
    ->name('Componente.create')->middleware('permission:Componente.create');

Route::post('/componentes', 'Configuracion\ComponenteController@store')
    ->name('Componente.store')->middleware('permission:Componente.create');

Route::get('/componentes/{componente}/editar', 'Configuracion\ComponenteController@edit')
    ->name('Componente.edit')->middleware('permission:Componente.edit');

Route::put('/componentes/{componente}', 'Configuracion\ComponenteController@update')
    ->name('Componente.update')->middleware('permission:Componente.edit');

Route::delete('/componentes/{componente}', 'Configuracion\ComponenteController@destroy')
    ->name('Componente.destroy')->middleware('permission:Componente.destroy');

//Formato
Route::get('/formatos', 'Configuracion\FormatoController@index')
    ->name('Formato.index')->middleware('permission:Formato.index');
    
Route::put('/formatos/{formato}', 'Configuracion\FormatoController@update')
->name('Formato.update')->middleware('permission:Formato.edit');

Route::get('/formatos/{formato}/descargar', 'Configuracion\FormatoController@download')
    ->name('Formato.download')->middleware('permission:Formato.index');

//Consultas e Informes
//Proyectos de grado
Route::get('/informeproyectogrado', 'ConsultasInformes\InformeProyectoGradoController@index')
    ->name('InformeProyectoGrado.index')->middleware('permission:InformeProyectoGrado.index');

Route::get('/consultasinformes', 'ConsultasInformes\InformeProyectoGradoController@generar')
    ->name('InformeProyectoGrado.generar')->middleware('permission:InformeProyectoGrado.index');

//Estadisticas generales
Route::get('/informeestadisticasgenerales', 'ConsultasInformes\InformeEstadisticasGeneralesController@index')
    ->name('InformeEstadisticasGenerales.index')->middleware('permission:InformeEstadisticasGenerales.index');

Route::get('/informeestadisticageneral', 'ConsultasInformes\InformeEstadisticasGeneralesController@generar')
    ->name('InformeEstadisticasGenerales.generar')->middleware('permission:InformeEstadisticasGenerales.index');

//Seguimiento de procesos
Route::get('/seguimientoprocesos', 'ConsultasInformes\SeguimientoProcesosController@index')
    ->name('InformeSeguimientoProcesos.index')->middleware('permission:InformeSeguimientoProcesos.index');

Route::get('/seguimientoprocesos/{investigacion}/ver', 'ConsultasInformes\SeguimientoProcesosController@show')
    ->name('InformeSeguimientoProcesos.show')->middleware('permission:InformeSeguimientoProcesos.index');

Route::get('/seguimientoprocesos/{investigacion}/descargar', 'ConsultasInformes\SeguimientoProcesosController@download')
    ->name('InformeSeguimientoProcesos.download')->middleware('permission:InformeSeguimientoProcesos.index');

Route::get('/seguimientoprocesos/{investigacion}/descargarautorizacion', 'ConsultasInformes\SeguimientoProcesosController@downloadautorizacion')
    ->name('InformeSeguimientoProcesos.downloadautorizacion')->middleware('permission:InformeSeguimientoProcesos.index');

//Procesos
//Propuesta de investigación
Route::get('/propuestasinvestigacion', 'Procesos\Estudiante\PropuestaInvestigacionController@index')
    ->name('PropuestaInvestigacion.index')->middleware('permission:PropuestaInvestigacion.index');

Route::get('/propuestasinvestigacion/{propuesta_investigacion}/ver', 'Procesos\Estudiante\PropuestaInvestigacionController@show')
    ->name('PropuestaInvestigacion.show')->middleware('permission:PropuestaInvestigacion.show');

Route::get('/propuestasinvestigacion/nuevo', 'Procesos\Estudiante\PropuestaInvestigacionController@create')
    ->name('PropuestaInvestigacion.create')->middleware('permission:PropuestaInvestigacion.create');

Route::post('/propuestasinvestigacion', 'Procesos\Estudiante\PropuestaInvestigacionController@store')
    ->name('PropuestaInvestigacion.store')->middleware('permission:PropuestaInvestigacion.create');

Route::get('/propuestasinvestigacion/{propuesta_investigacion}/editar', 'Procesos\Estudiante\PropuestaInvestigacionController@edit')
    ->name('PropuestaInvestigacion.edit')->middleware('permission:PropuestaInvestigacion.edit');

Route::put('/propuestasinvestigacion/{propuesta_investigacion}', 'Procesos\Estudiante\PropuestaInvestigacionController@update')
    ->name('PropuestaInvestigacion.update')->middleware('permission:PropuestaInvestigacion.edit');

Route::delete('/propuestasinvestigacion/{propuesta_investigacion}', 'Procesos\Estudiante\PropuestaInvestigacionController@destroy')
    ->name('PropuestaInvestigacion.destroy')->middleware('permission:PropuestaInvestigacion.destroy');

Route::get('/propuestasinvestigacion/{propuesta_investigacion}/descargar', 'Procesos\Estudiante\PropuestaInvestigacionController@download')
    ->name('PropuestaInvestigacion.download')->middleware('permission:PropuestaInvestigacion.show');

Route::get('/propuestasinvestigacion/{propuesta_investigacion}/validar', 'Procesos\Estudiante\PropuestaInvestigacionController@validar')
    ->name('PropuestaInvestigacion.validar')->middleware('permission:PropuestaInvestigacion.edit');

Route::get('/propuestasinvestigacion/{propuesta_investigacion}/verpdf', 'Procesos\Estudiante\PropuestaInvestigacionController@showpropuesta')
    ->name('PropuestaInvestigacion.showpdf')->middleware('permission:PropuestaInvestigacion.show');

Route::get('propuestasinvestigacion/{propuesta_investigacion}/{componente}/edit', [
    'as' => 'PropuestaInvestigacion.componente',
    'uses' => 'Procesos\Estudiante\PropuestaInvestigacionController@edit',
]);

Route::put('propuestasinvestigacion/{propuesta_investigacion}/{componente_investigacion}', [
    'as' => 'PropuestaInvestigacion.actualizar_componente',
    'uses' => 'Procesos\Estudiante\PropuestaInvestigacionController@update',
]);

Route::get('/propuestasinvestigacion/{propuesta_investigacion}/estudiante', 'Procesos\Estudiante\PropuestaInvestigacionController@estudiante')
    ->name('PropuestaInvestigacion.estudiante')->middleware('permission:PropuestaInvestigacion.edit');

Route::get('/propuestasinvestigacion/{propuesta_investigacion}/consultarestudiante', 'Procesos\Estudiante\PropuestaInvestigacionController@consultarestudiante')
    ->name('PropuestaInvestigacion.consultarestudiante')->middleware('permission:PropuestaInvestigacion.edit');

Route::get('/propuestasinvestigacion/{propuesta_investigacion}/asociarestudiante', 'Procesos\Estudiante\PropuestaInvestigacionController@asociarestudiante')
    ->name('PropuestaInvestigacion.asociarestudiante')->middleware('permission:PropuestaInvestigacion.edit');

//Anteproyecto
Route::get('/anteproyecto', 'Procesos\Estudiante\AnteproyectoController@index')
    ->name('Anteproyecto.index')->middleware('permission:Anteproyecto.index');

Route::get('/anteproyecto/{anteproyecto}/ver', 'Procesos\Estudiante\AnteproyectoController@show')
    ->name('Anteproyecto.show')->middleware('permission:Anteproyecto.show');

Route::get('/anteproyecto/{anteproyecto}/editar', 'Procesos\Estudiante\AnteproyectoController@edit')
    ->name('Anteproyecto.edit')->middleware('permission:Anteproyecto.edit');

Route::put('/anteproyecto/{anteproyecto}', 'Procesos\Estudiante\AnteproyectoController@update')
    ->name('Anteproyecto.update')->middleware('permission:Anteproyecto.edit');

Route::get('/anteproyecto/{anteproyecto}/descargar', 'Procesos\Estudiante\AnteproyectoController@download')
    ->name('Anteproyecto.download')->middleware('permission:Anteproyecto.show');

Route::get('/anteproyecto/{anteproyecto}/descargarrevision', 'Procesos\Estudiante\AnteproyectoController@descargarrevision')
    ->name('Anteproyecto.descargarrevision')->middleware('permission:Anteproyecto.show');
    
Route::get('/anteproyecto/{anteproyecto}/validar', 'Procesos\Estudiante\AnteproyectoController@validar')
    ->name('Anteproyecto.validar')->middleware('permission:Anteproyecto.edit');

//Proyecto de Grado
Route::get('/proyecto', 'Procesos\Estudiante\ProyectoGradoController@index')
    ->name('ProyectoGrado.index')->middleware('permission:ProyectoGrado.index');

Route::get('/proyecto/{proyecto}/ver', 'Procesos\Estudiante\ProyectoGradoController@show')
    ->name('ProyectoGrado.show')->middleware('permission:ProyectoGrado.show');

Route::get('/proyecto/{proyecto}/editar', 'Procesos\Estudiante\ProyectoGradoController@edit')
    ->name('ProyectoGrado.edit')->middleware('permission:ProyectoGrado.edit');

Route::put('/proyecto/{proyecto}', 'Procesos\Estudiante\ProyectoGradoController@update')
    ->name('ProyectoGrado.update')->middleware('permission:ProyectoGrado.edit');
    
Route::get('/proyecto/{proyecto}/descargar', 'Procesos\Estudiante\ProyectoGradoController@download')
    ->name('ProyectoGrado.download')->middleware('permission:ProyectoGrado.show');

Route::get('/proyecto/{proyecto}/descargarrevision', 'Procesos\Estudiante\ProyectoGradoController@descargarrevision')
    ->name('ProyectoGrado.descargarrevision')->middleware('permission:ProyectoGrado.show');
    
Route::get('/proyecto/{proyecto}/validar', 'Procesos\Estudiante\ProyectoGradoController@validar')
    ->name('ProyectoGrado.validar')->middleware('permission:ProyectoGrado.edit');

//Asociar Estudiante A Propuesta
Route::get('/asociarestudiantepropuesta', 'Procesos\AsociarEstudiantePropuestaController@index')
    ->name('AsociarEstudiantePropuesta.index');

Route::get('/asociarestudiantepropuesta/{propuesta_investigacion}/editar', 'Procesos\AsociarEstudiantePropuestaController@edit')
    ->name('AsociarEstudiantePropuesta.edit');

Route::put('/asociarestudiantepropuesta/{propuesta_investigacion}', 'Procesos\AsociarEstudiantePropuestaController@update')
    ->name('AsociarEstudiantePropuesta.update');

//Asignación de tutor
Route::get('/asignaciontutor', 'Procesos\AsignacionTutorController@index')
    ->name('AsignacionTutor.index')->middleware('permission:AsignacionTutor.index');

Route::get('/asignaciontutor/{propuesta_investigacion}/editar', 'Procesos\AsignacionTutorController@edit')
    ->name('AsignacionTutor.edit')->middleware('permission:AsignacionTutor.edit');

Route::put('/asignaciontutor/{propuesta_investigacion}', 'Procesos\AsignacionTutorController@update')
    ->name('AsignacionTutor.update')->middleware('permission:AsignacionTutor.edit');

Route::get('/asignaciontutor/{propuesta_investigacion}/verpropuesta', 'Procesos\AsignacionTutorController@showpropuesta')
    ->name('AsignacionTutor.showpropuesta')->middleware('permission:AsignacionTutor.index');

//Asignación de jurado
Route::get('/asignacionjurado', 'Procesos\AsignacionJuradoController@index')
    ->name('AsignacionJurado.index');

Route::get('/asignacionjurado/{proyecto}/editar', 'Procesos\AsignacionJuradoController@edit')
    ->name('AsignacionJurado.edit');

Route::put('/asignacionjurado/{proyecto}', 'Procesos\AsignacionJuradoController@update')
    ->name('AsignacionJurado.update');

Route::get('/asignacionjurado/{proyecto}/verpropuesta', 'Procesos\AsignacionJuradoController@download')
    ->name('AsignacionJurado.download');

//Evaluar Investigación
Route::get('/evaluarinvestigacion', 'Procesos\EvaluarInvestigacionController@index')
    ->name('EvaluarInvestigacion.index');

Route::get('/evaluarinvestigacion/{propuesta_investigacion}/editar', 'Procesos\EvaluarInvestigacionController@edit')
    ->name('EvaluarInvestigacion.edit');

Route::put('/evaluarinvestigacion/{propuesta_investigacion}', 'Procesos\EvaluarInvestigacionController@update')
    ->name('EvaluarInvestigacion.update');    

Route::get('/evaluarinvestigacion/{propuesta_investigacion}/verpropuesta', 'Procesos\EvaluarInvestigacionController@showpropuesta')
    ->name('EvaluarInvestigacion.showpropuesta');

//Evaluar Anteproyecto
Route::get('/evaluaranteproyecto', 'Procesos\EvaluarAnteproyectoController@index')
    ->name('EvaluarAnteproyecto.index');

Route::get('/evaluaranteproyecto/{anteproyecto}/editar', 'Procesos\EvaluarAnteproyectoController@edit')
    ->name('EvaluarAnteproyecto.edit');

Route::put('/evaluaranteproyecto/{anteproyecto}', 'Procesos\EvaluarAnteproyectoController@update')
    ->name('EvaluarAnteproyecto.update');    

Route::get('/evaluaranteproyecto/{anteproyecto}/veranteproyecto', 'Procesos\EvaluarAnteproyectoController@showanteproyecto')
    ->name('EvaluarAnteproyecto.showanteproyecto');

//Evaluar Proyecto de grado
Route::get('/evaluarproyectogrado', 'Procesos\EvaluarProyectoGradoController@index')
    ->name('EvaluarProyectoGrado.index');

Route::get('/evaluarproyectogrado/{proyecto}/editar', 'Procesos\EvaluarProyectoGradoController@edit')
    ->name('EvaluarProyectoGrado.edit');

Route::put('/evaluarproyectogrado/{proyecto}', 'Procesos\EvaluarProyectoGradoController@update')
    ->name('EvaluarProyectoGrado.update');    

Route::get('/evaluarproyectogrado/{proyecto}/veranteproyecto', 'Procesos\EvaluarProyectoGradoController@showeproyecto')
    ->name('EvaluarProyectoGrado.showproyecto');

//Certificar Proyecto de grado
Route::get('/certificarproyectogrado', 'Procesos\CertificarProyectoGradoController@index')
    ->name('CertificarProyectoGrado.index');

Route::get('/certificarproyectogrado/{proyecto}/editar', 'Procesos\CertificarProyectoGradoController@edit')
    ->name('CertificarProyectoGrado.edit');

Route::put('/certificarproyectogrado/{proyecto}', 'Procesos\CertificarProyectoGradoController@update')
    ->name('CertificarProyectoGrado.update');    

Route::get('/certificarproyectogrado/{proyecto}/veranteproyecto', 'Procesos\CertificarProyectoGradoController@showeproyecto')
    ->name('CertificarProyectoGrado.showproyecto');

//Historico investigación
Route::get('/historicoinvestigacion', 'Procesos\HistoricoInvestigacionController@index')
    ->name('HistoricoInvestigacion.index')->middleware('permission:HistoricoInvestigacion.index');

Route::get('/historicoinvestigacion/{historico_investigacion}/ver', 'Procesos\HistoricoInvestigacionController@show')
    ->name('HistoricoInvestigacion.show')->middleware('permission:HistoricoInvestigacion.show');

Route::get('/historicoinvestigacion/nuevo', 'Procesos\HistoricoInvestigacionController@create')
    ->name('HistoricoInvestigacion.create')->middleware('permission:HistoricoInvestigacion.create');

Route::post('/historicoinvestigacion', 'Procesos\HistoricoInvestigacionController@store')
    ->name('HistoricoInvestigacion.store')->middleware('permission:HistoricoInvestigacion.create');

Route::get('/historicoinvestigacion/{historico_investigacion}/editar', 'Procesos\HistoricoInvestigacionController@edit')
    ->name('HistoricoInvestigacion.edit')->middleware('permission:HistoricoInvestigacion.edit');

Route::put('/historicoinvestigacion/{historico_investigacion}', 'Procesos\HistoricoInvestigacionController@update')
    ->name('HistoricoInvestigacion.update')->middleware('permission:HistoricoInvestigacion.edit');

Route::get('/historicoinvestigacion/{historico_investigacion}/descargar', 'Procesos\HistoricoInvestigacionController@download')
    ->name('HistoricoInvestigacion.download');

Route::get('/historicoinvestigacion/{id_adicional}/descargaradicional', 'Procesos\HistoricoInvestigacionController@downloadadicional')
    ->name('HistoricoInvestigacion.downloadadicional');

Route::delete('/historicoinvestigacion/{historico_investigacion}', 'Procesos\HistoricoInvestigacionController@destroy')
    ->name('HistoricoInvestigacion.destroy')->middleware('permission:HistoricoInvestigacion.destroy');

Route::get('/historicoinvestigacion/importar', 'Procesos\HistoricoInvestigacionController@import')
    ->name('HistoricoInvestigacion.import')->middleware('permission:HistoricoInvestigacion.create');

Route::get('/historicoinvestigacion/descargarplantilla', 'Procesos\HistoricoInvestigacionController@downloadplantilla')
    ->name('HistoricoInvestigacion.downloadplantilla');

//Generador PDF
//PDF Formato Propuesta de investigación
Route::get('/plantillapdf/{propuesta_investigacion}/ver', 'PdfController@showpropuesta')
    ->name('Pdf.show');

