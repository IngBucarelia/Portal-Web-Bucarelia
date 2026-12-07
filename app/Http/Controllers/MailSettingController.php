<?php

namespace App\Http\Controllers;

use App\Models\MailSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class MailSettingController extends Controller
{
    public function index(): View
    {
        $this->authorizeView();

        $tableReady = Schema::hasTable('mail_settings');
        $setting = $tableReady ? MailSetting::current() : null;

        $effective = [
            'mailer' => $setting?->mailer ?: config('mail.default', 'smtp'),
            'host' => $setting?->host ?: config('mail.mailers.smtp.host', 'smtp.gmail.com'),
            'port' => $setting?->port ?: config('mail.mailers.smtp.port', 465),
            'encryption' => $this->resolveEffectiveEncryption($setting),
            'username' => $setting?->username ?: config('mail.mailers.smtp.username'),
            'from_address' => $setting?->from_address ?: config('mail.from.address'),
            'from_name' => $setting?->from_name ?: config('mail.from.name', config('app.name')),
        ];

        $hasDbPassword = $setting?->hasStoredPassword() ?? false;
        $hasUndecryptablePassword = $setting?->hasUndecryptablePassword() ?? false;
        $hasEnvPassword = !$hasDbPassword && !$hasUndecryptablePassword && filled(config('mail.mailers.smtp.password'));
        $canManage = auth()->user()?->tienePermiso('mail.manage') ?? false;

        return view('admin.mail_settings.index', compact(
            'setting',
            'effective',
            'tableReady',
            'hasDbPassword',
            'hasUndecryptablePassword',
            'hasEnvPassword',
            'canManage'
        ));
    }

    public function update(Request $request): RedirectResponse
    {
        $this->authorizeManage();

        if (!Schema::hasTable('mail_settings')) {
            return redirect()
                ->route('mail_settings.index')
                ->with('error', 'La tabla mail_settings aún no existe. Ejecuta las migraciones pendientes antes de guardar.');
        }

        $validated = $request->validate([
            'mailer' => ['required', 'in:smtp'],
            'host' => ['required', 'string', 'max:255'],
            'port' => ['required', 'integer', 'between:1,65535'],
            'encryption' => ['required', 'in:tls,ssl,none'],
            'username' => ['required', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'max:255'],
            'from_address' => ['required', 'email', 'max:255'],
            'from_name' => ['required', 'string', 'max:255'],
        ], [
            'mailer.in' => 'El controlador de envío debe ser SMTP.',
            'host.required' => 'Ingresa el servidor SMTP (por ejemplo smtp.gmail.com).',
            'port.between' => 'El puerto SMTP debe estar entre 1 y 65535.',
            'username.required' => 'Ingresa el usuario o correo autenticado en SMTP.',
            'from_address.required' => 'Ingresa el correo remitente.',
            'from_address.email' => 'El correo remitente debe tener un formato válido.',
            'from_name.required' => 'Ingresa el nombre visible del remitente.',
        ]);

        $setting = MailSetting::query()->orderBy('id')->first() ?? new MailSetting();
        $incomingPassword = trim((string) ($validated['password'] ?? ''));

        if ($incomingPassword === '' && !$setting->hasStoredPassword()) {
            return redirect()
                ->route('mail_settings.index')
                ->withInput($request->except('password'))
                ->withErrors([
                    'password' => 'Debes ingresar la contraseña de aplicación la primera vez que configures este módulo.',
                ]);
        }

        $setting->fill([
            'mailer' => $validated['mailer'],
            'host' => trim($validated['host']),
            'port' => (int) $validated['port'],
            'encryption' => $validated['encryption'],
            'username' => trim($validated['username']),
            'from_address' => trim($validated['from_address']),
            'from_name' => trim($validated['from_name']),
            'updated_by' => auth()->id(),
        ]);

        if ($incomingPassword !== '') {
            $setting->setPlainPassword($incomingPassword);
        }

        $setting->save();

        MailSetting::applyConfig($setting);
        Mail::purge('smtp');

        return redirect()
            ->route('mail_settings.index')
            ->with('success', 'Configuración SMTP y contraseña cifrada guardadas correctamente en la base de datos.');
    }

    public function sendTest(Request $request): RedirectResponse
    {
        $this->authorizeManage();

        $validated = $request->validate([
            'test_email' => ['required', 'email', 'max:255'],
        ], [
            'test_email.required' => 'Ingresa un correo de destino para la prueba.',
            'test_email.email' => 'El correo de prueba no tiene un formato válido.',
        ]);

        $setting = Schema::hasTable('mail_settings') ? MailSetting::current() : null;
        MailSetting::applyConfig($setting);
        Mail::purge('smtp');

        if (
            !filled(config('mail.mailers.smtp.host'))
            || !filled(config('mail.mailers.smtp.username'))
            || !filled(config('mail.mailers.smtp.password'))
            || !filled(config('mail.from.address'))
        ) {
            return redirect()
                ->route('mail_settings.index')
                ->withInput()
                ->with('error', 'Completa y guarda primero la configuración SMTP y la contraseña de aplicación antes de enviar un correo de prueba.');
        }

        $recipient = trim($validated['test_email']);
        $senderName = (string) (config('mail.from.name') ?: 'Palmas Bucarelia');
        $userName = (string) (auth()->user()?->name ?? 'Administrador');
        $host = (string) config('mail.mailers.smtp.host');
        $port = (string) config('mail.mailers.smtp.port');
        $encryption = (string) (config('mail.mailers.smtp.encryption') ?: 'Sin cifrado');
        $username = (string) config('mail.mailers.smtp.username');

        try {
            Mail::raw(
                "Correo de prueba enviado desde el módulo Correo y SMTP de {$senderName}.\n\n"
                . "Servidor: {$host}:{$port}\n"
                . "Cifrado: {$encryption}\n"
                . "Usuario SMTP: {$username}\n"
                . "Solicitado por: {$userName}\n"
                . 'Fecha: ' . now()->format('d/m/Y H:i:s'),
                function ($message) use ($recipient, $senderName) {
                    $message->to($recipient)
                        ->subject("Prueba SMTP — {$senderName}");
                }
            );

            return redirect()
                ->route('mail_settings.index')
                ->with('success', "Correo de prueba enviado correctamente a {$recipient}. Revisa tu bandeja de entrada o carpeta de correo no deseado.");
        } catch (\Throwable $e) {
            return redirect()
                ->route('mail_settings.index')
                ->withInput()
                ->with('error', 'No se pudo enviar el correo de prueba: ' . $e->getMessage());
        }
    }

    private function resolveEffectiveEncryption(?MailSetting $setting): string
    {
        if ($setting?->encryption === 'none') {
            return 'none';
        }

        if (filled($setting?->encryption)) {
            return strtolower((string) $setting->encryption);
        }

        $envEncryption = config('mail.mailers.smtp.encryption');

        return $envEncryption === null || $envEncryption === ''
            ? 'none'
            : strtolower((string) $envEncryption);
    }

    private function authorizeView(): void
    {
        if (!auth()->user()?->tieneAlgunPermiso(['mail.view', 'mail.manage'])) {
            abort(403, 'No tienes permiso para acceder a la configuración de correo SMTP.');
        }
    }

    private function authorizeManage(): void
    {
        if (!auth()->user()?->tienePermiso('mail.manage')) {
            abort(403, 'No tienes permiso para modificar la configuración de correo SMTP.');
        }
    }
}
