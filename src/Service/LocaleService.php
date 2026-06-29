<?php
declare(strict_types=1);

namespace App\Service;

use Cake\Core\Configure;
use Cake\I18n\I18n;
use Cake\ORM\TableRegistry;

/**
 * Cake2 Configure::write('Config.language') + User::withUserLanguage parity.
 */
class LocaleService
{
    private static ?string $stackedLocale = null;

    public static function normalize(string $language): string
    {
        $language = strtolower(trim($language));
        $map = [
            'fas'   => 'fa',
            'fa_ir' => 'fa',
            'eng'   => 'en',
            'en_us' => 'en',
            'ar'    => 'ara',
        ];

        return $map[$language] ?? $language;
    }

    public static function resolveLanguage(?string $userLanguage, ?string $httpHost = null): string
    {
        if ($userLanguage !== null && $userLanguage !== '') {
            return self::normalize($userLanguage);
        }

        $host = strtolower((string)($httpHost ?? ($_SERVER['HTTP_HOST'] ?? '')));
        $parts = explode('.', $host);
        if (in_array('profc', $parts, true) || in_array('localhost', $parts, true)) {
            return 'fa';
        }

        return 'en';
    }

    public static function toI18nLocale(string $language): string
    {
        $language = self::normalize($language);
        $map = [
            'ara' => 'ar',
        ];

        return $map[$language] ?? $language;
    }

    public static function apply(string $language): string
    {
        $locale = self::normalize($language);
        $i18nLocale = self::toI18nLocale($locale);
        Configure::write('Config.language', $locale);
        Configure::write('App.defaultLocale', $i18nLocale);
        I18n::setLocale($i18nLocale);

        return $locale;
    }

    public static function withLocale(string $language, callable $callback)
    {
        $previous = Configure::read('Config.language');
        $previousI18n = I18n::getLocale();
        self::apply($language);

        try {
            return $callback();
        } finally {
            if ($previous === null || $previous === false || $previous === '') {
                Configure::delete('Config.language');
                I18n::setLocale($previousI18n ?: 'en');
            } else {
                self::apply((string)$previous);
            }
        }
    }

    /** Cake2 User::withUserLanguage parity (empty user language → en). */
    public static function withUserLanguage(int $userId, callable $callback)
    {
        $usersTable = TableRegistry::getTableLocator()->get('Users');
        $row = $usersTable->find()
            ->select(['language'])
            ->where(['id' => $userId])
            ->enableHydration(false)
            ->first();
        $language = (string)($row['language'] ?? '');
        if ($language === '') {
            $language = 'en';
        }

        return self::withLocale($language, $callback);
    }
}
