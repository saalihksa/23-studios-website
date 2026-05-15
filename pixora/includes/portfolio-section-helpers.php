<?php
/**
 * Projeler / IndieSync: ortak normalizasyon (API + getSection).
 */

declare(strict_types=1);

if (!function_exists('px_portfolio_norm_id')) {
    /** projects / indiesync: id’yi string yapar (slug eşlemesi). */
    function px_portfolio_norm_id($id): string
    {
        if ($id === null || $id === '') {
            return '';
        }
        if (is_string($id)) {
            return $id;
        }
        if (is_int($id) || is_float($id)) {
            return (string) (int) $id;
        }

        return (string) $id;
    }
}

if (!function_exists('px_portfolio_strip_admin_state')) {
    /**
     * selectedId / ui yalnızca tarayıcı (localStorage); DB ve ön yüz yükü temiz kalsın.
     * Sayısal proje id → string (JSON tutarlılığı).
     */
    function px_portfolio_strip_admin_state(array &$data): void
    {
        unset($data['selectedId'], $data['ui']);
        if (!isset($data['projects']) || !is_array($data['projects'])) {
            return;
        }
        foreach ($data['projects'] as &$p) {
            if (!is_array($p)) {
                continue;
            }
            if (array_key_exists('id', $p)) {
                $p['id'] = px_portfolio_norm_id($p['id']);
            }
        }
        unset($p);
        px_portfolio_normalize_projects_detail_inplace($data);
    }
}

if (!function_exists('px_portfolio_normalize_projects_detail_inplace')) {
    /**
     * Her proje için detail dizisini ve özet alanlarını garanti eder (kayıtta / GET sonrası tutarlılık).
     */
    function px_portfolio_normalize_projects_detail_inplace(array &$data): void
    {
        if (!isset($data['projects']) || !is_array($data['projects'])) {
            return;
        }
        $strKeys = ['title', 'banner', 'client', 'service', 'language', 'year', 'summary1', 'summary2', 'stepsTitle', 'backLink', 'backText'];
        foreach ($data['projects'] as &$p) {
            if (!is_array($p)) {
                continue;
            }
            $d = (isset($p['detail']) && is_array($p['detail'])) ? $p['detail'] : [];
            foreach ($strKeys as $k) {
                if (!array_key_exists($k, $d)) {
                    $d[$k] = '';
                } elseif (!is_string($d[$k]) && !is_numeric($d[$k])) {
                    $d[$k] = '';
                } else {
                    $d[$k] = (string) $d[$k];
                }
            }
            if (!isset($d['bullets']) || !is_array($d['bullets'])) {
                if (isset($d['bullets']) && is_string($d['bullets'])) {
                    $d['bullets'] = array_values(array_filter(array_map('trim', explode("\n", $d['bullets']))));
                } else {
                    $d['bullets'] = [];
                }
            }
            if (!isset($d['steps']) || !is_array($d['steps'])) {
                $d['steps'] = [];
            }
            $p['detail'] = $d;
        }
        unset($p);
    }
}
