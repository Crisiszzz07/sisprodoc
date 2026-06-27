<?php

namespace Tests\Feature;

use App\LineaInvestigacion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Contracts\Auth\Authenticatable;

class LineaInvestigacionTest extends TestCase
{
    use RefreshDatabase;


    /**
     * Iniciar sesión para pruebas con autenticación.
     *
     */
    protected function IniciarSesionPruebas(){

        $user = User::create([
                'codigo' => '0001000001',
                'name' => 'Administrador inicial',
                'email' => 'JCY2000@HOTMAIL.COM',
                'password' => bcrypt('Cl4Ve@dm1n*2$0$2$0$'),
                'activo' => true
            ]); 

        Permission::create(['name' => 'LineaInvestigacion.index','descripcion' => 'Listar Lineas de Investigación']);
        Permission::create(['name' => 'LineaInvestigacion.edit','descripcion' => 'Editar Lineas de Investigación']);
        Permission::create(['name' => 'LineaInvestigacion.show','descripcion' => 'Mostrar Lineas de Investigación']);
        Permission::create(['name' => 'LineaInvestigacion.create','descripcion' => 'Crear Lineas de Investigación']);
        Permission::create(['name' => 'LineaInvestigacion.destroy','descripcion' => 'Eliminar Lineas de Investigación']);
    

        $admin = Role::create(['name' => 'Administrador','descripcion' => 'Administrador']);

        $admin->givePermissionTo([
            'LineaInvestigacion.index',
            'LineaInvestigacion.edit',
            'LineaInvestigacion.show',
            'LineaInvestigacion.create',
            'LineaInvestigacion.destroy',
            
        ]);

        $user->assignRole('Administrador');

        $this->actingAs($user);
    }

    /**
     * Probar visualización de listado.
     *
     * @test
     */
    public function MuestraListadoLineaInvestigacion()
    {
        $this->IniciarSesionPruebas();

        LineaInvestigacion::create([
            'nombre' => 'Linea investigación 1',
            'descripcion' => 'Descripción linea de investigación 1'
        ]);

        LineaInvestigacion::create([
            'nombre' => 'Linea investigación 2',
            'descripcion' => 'Descripción linea de investigación 2'
        ]);

        $this->get('/lineasinvestigacion')
            ->assertStatus(200)
            ->assertSee('lineas de investigación')
            ->assertSee('Linea investigación 1')
            ->assertSee('Descripción linea de investigación 2');
    }

    /**
     * Probar visualización de listado vacío.
     *
     * @test
     */
    public function MuestraListadoLineaInvestigacionVacio()
    {
        $this->IniciarSesionPruebas();

        $this->get('/lineasinvestigacion')
            ->assertStatus(200)
            ->assertSee('No hay linea de investigación creada.');

    }

    /**
     * Probar carga de ventana de creación.
     *
     * @test
     */
    public function MuestraVentanaCrearLineaInvestigacion()
    {
        $this->IniciarSesionPruebas();

        $this->get('/lineasinvestigacion/nuevo')
            ->assertStatus(200)
            ->assertSee('Crear linea de investigación');

    }

    /**
     * Probar creación.
     *
     * @test
     */
    public function CrearLineaInvestigacion()
    {
        $this->IniciarSesionPruebas();

        $this->post('/lineasinvestigacion/', [
            'nombre' => 'Linea investigación 1',
            'descripcion' => 'Descripción linea de investigación 1'
        ])->assertRedirect('lineasinvestigacion');

        $this->get('/lineasinvestigacion')
            ->assertStatus(200)
            ->assertSee('lineas de investigación')
            ->assertSee('Linea investigación 1')
            ->assertSee('Descripción linea de investigación 1');
    }

    /**
     * Validar nombre creación.
     *
     * @test
     */
    public function ValidarNombreCrearLineaInvestigacion()
    {
        $this->IniciarSesionPruebas();

        $this->from('lineasinvestigacion/nuevo')
            ->post('/lineasinvestigacion/', [
                'nombre' => '',
                'descripcion' => 'Descripción linea de investigación 1'
            ])
            ->assertRedirect('lineasinvestigacion/nuevo')
            ->assertSessionHasErrors(['nombre' => 'El campo nombre es obligatorio']);

        $this->assertEquals(0, LineaInvestigacion::count());
    }

