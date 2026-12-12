<?php

namespace App\Support;

final class AppearanceThemes
{
    public const ORIGINAL = 'famfit-original';

    private const DEFINITIONS = [
        'gris-suave' => ['name' => 'Gris suave', 'category' => 'dark', 'background' => '#343434', 'surface' => '#414141', 'surface_alt' => '#4B4B4B', 'text' => '#F5F5F5', 'muted' => '#C4C4C4', 'border' => '#595959', 'accent' => '#D0D0D0', 'accent_hover' => '#E2E2E2', 'selected' => '#505050', 'progress' => '#A7E66D', 'button_text' => '#242424'],
        'gris-profundo' => ['name' => 'Gris profundo', 'category' => 'dark', 'background' => '#242424', 'surface' => '#303030', 'surface_alt' => '#3A3A3A', 'text' => '#F2F2F2', 'muted' => '#BBBBBB', 'border' => '#484848', 'accent' => '#C4D0E0', 'accent_hover' => '#D5DFEC', 'selected' => '#404753', 'progress' => '#9FCB75', 'button_text' => '#1F2935'],
        'negro-clasico' => ['name' => 'Negro clásico', 'category' => 'dark', 'background' => '#121212', 'surface' => '#1E1E1E', 'surface_alt' => '#292929', 'text' => '#F5F5F5', 'muted' => '#B8B8B8', 'border' => '#363636', 'accent' => '#9BB8F4', 'accent_hover' => '#B4C9F7', 'selected' => '#30394A', 'progress' => '#9BCC70', 'button_text' => '#172033'],
        'amoled' => ['name' => 'AMOLED puro', 'category' => 'dark', 'background' => '#000000', 'surface' => '#0D0D0D', 'surface_alt' => '#171717', 'text' => '#F5F5F5', 'muted' => '#B8B8B8', 'border' => '#292929', 'accent' => '#A6BEFF', 'accent_hover' => '#C0D0FF', 'selected' => '#242C3B', 'progress' => '#A4DC72', 'button_text' => '#172033'],
        'azul-nocturno' => ['name' => 'Azul nocturno', 'category' => 'dark', 'background' => '#17212B', 'surface' => '#202E3A', 'surface_alt' => '#2A3A47', 'text' => '#EDF4FA', 'muted' => '#B4C3D0', 'border' => '#3A4B58', 'accent' => '#83C5FF', 'accent_hover' => '#A5D4FF', 'selected' => '#2B4155', 'progress' => '#88D4B2', 'button_text' => '#142638'],
        'azul-profundo' => ['name' => 'Azul profundo', 'category' => 'dark', 'background' => '#101B2D', 'surface' => '#1A2940', 'surface_alt' => '#243650', 'text' => '#EDF3FF', 'muted' => '#B2C0D7', 'border' => '#344967', 'accent' => '#91B8FF', 'accent_hover' => '#B1CCFF', 'selected' => '#2A4263', 'progress' => '#8BC9A0', 'button_text' => '#14233A'],
        'morado-oscuro' => ['name' => 'Morado oscuro', 'category' => 'dark', 'background' => '#1C1825', 'surface' => '#292333', 'surface_alt' => '#372E44', 'text' => '#F2EEF8', 'muted' => '#C3B9D2', 'border' => '#493D58', 'accent' => '#C7A8F5', 'accent_hover' => '#D9C3FA', 'selected' => '#403351', 'progress' => '#A9D68A', 'button_text' => '#271B38'],
        'verde-bosque' => ['name' => 'Verde bosque', 'category' => 'dark', 'background' => '#17231D', 'surface' => '#223129', 'surface_alt' => '#2E4035', 'text' => '#EEF5F0', 'muted' => '#B8C9BE', 'border' => '#3B5143', 'accent' => '#8FD5A7', 'accent_hover' => '#ACE5BD', 'selected' => '#30483A', 'progress' => '#A9DE7C', 'button_text' => '#173321'],
        'rojo-oscuro' => ['name' => 'Rojo oscuro', 'category' => 'dark', 'background' => '#251B1B', 'surface' => '#352626', 'surface_alt' => '#443131', 'text' => '#F8EEEE', 'muted' => '#D0BDBD', 'border' => '#584040', 'accent' => '#F0A5A5', 'accent_hover' => '#F6BDBD', 'selected' => '#503939', 'progress' => '#B7D18A', 'button_text' => '#3A2020'],
        'cafe-oscuro' => ['name' => 'Café oscuro', 'category' => 'dark', 'background' => '#24201A', 'surface' => '#322B22', 'surface_alt' => '#40372C', 'text' => '#F5F0E7', 'muted' => '#D0C3AE', 'border' => '#554837', 'accent' => '#E0C18C', 'accent_hover' => '#EBD1A7', 'selected' => '#4A3E2F', 'progress' => '#A9D287', 'button_text' => '#342716'],
        'grafito' => ['name' => 'Grafito', 'category' => 'dark', 'background' => '#20252A', 'surface' => '#2A3036', 'surface_alt' => '#363E46', 'text' => '#F0F3F6', 'muted' => '#BBC4CD', 'border' => '#46515B', 'accent' => '#A8C6DE', 'accent_hover' => '#C3D8E9', 'selected' => '#3A4856', 'progress' => '#9BCB82', 'button_text' => '#1E2A33'],
        'pizarra' => ['name' => 'Pizarra', 'category' => 'dark', 'background' => '#171B20', 'surface' => '#252B33', 'surface_alt' => '#303843', 'text' => '#EEF2F7', 'muted' => '#B9C2CE', 'border' => '#414B58', 'accent' => '#AFC4E4', 'accent_hover' => '#C9D7ED', 'selected' => '#354253', 'progress' => '#9CCF91', 'button_text' => '#202A38'],
        'blanco-clasico' => ['name' => 'Blanco clásico', 'category' => 'light', 'background' => '#FFFFFF', 'surface' => '#F5F5F5', 'surface_alt' => '#EEEEEE', 'text' => '#202020', 'muted' => '#656565', 'border' => '#E5E5E5', 'accent' => '#2864F0', 'accent_hover' => '#1D4ED8', 'selected' => '#EAF0FF', 'progress' => '#A7E66D', 'button_text' => '#FFFFFF'],
        'gris-claro' => ['name' => 'Gris claro', 'category' => 'light', 'background' => '#F0F0F0', 'surface' => '#FFFFFF', 'surface_alt' => '#F5F5F5', 'text' => '#292929', 'muted' => '#666666', 'border' => '#DADADA', 'accent' => '#2864F0', 'accent_hover' => '#1D4ED8', 'selected' => '#E7EDF9', 'progress' => '#78B956', 'button_text' => '#FFFFFF'],
        'gris-perla' => ['name' => 'Gris perla', 'category' => 'light', 'background' => '#E8EAED', 'surface' => '#F8F9FA', 'surface_alt' => '#F0F2F4', 'text' => '#30343B', 'muted' => '#686F79', 'border' => '#D5D9DE', 'accent' => '#2864F0', 'accent_hover' => '#1D4ED8', 'selected' => '#E0E8F8', 'progress' => '#83B865', 'button_text' => '#FFFFFF'],
        'azul-cielo' => ['name' => 'Azul cielo', 'category' => 'light', 'background' => '#EAF4FF', 'surface' => '#FFFFFF', 'surface_alt' => '#F4F9FF', 'text' => '#19324D', 'muted' => '#5F7185', 'border' => '#C9DFF5', 'accent' => '#2864F0', 'accent_hover' => '#1D4ED8', 'selected' => '#DCEBFF', 'progress' => '#73B89A', 'button_text' => '#FFFFFF'],
        'azul-hielo' => ['name' => 'Azul hielo', 'category' => 'light', 'background' => '#E8F1F8', 'surface' => '#F8FCFF', 'surface_alt' => '#EEF6FC', 'text' => '#263D52', 'muted' => '#64788A', 'border' => '#CDDFEC', 'accent' => '#2864F0', 'accent_hover' => '#1D4ED8', 'selected' => '#DCEAF7', 'progress' => '#71B9A1', 'button_text' => '#FFFFFF'],
        'verde-menta' => ['name' => 'Verde menta', 'category' => 'light', 'background' => '#E8F5EC', 'surface' => '#FFFFFF', 'surface_alt' => '#F2FAF4', 'text' => '#244A35', 'muted' => '#5F7869', 'border' => '#CDE5D4', 'accent' => '#347A50', 'accent_hover' => '#28643F', 'selected' => '#D9EEDF', 'progress' => '#7EBB68', 'button_text' => '#FFFFFF'],
        'lavanda' => ['name' => 'Lavanda', 'category' => 'light', 'background' => '#F0ECFA', 'surface' => '#FFFFFF', 'surface_alt' => '#F7F4FC', 'text' => '#40365C', 'muted' => '#746A8A', 'border' => '#DDD4F0', 'accent' => '#6B58A7', 'accent_hover' => '#57458D', 'selected' => '#E6DFF5', 'progress' => '#88B67A', 'button_text' => '#FFFFFF'],
        'crema' => ['name' => 'Crema', 'category' => 'light', 'background' => '#F7F1E7', 'surface' => '#FFFCF6', 'surface_alt' => '#F5EFE4', 'text' => '#453D32', 'muted' => '#796F60', 'border' => '#E9DFD0', 'accent' => '#85672F', 'accent_hover' => '#6D5325', 'selected' => '#EFE5D3', 'progress' => '#83AD61', 'button_text' => '#FFFFFF'],
        self::ORIGINAL => ['name' => 'FamFit Original', 'category' => 'original', 'background' => '#F5F7FB', 'surface' => '#FFFFFF', 'surface_alt' => '#F7F9FD', 'surface_subtle' => '#FAFBFD', 'menu_hover' => '#F2F5FB', 'button_hover' => '#F7F9FD', 'input_background' => '#FFFFFF', 'secondary_button' => '#FFFFFF', 'text' => '#172033', 'muted' => '#748096', 'border' => '#E7EBF3', 'accent' => '#2864F0', 'accent_hover' => '#1D4ED8', 'selected' => '#EAF0FF', 'progress' => '#A7E66D', 'button_text' => '#FFFFFF'],
    ];

