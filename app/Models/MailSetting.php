<?php

namespace App\Models;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Crypt;

class MailSetting extends Model
{
    protected $table = 'mail_settings';

    protected $fillable = [
        'mailer',
        'host',
        'port',
        'encryption',
        'username',
        'password_encrypted',
        'from_address',
        'from_name',
        'updated_by',
    ];

    protected $hidden = [
        'password_encrypted',
    ];

    public function updatedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function current(): ?self
    {
        try {
            return static::query()->orderBy('id')->first();
        } catch (\Throwable) {
            return null;
        }
    }

    public static function normalizePassword(string $password): string
    {
        $trimmed = trim($password);

        // Google muestra las contraseñas de aplicación en 4 bloques separados por espacios.
        if (preg_match('/^[a-z0-9]{4}(\s+[a-z0-9]{4}){3}$/i', $trimmed)) {
            return preg_replace('/\s+/', '', $trimmed) ?? $trimmed;
        }

        return $trimmed;
    }

    public function setPlainPassword(string $plainPassword): void
    {
        $normalized = static::normalizePassword($plainPassword);
        $this->password_encrypted = Crypt::encryptString($normalized);
    }

    public function getDecryptedPassword(): ?string
    {
        if (!is_string($this->password_encrypted) || $this->password_encrypted === '') {
            return null;
        }

        try {
            return Crypt::decryptString($this->password_encrypted);
        } catch (DecryptException) {
            return null;
        }
    }

    public function hasStoredPassword(): bool
    {
        $decrypted = $this->getDecryptedPassword();

        return is_string($decrypted) && $decrypted !== '';
    }

    public function hasUndecryptablePassword(): bool
    {
        return is_string($this->password_encrypted)
            && $this->password_encrypted !== ''
            && $this->getDecryptedPassword() === null;
    }

    public static function applyConfig(?self $setting = null): void
    {
        $setting ??= static::current();

        if (!$setting) {
            return;
        }

        $overrides = [];

        if (filled($setting->mailer)) {
            $overrides['mail.default'] = $setting->mailer;
        }

        if (filled($setting->host)) {
            $overrides['mail.mailers.smtp.host'] = $setting->host;
        }

        if (filled($setting->port)) {
            $overrides['mail.mailers.smtp.port'] = (int) $setting->port;
        }

        if ($setting->encryption === 'none') {
            $overrides['mail.mailers.smtp.encryption'] = null;
            $overrides['mail.mailers.smtp.scheme'] = null;
        } elseif ($setting->encryption === 'ssl') {
            $overrides['mail.mailers.smtp.encryption'] = 'tls';
            $overrides['mail.mailers.smtp.scheme'] = 'smtps';
        } elseif (filled($setting->encryption)) {
            $overrides['mail.mailers.smtp.encryption'] = strtolower((string) $setting->encryption);
            $overrides['mail.mailers.smtp.scheme'] = null;
        }

        if (filled($setting->username)) {
            $overrides['mail.mailers.smtp.username'] = $setting->username;
        }

        $password = $setting->getDecryptedPassword();
        if (is_string($password) && $password !== '') {
            $overrides['mail.mailers.smtp.password'] = $password;
        }

        if (filled($setting->from_address)) {
            $overrides['mail.from.address'] = $setting->from_address;
        }

        if (filled($setting->from_name)) {
            $overrides['mail.from.name'] = $setting->from_name;
        }

        if ($overrides !== []) {
            config($overrides);
        }
    }
}
