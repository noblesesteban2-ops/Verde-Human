<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Tests\TestCase;

class VerdeHumanIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('usuario', function (Blueprint $table): void {
            $table->unsignedInteger('id_documento')->primary();
            $table->string('nombre');
            $table->string('apellido')->nullable();
            $table->string('correo')->unique();
            $table->string('contrasena');
            $table->string('rol')->default('cliente');
            $table->date('fecha_registro')->nullable();
        });

        Schema::create('tipo_plan', function (Blueprint $table): void {
            $table->unsignedSmallInteger('id_tipo_plan')->primary();
            $table->string('nombre');
        });

        Schema::create('plan', function (Blueprint $table): void {
            $table->smallIncrements('codigo_plan');
            $table->text('descripcion');
            $table->decimal('precio', 12, 2);
            $table->unsignedInteger('cupos');
            $table->string('estado')->nullable();
            $table->boolean('disponibilidad')->default(true);
            $table->string('observacion')->nullable();
            $table->unsignedSmallInteger('id_tipo_plan')->nullable();
        });
    }

    public function test_homepage_loads_with_the_csrf_token_and_mvc_link(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Verde Human | Turismo Rural')
            ->assertSee('name="csrf-token"', false)
            ->assertSee('/planes', false);
    }

    public function test_legacy_password_login_hashes_the_password_and_creates_a_session(): void
    {
        DB::table('usuario')->insert([
            'id_documento' => 100000001,
            'nombre' => 'Carlos',
            'apellido' => 'Gomez',
            'correo' => 'carlos@example.com',
            'contrasena' => 'Clave123',
            'rol' => 'administrador',
        ]);

        $this->postJson('/include/login.php', [
            'correo' => 'carlos@example.com',
            'contrasena' => 'Clave123',
        ])
            ->assertOk()
            ->assertJsonPath('usuario.name', 'Carlos Gomez')
            ->assertJsonPath('usuario.role', 'administrador');

        $this->assertTrue(Hash::check('Clave123', DB::table('usuario')->value('contrasena')));
        $this->getJson('/include/sesion.php')
            ->assertOk()
            ->assertJsonPath('usuario.email', 'carlos@example.com');
    }

    public function test_registration_saves_a_hashed_password(): void
    {
        $this->postJson('/include/registrar.php', [
            'id_documento' => 123456789,
            'nombre' => 'Ana Maria',
            'apellido' => 'Perez Lopez',
            'correo' => 'ana@example.com',
            'contrasena' => 'secreto123',
            'confirmacion' => 'secreto123',
            'aceptaTerminos' => true,
        ])
            ->assertCreated()
            ->assertJsonPath('ok', true);

        $usuario = DB::table('usuario')->where('correo', 'ana@example.com')->first();
        $this->assertNotNull($usuario);
        $this->assertSame('cliente', $usuario->rol);
        $this->assertTrue(Hash::check('secreto123', $usuario->contrasena));
    }

    public function test_plans_page_reads_the_existing_plan_tables(): void
    {
        DB::table('tipo_plan')->insert([
            'id_tipo_plan' => 1,
            'nombre' => 'Caminata Natural',
        ]);
        DB::table('plan')->insert([
            'codigo_plan' => 1,
            'descripcion' => 'Recorrido por senderos.',
            'precio' => 90000,
            'cupos' => 10,
            'estado' => 'disponible',
            'disponibilidad' => true,
            'id_tipo_plan' => 1,
        ]);

        $this->get('/planes')
            ->assertOk()
            ->assertSee('Caminata Natural')
            ->assertSee('Recorrido por senderos.');
    }
}
