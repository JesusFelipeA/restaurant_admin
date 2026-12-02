<?php

namespace Tests\Feature;

use App\Models\CorteCaja;
use App\Models\Mesa;
use App\Models\Orden;
use App\Models\Pago;
use App\Models\Sucursal;
use App\Models\Usuario;
use App\Services\SucursalActiva;
use Database\Factories\UsuarioFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SucursalesTest extends TestCase
{
    use RefreshDatabase;

    protected Sucursal $centro;

    protected Sucursal $norte;

    protected function setUp(): void
    {
        parent::setUp();

        $this->centro = Sucursal::factory()->create(['nombre' => 'Centro']);
        $this->norte = Sucursal::factory()->create(['nombre' => 'Norte']);
    }

    #[Test]
    public function el_administrador_general_ve_todas_las_mesas_y_puede_filtrar_por_sucursal(): void
    {
        $admin = Usuario::factory()->administradorGeneral()->create();
        $mesaCentro = Mesa::factory()->for($this->centro)->create(['numero' => 1]);
        $mesaNorte = Mesa::factory()->for($this->norte)->create(['numero' => 1]);

        $this->actingAs($admin)
            ->get(route('mesas.index'))
            ->assertOk()
            ->assertViewHas('mesas', fn (Collection $mesas) => $mesas->pluck('id')->sort()->values()->all() === [$mesaCentro->id, $mesaNorte->id]);

        $this->post(route('sucursal-activa.update'), ['sucursal_id' => $this->norte->id])->assertRedirect();

        $this->get(route('mesas.index'))
            ->assertOk()
            ->assertViewHas('mesas', fn (Collection $mesas) => $mesas->pluck('id')->all() === [$mesaNorte->id]);
    }

    #[Test]
    public function el_administrador_de_sucursal_solo_ve_y_edita_su_sucursal(): void
    {
        $admin = Usuario::factory()->administradorDe($this->centro)->create();
        $mesaCentro = Mesa::factory()->for($this->centro)->create();
        $mesaNorte = Mesa::factory()->for($this->norte)->create();

        $this->actingAs($admin)
            ->get(route('mesas.index'))
            ->assertViewHas('mesas', fn (Collection $mesas) => $mesas->pluck('id')->all() === [$mesaCentro->id]);

        $this->get(route('mesas.edit', $mesaNorte))->assertNotFound();
        $this->put(route('mesas.update', $mesaNorte), ['numero' => 99, 'capacidad' => 2])->assertNotFound();
    }

    #[Test]
    public function el_administrador_de_sucursal_no_puede_cambiar_de_sucursal_ni_administrar_sucursales(): void
    {
        $admin = Usuario::factory()->administradorDe($this->centro)->create();

        $this->actingAs($admin)
            ->post(route('sucursal-activa.update'), ['sucursal_id' => $this->norte->id])
            ->assertForbidden();

        $this->get(route('sucursales.index'))->assertForbidden();
        $this->assertSame($this->centro->id, app(SucursalActiva::class)->id());
    }

    #[Test]
    public function el_numero_de_mesa_se_puede_repetir_entre_sucursales_pero_no_dentro_de_una(): void
    {
        $admin = Usuario::factory()->administradorGeneral()->create();
        Mesa::factory()->for($this->centro)->create(['numero' => 5]);

        $this->actingAs($admin)
            ->post(route('mesas.store'), ['sucursal_id' => $this->norte->id, 'numero' => 5, 'capacidad' => 4])
            ->assertSessionHasNoErrors();

        $this->post(route('mesas.store'), ['sucursal_id' => $this->centro->id, 'numero' => 5, 'capacidad' => 4])
            ->assertSessionHasErrors('numero');

        $this->assertSame(1, Mesa::where('sucursal_id', $this->norte->id)->where('numero', 5)->count());
    }

    #[Test]
    public function el_administrador_de_sucursal_siempre_crea_mesas_en_la_suya(): void
    {
        $admin = Usuario::factory()->administradorDe($this->centro)->create();

        $this->actingAs($admin)
            ->post(route('mesas.store'), ['sucursal_id' => $this->norte->id, 'numero' => 8, 'capacidad' => 4])
            ->assertSessionHasNoErrors();

        $this->assertSame($this->centro->id, Mesa::where('numero', 8)->value('sucursal_id'));
    }

    #[Test]
    public function el_mesero_solo_ve_y_abre_mesas_de_su_sucursal(): void
    {
        $mesero = Usuario::factory()->meseroDe($this->centro)->create();
        $mesaCentro = Mesa::factory()->for($this->centro)->create();
        $mesaNorte = Mesa::factory()->for($this->norte)->create();

        $this->actingAs($mesero)
            ->get(route('meseros.mesas'))
            ->assertOk()
            ->assertViewHas('mesas', fn (Collection $mesas) => $mesas->pluck('id')->all() === [$mesaCentro->id]);

        $this->post(route('meseros.mesas.abrir', $mesaNorte))->assertNotFound();
        $this->assertSame(0, Orden::where('mesa_id', $mesaNorte->id)->count());

        $this->post(route('meseros.mesas.abrir', $mesaCentro))->assertRedirect();
        $this->assertSame(1, Orden::where('mesa_id', $mesaCentro->id)->count());
    }

    #[Test]
    public function el_mesero_no_puede_ver_ordenes_de_otra_sucursal(): void
    {
        $mesero = Usuario::factory()->meseroDe($this->centro)->create();
        $ordenNorte = Orden::factory()->for(Mesa::factory()->for($this->norte))->create();

        $this->actingAs($mesero)
            ->get(route('meseros.ordenes.show', $ordenNorte))
            ->assertNotFound();
    }

    #[Test]
    public function no_se_puede_cobrar_una_cuenta_de_otra_sucursal(): void
    {
        $admin = Usuario::factory()->administradorDe($this->centro)->create();
        $ordenNorte = Orden::factory()->cuentaSolicitada()->for(Mesa::factory()->for($this->norte))->create();

        $this->actingAs($admin)
            ->post(route('cobros.store', $ordenNorte), ['metodo_pago' => 'TARJETA', 'total_visto' => 0])
            ->assertNotFound();

        $this->get(route('cobros.index'))
            ->assertOk()
            ->assertViewHas('porCobrar', fn (Collection $ordenes) => $ordenes->isEmpty());
    }

    #[Test]
    public function el_corte_de_caja_solo_suma_los_pagos_de_la_sucursal_elegida(): void
    {
        $admin = Usuario::factory()->administradorGeneral()->create();
        Pago::factory()->for(Orden::factory()->pagada()->for(Mesa::factory()->for($this->centro)))->create(['total' => 300]);
        Pago::factory()->tarjeta()->for(Orden::factory()->pagada()->for(Mesa::factory()->for($this->centro)))->create(['total' => 50]);
        Pago::factory()->for(Orden::factory()->pagada()->for(Mesa::factory()->for($this->norte)))->create(['total' => 1000]);

        // Con "todas las sucursales" no se permite el corte.
        $this->actingAs($admin)
            ->post(route('ventas.corte'))
            ->assertSessionHasErrors('corte');
        $this->assertSame(0, CorteCaja::count());

        $this->post(route('sucursal-activa.update'), ['sucursal_id' => $this->centro->id]);
        $this->post(route('ventas.corte'))->assertSessionHasNoErrors();

        $corte = CorteCaja::sole();
        $this->assertSame($this->centro->id, $corte->sucursal_id);
        $this->assertEquals(350, $corte->total_general);
        $this->assertEquals(300, $corte->total_efectivo);
        $this->assertEquals(50, $corte->total_tarjeta);
        $this->assertSame(2, (int) $corte->numero_ventas);
    }

    #[Test]
    public function el_dashboard_compara_las_ventas_de_cada_sucursal(): void
    {
        $admin = Usuario::factory()->administradorGeneral()->create();
        Pago::factory()->for(Orden::factory()->pagada()->for(Mesa::factory()->for($this->centro)))->create(['total' => 200]);
        Pago::factory()->for(Orden::factory()->pagada()->for(Mesa::factory()->for($this->norte)))->create(['total' => 75]);
        Orden::factory()->cuentaSolicitada()->for(Mesa::factory()->for($this->norte))->create();

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Ventas por sucursal')
            ->assertViewHas('cuentasPorCobrar', 1)
            ->assertViewHas('totalGeneral', fn ($total) => (float) $total === 275.0)
            ->assertViewHas('ventasPorSucursal', fn (Collection $filas) => $filas->pluck('total', 'nombre')
                ->only(['Centro', 'Norte'])
                ->map(fn ($total) => (float) $total)
                ->all() === ['Centro' => 200.0, 'Norte' => 75.0]);

        // Al elegir una sucursal, todo el dashboard (incluido el aviso de cuentas) se limita a ella.
        $this->post(route('sucursal-activa.update'), ['sucursal_id' => $this->centro->id]);

        $this->get(route('dashboard'))
            ->assertViewHas('totalGeneral', fn ($total) => (float) $total === 200.0)
            ->assertViewHas('cuentasPorCobrar', 0)
            ->assertViewHas('ventasPorSucursal', fn (Collection $filas) => $filas->isEmpty());
    }

    #[Test]
    public function un_mesero_debe_tener_sucursal_y_solo_un_administrador_puede_quedar_sin_ella(): void
    {
        $admin = Usuario::factory()->administradorGeneral()->create();
        $rolMesero = Usuario::factory()->meseroDe($this->centro)->create()->rol_id;

        $this->actingAs($admin)
            ->post(route('usuarios.store'), [
                'nombre' => 'Sin sucursal',
                'usuario' => 'sinsucursal',
                'password' => 'ClaveSegura123',
                'rol_id' => $rolMesero,
                'sucursal_id' => '',
            ])
            ->assertSessionHasErrors('sucursal_id');

        $this->post(route('usuarios.store'), [
            'nombre' => 'Mesero Norte',
            'usuario' => 'meseronorte',
            'password' => 'ClaveSegura123',
            'rol_id' => $rolMesero,
            'sucursal_id' => $this->norte->id,
        ])->assertSessionHasNoErrors();

        $this->assertSame($this->norte->id, Usuario::where('usuario', 'meseronorte')->value('sucursal_id'));
    }

    #[Test]
    public function el_personal_de_una_sucursal_desactivada_no_puede_iniciar_sesion(): void
    {
        $mesero = Usuario::factory()->meseroDe($this->norte)->create();
        $this->norte->update(['activa' => false]);

        $this->post('/login', ['usuario' => $mesero->usuario, 'password' => UsuarioFactory::PASSWORD])
            ->assertSessionHasErrors('usuario');

        $this->assertGuest();
    }

    #[Test]
    public function el_administrador_general_da_de_alta_sucursales(): void
    {
        $admin = Usuario::factory()->administradorGeneral()->create();

        $this->actingAs($admin)
            ->post(route('sucursales.store'), ['nombre' => 'Sur', 'direccion' => 'Av. Sur 10', 'telefono' => '55 1111 2222'])
            ->assertRedirect(route('sucursales.index'));

        $this->assertDatabaseHas('sucursales', ['nombre' => 'Sur', 'direccion' => 'Av. Sur 10', 'activa' => true]);

        $this->post(route('sucursales.store'), ['nombre' => 'Sur'])->assertSessionHasErrors('nombre');
    }

    #[Test]
    public function todas_las_pantallas_del_panel_cargan_para_cada_tipo_de_administrador(): void
    {
        $mesa = Mesa::factory()->for($this->centro)->create();
        $orden = Orden::factory()->cuentaSolicitada()->for($mesa)->create();
        Pago::factory()->for(Orden::factory()->pagada()->for(Mesa::factory()->for($this->centro)))->create();
        $corte = CorteCaja::create([
            'usuario_id' => Usuario::factory()->administradorDe($this->centro)->create()->id,
            'sucursal_id' => $this->centro->id,
            'fecha' => today(),
        ]);

        $administradores = [
            'general' => Usuario::factory()->administradorGeneral()->create(),
            'de sucursal' => Usuario::factory()->administradorDe($this->centro)->create(),
        ];

        foreach ($administradores as $tipo => $admin) {
            $this->actingAs($admin);

            $urls = [
                route('dashboard'), route('mesas.index'), route('mesas.create'), route('mesas.edit', $mesa),
                route('usuarios.index'), route('usuarios.create'), route('usuarios.edit', $admin),
                route('ventas.index'), route('cortes.index'), route('cortes.show', $corte),
                route('cobros.index'), route('cobros.show', $orden), route('tickets.orden', $orden),
                route('meseros.mesas'),
            ];

            if ($tipo === 'general') {
                $urls = [...$urls, route('sucursales.index'), route('sucursales.create'), route('sucursales.edit', $this->centro)];
            }

            foreach ($urls as $url) {
                $this->get($url)->assertOk();
            }
        }
    }

    #[Test]
    public function el_ticket_muestra_los_datos_de_la_sucursal_de_la_mesa(): void
    {
        $admin = Usuario::factory()->administradorGeneral()->create();
        $this->norte->update(['direccion' => 'Calle Norte 123', 'telefono' => '81 0000 1111']);
        $orden = Orden::factory()->for(Mesa::factory()->for($this->norte))->create();

        $this->actingAs($admin)
            ->get(route('tickets.orden', $orden))
            ->assertOk()
            ->assertSee('Norte')
            ->assertSee('Calle Norte 123')
            ->assertSee('81 0000 1111');
    }
}
