<?php
// Marketing Intelligence Hub — Shared helpers & constants
// included by all marketing module pages

define('MARKETING_PREFIX', 'MKT');

$platformIcons = [
    'meta'      => ['icon' => 'bi-facebook',    'color' => '#1877F2', 'bg' => '#E8F0FE'],
    'google'    => ['icon' => 'bi-google',       'color' => '#EA4335', 'bg' => '#FDE8E8'],
    'linkedin'  => ['icon' => 'bi-linkedin',     'color' => '#0A66C2', 'bg' => '#E0EDF9'],
    'ga4'       => ['icon' => 'bi-graph-up',     'color' => '#F9AB00', 'bg' => '#FFF8E1'],
    'whatsapp'  => ['icon' => 'bi-whatsapp',     'color' => '#25D366', 'bg' => '#E8F8ED'],
    'email'     => ['icon' => 'bi-envelope-fill','color' => '#6366F1', 'bg' => '#EEF0FD'],
    'sms'       => ['icon' => 'bi-chat-dots-fill','color'=> '#06B6D4', 'bg' => '#E0F7FA'],
    'other'     => ['icon' => 'bi-megaphone',    'color' => '#8B5CF6', 'bg' => '#F0EDFB'],
];

$campaignStatuses = ['draft','active','paused','completed','archived'];
$campaignStatusColors = [
    'draft'     => 'secondary',
    'active'    => 'success',
    'paused'    => 'warning',
    'completed' => 'info',
    'archived'  => 'dark',
];
$campaignObjectives = [
    'Awareness','Reach','Traffic','Engagement','App Installs',
    'Video Views','Lead Generation','Conversions','Catalog Sales',
    'Store Traffic','Brand Consideration','Other',
];

function mktGenerateCode(): string {
    return 'MKT-' . strtoupper(substr(uniqid(), -6));
}

function mktFormatNum(float $n, int $dec = 0): string {
    if ($n >= 1_000_000) return number_format($n / 1_000_000, 1) . 'M';
    if ($n >= 1_000)     return number_format($n / 1_000, 1) . 'K';
    return number_format($n, $dec);
}

function mktCTR(int $clicks, int $impressions): float {
    return $impressions > 0 ? round(($clicks / $impressions) * 100, 2) : 0;
}

function mktCPC(float $spend, int $clicks): float {
    return $clicks > 0 ? round($spend / $clicks, 2) : 0;
}

function mktROAS(float $revenue, float $spend): float {
    return $spend > 0 ? round($revenue / $spend, 2) : 0;
}

function mktCPL(float $spend, int $leads): float {
    return $leads > 0 ? round($spend / $leads, 2) : 0;
}

// Marketing sub-nav items
function mktNavItem(string $file, string $label, string $icon): string {
    $current = basename($_SERVER['PHP_SELF']);
    $active = ($current === $file) ? 'active' : '';
    $url = BASE_URL . '/modules/marketing/' . $file;
    return "<a href=\"$url\" class=\"mkt-nav-item $active\"><i class=\"bi $icon\"></i><span>$label</span></a>";
}

function mktSubNav(): string {
    $items = [
        ['index.php',           'Executive Dashboard', 'bi-speedometer2'],
        ['campaign_studio.php', '+ Campaign Studio',   'bi-plus-circle-fill text-primary'],
        ['campaigns.php',       'Campaign Hub',        'bi-collection-fill'],
        ['performance.php',     'Performance',         'bi-graph-up-arrow'],
        ['attribution.php',     'Attribution',         'bi-diagram-3-fill'],
        ['journey.php',         'Customer Journey',    'bi-signpost-split-fill'],
        ['audiences.php',       'Audience Manager',    'bi-people-fill'],
        ['automation.php',      'Automation',          'bi-lightning-fill'],
        ['budget.php',          'Budget & ROI',        'bi-currency-rupee'],
        ['reports.php',         'Reports',             'bi-file-earmark-bar-graph'],
        ['webhook.php',         'Webhooks & Ingestion','bi-broadcast-pin'],
        ['settings.php',        'Platform Settings',   'bi-plug-fill'],
    ];
    $html = '<div class="mkt-subnav">';
    foreach ($items as [$file, $label, $icon]) {
        $html .= mktNavItem($file, $label, $icon);
    }
    $html .= '</div>';
    return $html;
}
