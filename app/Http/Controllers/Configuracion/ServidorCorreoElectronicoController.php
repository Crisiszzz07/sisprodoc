<?php

namespace App\Http\Controllers\Configuracion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Mail;

class ServidorCorreoElectronicoController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','responsabilidad:ServidorCorreoElectronico']);
    }
    
    public function edit()
    {            
        $datos = [
            'driver' => env('MAIL_DRIVER'),
            'host' => env('MAIL_HOST'),
            'puerto' => env('MAIL_PORT'),
            'email' => env('MAIL_USERNAME'),
        ];

        return view('Configuracion.ServidorCorreoElectronico.edit',  compact('datos'));        
    }

    public function update()
    {
        $data = request()->validate([
            'driver' => ['required', 'string', 'max:255'],
            'host' => ['required', 'string', 'max:255'],
            'puerto' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'driver.required' => 'El campo Driver es obligatorio',
            'host.required' => 'El campo Host es obligatorio',
            'puerto.required' => 'El campo Puerto es obligatorio',
            'email.required' => 'El campo Email es obligatorio',
            'password.required' => 'El campo Contraseña es obligatorio',
        ]);

        $path = base_path('.env');

        if (file_exists($path)) {
            file_put_contents($path, str_replace(
                'MAIL_DRIVER='.env('MAIL_DRIVER'), 'MAIL_DRIVER='.$data['driver'], file_get_contents($path)
            ));
            file_put_contents($path, str_replace(
                'MAIL_HOST='.env('MAIL_HOST'), 'MAIL_HOST='.$data['host'], file_get_contents($path)
            ));
            file_put_contents($path, str_replace(
                'MAIL_PORT='.env('MAIL_PORT'), 'MAIL_PORT='.$data['puerto'], file_get_contents($path)
            ));
            file_put_contents($path, str_replace(
                'MAIL_USERNAME='.env('MAIL_USERNAME'), 'MAIL_USERNAME='.$data['email'], file_get_contents($path)
            ));
            file_put_contents($path, str_replace(
                'MAIL_FROM_ADDRESS='.env('MAIL_FROM_ADDRESS'), 'MAIL_USERNAME='.$data['email'], file_get_contents($path)
            ));
            file_put_contents($path, str_replace(
                'MAIL_PASSWORD='.env('MAIL_PASSWORD'), 'MAIL_PASSWORD='.$data['password'], file_get_contents($path)
            ));
            file_put_contents($path, str_replace(
                'MAIL_ACTIVE='.env('MAIL_ACTIVE'), 'MAIL_ACTIVE=0', file_get_contents($path)
            ));
        }

        return redirect()->route('limpiarcache');        
    }

    public function test()
    {     
        try{
        $subject = "Prueba configuración correo";
        $for = auth()->user()->email;
        Mail::send('email',request()->all(), function($msj) use($subject,$for){
            $msj->from(env('MAIL_USERNAME'),"SisProDoc");
            $msj->subject($subject);
            $msj->to($for);
        });

        $path = base_path('.env');

        if (file_exists($path)) {
            file_put_contents($path, str_replace(
                'MAIL_ACTIVE='.env('MAIL_ACTIVE'), 'MAIL_ACTIVE=1', file_get_contents($path)
            ));
        }

        }catch (\Exception $e) {
            return back()->with('InfoMessage', 'No se pudo enviar el correo electrónico de prueba. Verifique la configuración del servidor de correo electrónico y creadenciales.');
        }

        return redirect()->route('limpiarcache');     
        //return redirect()->route('ServidorCorreoElectronico.edit')->with('InfoMessage','Proceso realizado.');       
    }
}
