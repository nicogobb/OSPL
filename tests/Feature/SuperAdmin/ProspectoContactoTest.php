<?php

namespace Tests\Feature\SuperAdmin;

use App\Mail\ProspectoContacto;
use App\Models\Prospecto;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ProspectoContactoTest extends TestCase
{
    // La conexión `landlord` no queda envuelta en transacción de test (ver TenantModuleToggleTest),
    // así que el prospecto de prueba se crea y se borra a mano para no ensuciar la BD compartida.
    private function prospectoDePrueba(array $overrides = []): Prospecto
    {
        return Prospecto::on('landlord')->create(array_merge([
            'fuente_id' => 'TEST-' . uniqid(),
            'fuente'    => 'RNAS-SSSalud',
            'nombre'    => 'Obra Social de Prueba',
            'email'     => 'prueba@example.com',
            'prioridad' => 'A',
            'estado'    => 'sin_contactar',
        ], $overrides));
    }

    private function auth(): static
    {
        return $this->withSession(['superadmin_authenticated' => true]);
    }

    public function test_enviar_mail_marca_contactado_y_deja_rastro_en_notas(): void
    {
        Mail::fake();
        $prospecto = $this->prospectoDePrueba();

        try {
            $this->auth()->post("/superadmin/prospectos/{$prospecto->id}/contactar", [
                'asunto'  => 'Asunto de prueba',
                'mensaje' => 'Mensaje de prueba',
            ])->assertRedirect();

            Mail::assertSent(ProspectoContacto::class, function ($mail) use ($prospecto) {
                return $mail->hasTo($prospecto->email) && $mail->asuntoMail === 'Asunto de prueba';
            });

            $prospecto->refresh();
            $this->assertSame('contactado', $prospecto->estado);
            $this->assertNotNull($prospecto->contactado_at);
            $this->assertStringContainsString('Asunto de prueba', $prospecto->notas);
        } finally {
            $prospecto->delete();
        }
    }

    public function test_no_retrocede_un_estado_mas_avanzado(): void
    {
        Mail::fake();
        $prospecto = $this->prospectoDePrueba(['estado' => 'en_conversacion']);

        try {
            $this->auth()->post("/superadmin/prospectos/{$prospecto->id}/contactar", [
                'asunto'  => 'Seguimiento',
                'mensaje' => 'Mensaje de seguimiento',
            ])->assertRedirect();

            $this->assertSame('en_conversacion', $prospecto->fresh()->estado);
        } finally {
            $prospecto->delete();
        }
    }

    public function test_sin_email_no_permite_enviar(): void
    {
        Mail::fake();
        $prospecto = $this->prospectoDePrueba(['email' => null]);

        try {
            $this->auth()->post("/superadmin/prospectos/{$prospecto->id}/contactar", [
                'asunto'  => 'Asunto',
                'mensaje' => 'Mensaje',
            ])->assertRedirect();

            Mail::assertNothingSent();
            $this->assertSame('sin_contactar', $prospecto->fresh()->estado);
        } finally {
            $prospecto->delete();
        }
    }

    public function test_sin_autenticacion_de_superadmin_no_accede(): void
    {
        $prospecto = $this->prospectoDePrueba();

        try {
            $this->post("/superadmin/prospectos/{$prospecto->id}/contactar", [
                'asunto' => 'x', 'mensaje' => 'x',
            ])->assertRedirect(route('superadmin.login'));
        } finally {
            $prospecto->delete();
        }
    }
}