    /**
     * Validar descripción creación.
     *
     * @test
     */
    public function ValidarDescripcionCrearLineaInvestigacion()
    {
        $this->IniciarSesionPruebas();

        $this->from('lineasinvestigacion/nuevo')
            ->post('/lineasinvestigacion/', [
                'nombre' => 'Linea investigación 1',
                'descripcion' => ''
            ])
            ->assertRedirect('lineasinvestigacion/nuevo')
            ->assertSessionHasErrors(['descripcion' => 'El campo descripción es obligatorio']);

        $this->assertEquals(0, LineaInvestigacion::count());
    }

    /**
     * Probar carga de ventana de edición.
     *
     * @test
     */
    public function MuestraVentanaEditarLineaInvestigacion()
    {
        $this->IniciarSesionPruebas();
        //$this->withoutExceptionHandling(); ////Para mostrar mas detalles de una falla 

        $linea_investigacion = LineaInvestigacion::create([
            'nombre' => 'Linea investigación 1',
            'descripcion' => 'Descripción linea de investigación 1'
        ]);

        $this->get("/lineasinvestigacion/{$linea_investigacion->id}/editar") // usuarios/5/editar
            ->assertStatus(200)
            ->assertViewIs('LineaInvestigacion.edit')
            ->assertSee('Modificar linea de investigación')
            ->assertViewHas('linea_investigacion', function ($viewLinea_investigacion) use ($linea_investigacion) {
                return $viewLinea_investigacion->id === $linea_investigacion->id;
            });
    }

    /**
     * Probar edición.
     *
     * @test
     */
    public function EditarLineaInvestigacion()
    {
        $this->IniciarSesionPruebas();

        $linea_investigacion = LineaInvestigacion::create([
            'nombre' => 'Linea investigación 1',
            'descripcion' => 'Descripción linea de investigación 1'
        ]);

        $this->put("/lineasinvestigacion/{$linea_investigacion->id}", [
            'nombre' => 'Linea investigación 1',
            'descripcion' => 'Descripción linea de investigación'
        ])->assertRedirect('lineasinvestigacion');


        $this->get('/lineasinvestigacion')
            ->assertStatus(200)
            ->assertSee('lineas de investigación')
            ->assertSee('Linea investigación 1')
            ->assertSee('Descripción linea de investigación');
    }

    /**
     * Validar nombre edición.
     *
     * @test
     */
    public function ValidarNombreEditarLineaInvestigacion()
    {        
        $this->IniciarSesionPruebas();

        $linea_investigacion = LineaInvestigacion::create([
            'nombre' => 'Linea investigación 1',
            'descripcion' => 'Descripción linea de investigación 1'
        ]);

        $this->from('lineasinvestigacion/{$linea_investigacion->id}/editar')
            ->put("/lineasinvestigacion/{$linea_investigacion->id}", [
                'nombre' => '',
                'descripcion' => 'Descripción linea de investigación 1',
                'activo' => ''
            ])
            ->assertRedirect('lineasinvestigacion/{$linea_investigacion->id}/editar')
            ->assertSessionHasErrors(['nombre' => 'El campo nombre es obligatorio']);
    }

    /**
     * Validar descripción edición.
     *
     * @test
     */
    public function ValidarDescripcionEditarLineaInvestigacion()
    {
        $this->IniciarSesionPruebas();
        
        $linea_investigacion = LineaInvestigacion::create([
            'nombre' => 'Linea investigación 1',
            'descripcion' => 'Descripción linea de investigación 1'
        ]);

        $this->from('lineasinvestigacion/{$linea_investigacion->id}/editar')
            ->put("/lineasinvestigacion/{$linea_investigacion->id}", [
                'nombre' => 'Linea investigación 1',
                'descripcion' => '',
                'activo' => ''
            ])
            ->assertRedirect('lineasinvestigacion/{$linea_investigacion->id}/editar')
            ->assertSessionHasErrors(['descripcion' => 'El campo descripción es obligatorio']);            
    }
}
