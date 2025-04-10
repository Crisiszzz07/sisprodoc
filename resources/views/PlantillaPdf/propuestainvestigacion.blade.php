<html>
<head>
  <style>
    @page { margin: 164px 45px 0px 95px; font-family: Arial, Helvetica, sans-serif;}
    #header { position: fixed; left: 0px; top: -127px; right: 0px; height: 108px; }
    #footer { position: fixed; left: 0px; bottom: -180px; right: 0px; height: 150px; background-color: lightblue; }
    #footer .page:after { content: counter(page, upper-roman); }
    #header #tbheader, th, td {
      border: 1px solid black;
      border-collapse: collapse;
    }
    #content #tbcontenido, th, td {
      border: 1px solid black;
      border-collapse: collapse;
    }

    #content #tbconceptocomite, th, td {
      border: 1px solid black;
      border-collapse: collapse;
    }

    #content #tbvistobueno, th, td {
      border: 1px solid black;
      border-collapse: collapse;
    }

    #content #tbaprobadopor, th, td {
      border: 1px solid black;
      border-collapse: collapse;
    }
  </style>
<body>
  <div id="header">
    <table id="tbheader" style="width:100%">
      <tr>
        @if(Storage::disk('public')->exists($parametros_sistema[0]->valor)){
        <td rowspan="4" style="width: 185px; height: 83px; text-align: center;"><img src="{{asset($parametros_sistema[0]->valor)}}" style="max-width: 120px; max-height: 60px"></td>
        @else
        <td rowspan="4" style="width: 185px; height: 83px; text-align: center;"><img src="{{asset('img/logopordefecto.png')}}" style="max-width: 120px; max-height: 60px"></td>
        @endif
        <td rowspan="2" style="width: 307px; font-size: 11pt; font-weight: bold; text-align: center;">PROGRAMA DE ADMINISTRACIÓN DE EMPRESAS</td>
        <td  rowspan="1" style="font-size: 10pt;"><span style="font-weight: bold;">Código:</span> 03</td>
      </tr>
      <tr>
        <td  rowspan="1" style="font-size: 9pt;"><span style="font-weight: bold;">Fecha:</span> Mayo 16 del 2014</td>
      </tr>
      <tr>
        <td rowspan="2" style="width: 307px; font-size: 10pt; font-weight: bold; text-align: center;">FORMATO DE PROPUESTA DE INVESTIGACIÓN DE TRABAJOS DE GRADO</td>
        <td rowspan="1" style="font-size: 10pt;"><span style="font-weight: bold;">Versión:</span> 01</td>
      </tr>
      <tr>
        <td rowspan="1" style="font-size: 10pt;"><span style="font-weight: bold;">Aprobado por:</span></td>
      </tr>
    </table>
  </div>

  <div id="footer">
    <p class="page">Page </p>
    pie
  </div>

  <div id="content">
    <table id="tbcontenido" style="width:100%;  font-size: 10pt;">
      <tr>
        <td style="width: 80px; background-color: #D9D9D9; font-weight: bold; text-align: left; text-indent: 0.7rem;">Facultad:</td>
        <td colspan="3" style="width: 305px;">Facultad de Ciencias Económicas, Administrativas y Contables</td>
        <td style="width: 95px; background-color: #D9D9D9; font-weight: bold; text-align: center;">Programa:</td>
        <td>Escriba el Nombre del Programa – Diplomado Cursado</td>
      </tr>
      <tr>
        <td colspan="2" style="width: 80px; background-color: #D9D9D9; font-weight: bold; text-align: left; text-indent: 0.7rem;"> Autores:</td>
        <td colspan="4">
          <ul style="margin-top: : 5px; margin-bottom: 5px;">
            @foreach($usuarios as $usuario)
              <li>{{ $usuario->name }} - {{ $usuario->email }}</li>
            @endforeach
          </ul>
        </td>
      </tr>
      <tr>
        <td colspan="2" style="background-color: #D9D9D9; font-weight: bold; text-align: left; text-indent: 0.7rem;">Línea de Investigación:</td>
        <td colspan="4" style="background-color: #D9D9D9; font-weight: bold; text-align: left; text-indent: 0.7rem;">Nombre del grupo de Investigación que avala el trabajo de grado</td>
      </tr>
      <tr>
        <td colspan="2" style="text-indent: 0.7rem;">{{ $tema_propuesto[0]->campoInvestigacion()->get()[0]->sublineaInvestigacion()->get()[0]->lineaInvestigacion()->get()[0]->nombre}}</td>
        <td colspan="4" style="text-indent: 0.7rem;">{{ $tema_propuesto[0]->campoInvestigacion()->get()[0]->sublineaInvestigacion()->get()[0]->nombre}}</td>
      </tr>
      <tr>
        <td colspan="6" style="background-color: #D9D9D9; font-weight: bold; text-align: left; text-indent: 0.7rem;">Tema:</td>
      </tr>
      <tr>
        <td colspan="6" style="text-indent: 0.7rem;">{{ $tema_propuesto[0]->nombre }}</td>
      </tr>
      <tr>
        <td colspan="6" style="background-color: #D9D9D9; font-weight: bold; text-align: left; text-indent: 0.7rem;">Título Provisional:</td>
      </tr>
      <tr>
        <td colspan="6" style="text-indent: 0.7rem;">{{ $propuesta_investigacion->titulo }}</td>
      </tr>
      @foreach($componentes_investigacion as $componente)
        <tr>
          <td colspan="6" style="background-color: #D9D9D9; font-weight: bold; text-align: left; text-indent: 0.7rem;">{{ $componente->descripcion }}:</td>
        </tr>
        <tr>
          <td colspan="6" height="150px" style="text-indent: 0.7rem;">{!! $componente->texto !!}</td>
        </tr>
      @endforeach
    </table>
    
    <br><br>
    
    <table id="tbconceptocomite" style="width:100%;  font-size: 10pt;">
      <tr>
        <td colspan="6" style="background-color: #D9D9D9; font-weight: bold; text-align: left; text-indent: 0.7rem;">Concepto del Comité de Trabajos de Grado:</td>
      </tr>
      <tr>
        <td colspan="6" height="200px" style="text-indent: 0.7rem;"></td>
      </tr>
    </table>

    <br><br>
    
    <table id="tbvistobueno" style="width:100%;  font-size: 10pt;">
      <tr>
        <td colspan="6" style="text-indent: 0.7rem;"><h4>VISTO BUENO DEL:</h4>
            <br>
            <p>___________________________________________</p>            
            <p>TUTOR METODOLÓGICO</p> 
            <br>
            <p>___________________________________________</p>            
            <p>TUTOR DISCIPLINAR</p> 
        </td>
      </tr>
    </table>

    <br><br>
    
    <table id="tbaprobadopor" style="width:100%;  font-size: 10pt;">
      <tr>
        <td colspan="6" style="text-indent: 0.7rem;"><h4>VISTO BUENO DEL:</h4>
            <br>
            <p>___________________________________________</p>            
            <p>COORDINADOR DE PROYECTOS DE GRADO</p> 
            <br>
            <p>___________________________________________</p>            
            <p>ASISTENTE ACADÉMICO</p> 
        </td>
      </tr>
    </table>
  </div>
</body>
</html>