    public static function all(): array
    {
        $themes = [];
        foreach (self::DEFINITIONS as $key => $definition) {
            $themes[$key] = $definition + ['variables' => self::variablesFor($definition)];
        }

        return $themes;
    }

    public static function categories(): array
    {
        $themes = self::all();
        $categories = [
            'light' => ['name' => 'Temas claros', 'description' => 'Fondos luminosos con texto oscuro.', 'themes' => []],
            'dark' => ['name' => 'Temas oscuros', 'description' => 'Paletas oscuras con texto de alto contraste.', 'themes' => []],
            'original' => ['name' => 'Tema original FamFit', 'description' => 'Recupera los colores originales de FamFit Quest.', 'themes' => []],
        ];

        foreach ($themes as $key => $theme) {
            $categories[$theme['category']]['themes'][] = $key;
        }

        return $categories;
    }

    public static function normalize(?string $theme): string
    {
        return $theme !== null && isset(self::DEFINITIONS[$theme]) ? $theme : self::ORIGINAL;
    }

    public static function resolve(?string $theme, bool $legacyDarkMode = false): string
    {
        if ($theme !== null && isset(self::DEFINITIONS[$theme])) {
            return $theme;
        }

        return $legacyDarkMode ? 'grafito' : self::ORIGINAL;
    }

