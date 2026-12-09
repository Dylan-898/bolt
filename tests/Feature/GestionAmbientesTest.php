<?php

namespace Tests\Feature;

use App\Models\Ambiente;
use App\Models\NovedadAmbiente;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GestionAmbientesTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function admin(): Usuario
    {
        return Usuario::where('correo', 'mlopez@sena.edu.co')->firstOrFail();
    }

    private function instructor(): Usuario
    {
        return Usuario::where('correo', 'mvargas@sena.edu.co')->firstOrFail();
    }

    private function datos(array $extra = []): array
    {
        return $extra + ['numero' => '999', 'nombre' => 'Laboratorio', 'ubicacion' => 'Bloque B', 'capacidad' => 25];
    }

    public function test_administrador_crea_y_modifica_ambiente(): void
    {
        $this->actingAs($this->admin())->post('/ambientes', $this->datos())->assertRedirect(route('ambientes.index'));
        $a = Ambiente::where('numero', '999')->firstOrFail();
        $this->assertSame('disponible', $a->estado);

        $this->actingAs($this->admin())->put("/ambientes/{$a->id_ambiente}", $this->datos(['nombre' => 'Lab 2']))->assertRedirect();
        $this->assertSame('Lab 2', $a->fresh()->nombre);
    }

    public function test_numero_duplicado_es_rechazado(): void
    {
        $existente = Ambiente::first();
        $this->actingAs($this->admin())->post('/ambientes', $this->datos(['numero' => $existente->numero]))->assertSessionHasErrors('numero');
    }

    public function test_instructor_consulta_pero_no_modifica(): void
    {
        $this->actingAs($this->instructor())->get('/ambientes')->assertOk();
        $this->actingAs($this->instructor())->post('/ambientes', $this->datos())->assertForbidden();
        $this->actingAs($this->instructor())->get('/ambientes/reporte')->assertForbidden();
    }

    public function test_no_se_activa_con_novedades_abiertas(): void
    {
        $a = Ambiente::first();
        $a->update(['estado' => 'inactivo']);
        NovedadAmbiente::create(['id_ambiente' => $a->id_ambiente, 'id_usuario' => $this->instructor()->id_usuario, 'fecha' => now(), 'descripcion' => 'Fuga', 'estado' => 'pendiente']);

        $this->actingAs($this->admin())->patch("/ambientes/{$a->id_ambiente}/estado")->assertSessionHasErrors();
        $this->assertSame('inactivo', $a->fresh()->estado);
    }

    public function test_reportes(): void
    {
        $a = Ambiente::first();
        NovedadAmbiente::create(['id_ambiente' => $a->id_ambiente, 'id_usuario' => $this->instructor()->id_usuario, 'fecha' => now(), 'descripcion' => 'Fuga', 'estado' => 'pendiente']);

        $this->actingAs($this->admin())->get("/ambientes/{$a->id_ambiente}/reporte")->assertOk()->assertSee('Fuga');
        $this->actingAs($this->admin())->get('/ambientes/reporte')->assertOk();
        $this->actingAs($this->admin())->get("/ambientes/{$a->id_ambiente}/reporte?formato=csv")->assertOk()->assertDownload();
    }

    public function test_panel_carga_para_cada_rol(): void
    {
        foreach (['mlopez', 'mvargas', 'mvalderrama', 'cseguridad'] as $u) {
            $this->actingAs(Usuario::where('correo', $u.'@sena.edu.co')->firstOrFail())->get('/dashboard/'.[
                'mlopez' => 'admin', 'mvargas' => 'instructor', 'mvalderrama' => 'tic', 'cseguridad' => 'seguridad',
            ][$u])->assertOk();
        }
    }

    public function test_flujo_de_novedad_y_activacion(): void
    {
        $a = Ambiente::first();
        $a->update(['estado' => 'inactivo']);

        $this->actingAs($this->instructor())->post('/novedades', ['id_ambiente' => $a->id_ambiente, 'descripcion' => 'Fuga'])->assertRedirect();
        $n = NovedadAmbiente::firstOrFail();
        $this->assertSame('pendiente', $n->estado);

        $this->actingAs($this->admin())->patch("/ambientes/{$a->id_ambiente}/estado")->assertSessionHasErrors();
        $this->actingAs($this->admin())->patch("/novedades/{$n->id_novedad}/cerrar", ['solucion' => ''])->assertSessionHasErrors('solucion');
        $this->actingAs($this->admin())->patch("/novedades/{$n->id_novedad}/cerrar", ['solucion' => 'Reparada'])->assertSessionHasNoErrors();
        $this->actingAs($this->admin())->patch("/ambientes/{$a->id_ambiente}/estado");
        $this->assertSame('disponible', $a->fresh()->estado);
    }

    public function test_reporte_general_por_periodo(): void
    {
        $this->actingAs($this->admin())->get('/reportes/general')->assertOk();
        $this->actingAs($this->instructor())->get('/reportes/general')->assertForbidden();
    }
}
