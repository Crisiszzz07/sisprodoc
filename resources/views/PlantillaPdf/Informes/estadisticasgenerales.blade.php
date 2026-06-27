<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="author" content="Jorge Carbal">

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
<body>
  <div class="container">
    <div class="row">
      <div id="header" class="col-12">
        <table id="tbheader" style="width:100%">
          <tr>
            @if(Storage::disk('public')->exists($parametros_sistema[0]->valor)){
            <td rowspan="3" style="width: 185px; height: 83px; text-align: center;"><img src="{{$parametros_sistema[0]->valor}}" style="max-width: 120px; max-height: 60px"></td>
            @else
            <td rowspan="3" style="width: 185px; height: 83px; text-align: center;"><img src="img/logopordefecto.png" style="max-width: 120px; max-height: 60px"></td>
            @endif
            <td  style="width: 307px; font-size: 11pt; font-weight: bold; text-align: center;">FACULTAD DE CIENCIAS ECONÓMICAS, ADMINISTRATIVAS Y CONTABLES</td>
          </tr>
          <tr>
            <td style="width: 307px; font-size: 10pt; font-weight: bold; text-align: center;">PROGRAMA DE ADMINISTRACIÓN DE EMPRESAS</td>
          </tr>
          <tr>
            <td  style="width: 307px; font-size: 10pt; font-weight: bold; text-align: center;">INVESTIGACIÓN FORMATIVA: TRABAJOS DE GRADO            </td>
          </tr>
        </table>
      </div>
    </div>
    
    <div class="row">
    <h3>Totales por año</h3>

      <div class="col-4">
        <table class="table">
          <thead class="table-dark">
            <tr>
              <th scope="col">Año</th>
              <th scope="col">Total</th>
            </tr>
          </thead>
          <tbody>
            @foreach($totalesporanno as $totalporanno)
            <tr>
              <td>{{$totalporanno->anno}}</td>
              <td>{{$totalporanno->total}}</td>
            </tr>
            @endforeach
          </tbody>
          <tfoot>
            <tr>
              <td>TOTALES</td>
              <td>{{$totaltrabajos}}</td>
            </tr>
          </tfoot>
        </table>
      </div>
      <div class="col-4">
          {!! $chartjsanno->render() !!}
      </div>
    </div>

    <br/>
    <div class="row" style="page-break-before: always;">
    <h3>Totales por año y periodo</h3>

      <div class="col-4">
        <table class="table">
          <thead class="table-dark">
            <tr>
              <th scope="col">Año</th>
              <th scope="col">Periodo</th>
              <th scope="col">Total</th>
            </tr>
          </thead>
          <tbody>
            @foreach($totalesporperiodo as $totalporperiodo)
            <tr>
              <td>{{$totalporperiodo->anno}}</td>
              <td>{{$totalporperiodo->periodo}}</td>
              <td>{{$totalporperiodo->total}}</td>
            </tr>
            @endforeach
          </tbody>
          <tfoot>
            <tr>
              <td>TOTALES</td>
              <td></td>
              <td>{{$totaltrabajosperiodo}}</td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>

    <br/>
    <div class="row" style="page-break-before: always;">
    <h3>Totales por tipo</h3>

      <div class="col-4">
        <table class="table">
          <thead class="table-dark">
            <tr>
              <th scope="col">Tipo</th>
              <th scope="col">Total</th>
            </tr>
          </thead>
          <tbody>
            @foreach($totalesporarea as $totalporarea)
            <tr>
              <td>{{$totalporarea->area}}</td>
              <td>{{$totalporarea->total}}</td>
            </tr>
            @endforeach
          </tbody>
          <tfoot>
            <tr>
              <td>TOTALES</td>
              <td>{{$totaltrabajosarea}}</td>
            </tr>
          </tfoot>
        </table>
      </div>
      <div class="col-4">
          {!! $chartjsarea->render() !!}
      </div>
    </div>

  </div>
 <script type="text/javascript" src="{{ asset('js/chart.js') }}"></script>
</body>
</html>