    public static function isDark(?string $theme): bool
    {
        return self::DEFINITIONS[self::normalize($theme)]['category'] === 'dark';
    }

    public static function legacyToggleTheme(bool $enabled): string
    {
        return $enabled ? 'grafito' : self::ORIGINAL;
    }

    public static function cssVariables(?string $theme): string
    {
        $definition = self::DEFINITIONS[self::normalize($theme)];
        $variables = self::variablesFor($definition);

        return collect($variables)
            ->map(fn (string $value, string $name): string => $name.':'.$value)
            ->implode(';');
    }

    private static function variablesFor(array $theme): array
    {
        $dark = $theme['category'] === 'dark';
        $successBackground = $dark ? '#20392E' : '#EAF7EE';
        $successText = $dark ? '#A7E1B7' : '#397848';
        $errorBackground = $dark ? '#3B252A' : '#FFF2F2';
        $errorText = $dark ? '#FFC0C6' : '#9D3030';
        $danger = $dark ? '#F08085' : '#D84040';

        return [
            '--fq-bg' => $theme['background'],
            '--fq-surface' => $theme['surface'],
            '--fq-surface-muted' => $theme['surface_alt'],
            '--fq-surface-subtle' => $theme['surface_subtle'] ?? $theme['surface_alt'],
            '--fq-primary' => $theme['accent'],
            '--fq-primary-dark' => $theme['accent_hover'],
            '--fq-progress' => $theme['progress'],
            '--fq-text' => $theme['text'],
            '--fq-muted' => $theme['muted'],
            '--fq-border' => $theme['border'],
            '--fq-shadow' => $dark ? '0 12px 36px rgba(0, 0, 0, .28)' : '0 12px 36px rgba(32, 54, 95, .07)',
            '--fq-menu-bg' => $theme['surface'],
            '--fq-menu-text' => $theme['text'],
            '--fq-hover' => $theme['menu_hover'] ?? $theme['surface_alt'],
            '--fq-button-hover' => $theme['button_hover'] ?? $theme['surface_alt'],
            '--fq-selected' => $theme['selected'],
            '--fq-input-bg' => $theme['input_background'] ?? $theme['surface_alt'],
            '--fq-input-text' => $theme['text'],
            '--fq-input-border' => $theme['border'],
            '--fq-button-secondary-bg' => $theme['secondary_button'] ?? ($dark ? $theme['surface_alt'] : $theme['surface']),
            '--fq-button-text' => $theme['button_text'],
            '--fq-icon-bg' => $theme['selected'],
            '--fq-icon-text' => $theme['accent'],
            '--fq-success-bg' => $successBackground,
            '--fq-success-text' => $successText,
            '--fq-error-bg' => $errorBackground,
            '--fq-error-text' => $errorText,
            '--fq-danger' => $danger,
            '--fq-focus-ring' => $theme['accent'],
            '--fq-overlay' => $dark ? 'rgba(0, 0, 0, .68)' : 'rgba(23, 32, 51, .48)',
            '--fq-color-scheme' => $dark ? 'dark' : 'light',
        ];
    }
}
