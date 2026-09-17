<?php
/**
 * Social Hub — Helper Functions & Design Tokens
 */

function socialNavItem(string $file, string $label, string $icon, string $badge = ''): string {
    $current = basename($_SERVER['PHP_SELF']);
    $active = ($current === $file) ? ' active' : '';
    $badgeHtml = $badge ? " <span class=\"badge bg-primary ms-1\" style=\"font-size:10px\">$badge</span>" : '';
    return "<a href=\"{$file}\" class=\"social-nav-item{$active}\"><i class=\"bi {$icon}\"></i> {$label}{$badgeHtml}</a>";
}

function socialPlatformInfo(string $platform): array {
    $platforms = [
        'facebook' => [
            'name' => 'Facebook Page',
            'color' => '#1877F2',
            'bg' => '#e7f3ff',
            'icon' => 'bi-facebook',
            'char_limit' => 63206,
        ],
        'instagram' => [
            'name' => 'Instagram Business',
            'color' => '#E1306C',
            'bg' => '#fdf0f5',
            'icon' => 'bi-instagram',
            'char_limit' => 2200,
        ],
        'linkedin' => [
            'name' => 'LinkedIn Page',
            'color' => '#0A66C2',
            'bg' => '#e8f4fc',
            'icon' => 'bi-linkedin',
            'char_limit' => 3000,
        ],
        'twitter' => [
            'name' => 'X (Twitter)',
            'color' => '#0f1419',
            'bg' => '#f3f4f6',
            'icon' => 'bi-twitter-x',
            'char_limit' => 280,
        ],
        'google_business' => [
            'name' => 'Google Business Profile',
            'color' => '#4285F4',
            'bg' => '#e8f0fe',
            'icon' => 'bi-google',
            'char_limit' => 1500,
        ],
        'threads' => [
            'name' => 'Threads',
            'color' => '#000000',
            'bg' => '#f3f4f6',
            'icon' => 'bi-threads',
            'char_limit' => 500,
        ],
        'pinterest' => [
            'name' => 'Pinterest',
            'color' => '#BD081C',
            'bg' => '#fdf0f0',
            'icon' => 'bi-pinterest',
            'char_limit' => 500,
        ],
        'youtube' => [
            'name' => 'YouTube Community',
            'color' => '#FF0000',
            'bg' => '#ffebee',
            'icon' => 'bi-youtube',
            'char_limit' => 5000,
        ],
    ];

    return $platforms[$platform] ?? [
        'name' => ucfirst($platform),
        'color' => '#64748b',
        'bg' => '#f1f5f9',
        'icon' => 'bi-share-fill',
        'char_limit' => 2000,
    ];
}

function socialStatusBadge(string $status): string {
    $map = [
        'draft' => ['bg' => 'bg-secondary', 'label' => 'Draft', 'icon' => 'bi-pencil'],
        'pending_review' => ['bg' => 'bg-warning text-dark', 'label' => 'Pending Review', 'icon' => 'bi-hourglass-split'],
        'approved' => ['bg' => 'bg-info text-dark', 'label' => 'Approved', 'icon' => 'bi-check2'],
        'scheduled' => ['bg' => 'bg-primary', 'label' => 'Scheduled', 'icon' => 'bi-calendar-event'],
        'published' => ['bg' => 'bg-success', 'label' => 'Published', 'icon' => 'bi-check-circle-fill'],
        'failed' => ['bg' => 'bg-danger', 'label' => 'Failed', 'icon' => 'bi-x-circle-fill'],
    ];

    $s = $map[$status] ?? ['bg' => 'bg-secondary', 'label' => ucfirst($status), 'icon' => 'bi-dot'];
    return "<span class=\"badge {$s['bg']} px-2 py-1\"><i class=\"bi {$s['icon']} me-1\"></i>{$s['label']}</span>";
}
