<?php

namespace Tests\Feature;

use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class AlertTest extends TestCase
{
    /**
     * @dataProvider flashAlertProvider
     */
    public function test_flash_messages_render_with_their_alert_type(
        string $sessionKey,
        string $alertClass,
        string $message
    ): void {
        $response = $this->withSession([$sessionKey => $message])->get('/');

        $response->assertOk()
            ->assertSee('class="alert ' . $alertClass, false)
            ->assertSeeText($message);
    }

    public static function flashAlertProvider(): array
    {
        return [
            'success' => ['success', 'alert-success', 'Berhasil disimpan.'],
            'error' => ['error', 'alert-danger', 'Terjadi kesalahan.'],
            'warning' => ['warning', 'alert-warning', 'Periksa kembali data.'],
            'info' => ['info', 'alert-info', 'Informasi tambahan.'],
        ];
    }

    public function test_empty_session_does_not_render_alerts(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertDontSee('class="alert ', false)
            ->assertDontSeeText('Terjadi kesalahan:');
    }

    public function test_empty_validation_errors_do_not_render_validation_alert(): void
    {
        $response = $this->withSession([
            'errors' => new ViewErrorBag(),
        ])->get('/');

        $response->assertOk()
            ->assertDontSee('class="alert alert-danger', false)
            ->assertDontSeeText('Terjadi kesalahan:');
    }

    public function test_validation_errors_render_as_a_list_in_a_danger_alert(): void
    {
        $errors = new ViewErrorBag();
        $errors->put('default', new MessageBag([
            'name' => ['Nama wajib diisi.'],
            'email' => ['Email tidak valid.'],
        ]));

        $response = $this->withSession(['errors' => $errors])->get('/');

        $response->assertOk()
            ->assertSee('class="alert alert-danger', false)
            ->assertSee('<ul class="mb-0 mt-2">', false)
            ->assertSee('<li>Nama wajib diisi.</li>', false)
            ->assertSee('<li>Email tidak valid.</li>', false);
    }

    public function test_flash_message_containing_html_is_escaped(): void
    {
        $message = '<strong>Pesan aman</strong>';

        $response = $this->withSession(['success' => $message])->get('/');

        $response->assertOk()
            ->assertSee('&lt;strong&gt;Pesan aman&lt;/strong&gt;', false)
            ->assertDontSee($message, false);
    }
}
