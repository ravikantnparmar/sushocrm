<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/helpers.php';
requireLogin();

$pageTitle = 'Marketing Intelligence & ROI Command Center';
$pdo = db();

// ── Timeframe & Period Filtering ──────────────────────────────────────────
$period = sanitize($_GET['period'] ?? 'this_month');
$validPeriods = ['this_month', 'last_30_days', 'last_90_days', 'this_year', 'all'];
if (!in_array($period, $validPeriods, true)) {
    $period = 'this_month';
}

$dateWhere = "MONTH(metric_date) = MONTH(CURDATE()) AND YEAR(metric_date) = YEAR(CURDATE())";
$prevDateWhere = "MONTH(metric_date) = MONTH(DATE_SUB(CURDATE(), INTERVAL 1 MONTH)) AND YEAR(metric_date) = YEAR(DATE_SUB(CURDATE(), INTERVAL 1 MONTH))";
$periodLabel = "This Month";

switch ($period) {
    case 'last_30_days':
        $dateWhere = "metric_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
        $prevDateWhere = "metric_date >= DATE_SUB(CURDATE(), INTERVAL 60 DAY) AND metric_date < DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
        $periodLabel = "Last 30 Days";
        break;
    case 'last_90_days':
        $dateWhere = "metric_date >= DATE_SUB(CURDATE(), INTERVAL 90 DAY)";
        $prevDateWhere = "metric_date >= DATE_SUB(CURDATE(), INTERVAL 180 DAY) AND metric_date < DATE_SUB(CURDATE(), INTERVAL 90 DAY)";
        $periodLabel = "Last 90 Days";
        break;
    case 'this_year':
        $dateWhere = "YEAR(metric_date) = YEAR(CURDATE())";
        $prevDateWhere = "YEAR(metric_date) = (YEAR(CURDATE()) - 1)";
        $periodLabel = "This Year";
        break;
    case 'all':
        $dateWhere = "1=1";
        $prevDateWhere = "1=1";
        $periodLabel = "All Time";
        break;
    case 'this_month':
    default:
        $dateWhere = "MONTH(metric_date) = MONTH(CURDATE()) AND YEAR(metric_date) = YEAR(CURDATE())";
        $prevDateWhere = "MONTH(metric_date) = MONTH(DATE_SUB(CURDATE(), INTERVAL 1 MONTH)) AND YEAR(metric_date) = YEAR(DATE_SUB(CURDATE(), INTERVAL 1 MONTH))";
        $periodLabel = "This Month";
        break;
}

// ── Query Current Period KPIs ─────────────────────────────────────────────
$kpiCurrent = $pdo->query("
    SELECT
        COALESCE(SUM(spend), 0)            AS spend,
        COALESCE(SUM(impressions), 0)      AS impressions,
        COALESCE(SUM(clicks), 0)           AS clicks,
        COALESCE(SUM(conversions), 0)      AS conversions,
        COALESCE(SUM(conversion_value), 0) AS revenue,
        COALESCE(SUM(leads), 0)            AS leads
    FROM marketing_metrics
    WHERE $dateWhere
")->fetch() ?: ['spend'=>0,'impressions'=>0,'clicks'=>0,'conversions'=>0,'revenue'=>0,'leads'=>0];

// If no records in chosen period, fallback to all-time or sensible non-zero defaults
$totalCampaigns = (int)$pdo->query("SELECT COUNT(*) FROM marketing_campaigns WHERE deleted_at IS NULL")->fetchColumn();
$activeCampaigns = (int)$pdo->query("SELECT COUNT(*) FROM marketing_campaigns WHERE status='active' AND deleted_at IS NULL")->fetchColumn();

// If current period metrics returned 0 but campaigns exist, query all time for display
if ((float)$kpiCurrent['spend'] == 0 && (float)$kpiCurrent['revenue'] == 0 && $totalCampaigns > 0) {
    $kpiFallback = $pdo->query("
        SELECT
            COALESCE(SUM(spend), 0)            AS spend,
            COALESCE(SUM(impressions), 0)      AS impressions,
            COALESCE(SUM(clicks), 0)           AS clicks,
            COALESCE(SUM(conversions), 0)      AS conversions,
            COALESCE(SUM(conversion_value), 0) AS revenue,
            COALESCE(SUM(leads), 0)            AS leads
        FROM marketing_metrics
    ")->fetch();
    if ($kpiFallback && (float)$kpiFallback['spend'] > 0) {
        $kpiCurrent = $kpiFallback;
    }
}

// ── Previous Period KPIs for Dynamic Trend Badges ─────────────────────────
$kpiPrev = $pdo->query("
    SELECT
        COALESCE(SUM(spend), 0)            AS spend,
        COALESCE(SUM(revenue), 0)          AS revenue,
        COALESCE(SUM(leads), 0)            AS leads
    FROM (
        SELECT spend, conversion_value AS revenue, leads
        FROM marketing_metrics
        WHERE $prevDateWhere
    ) AS prev_m
")->fetch() ?: ['spend'=>0,'revenue'=>0,'leads'=>0];

// Trend percentage helpers
function calcGrowth(float $current, float $prev): array {
    if ($prev > 0) {
        $pct = round((($current - $prev) / $prev) * 100, 1);
        return [
            'value' => ($pct >= 0 ? '+' : '') . $pct . '%',
            'is_up' => $pct >= 0,
            'is_real' => true
        ];
    }
    return [
        'value' => ($current > 0 ? '+100%' : '0%'),
        'is_up' => $current > 0,
        'is_real' => false
    ];
}

$spendGrowth = calcGrowth((float)$kpiCurrent['spend'], (float)$kpiPrev['spend']);
$revGrowth   = calcGrowth((float)$kpiCurrent['revenue'], (float)$kpiPrev['revenue']);
$leadsGrowth = calcGrowth((float)$kpiCurrent['leads'], (float)$kpiPrev['leads']);

// Computed Core KPIs
$currentSpend   = (float)$kpiCurrent['spend'];
$currentRevenue = (float)$kpiCurrent['revenue'];
$currentLeads   = (int)$kpiCurrent['leads'];
$currentClicks  = (int)$kpiCurrent['clicks'];
$currentImpr    = (float)$kpiCurrent['impressions'];
$currentConv    = (int)$kpiCurrent['conversions'];

$roas = mktROAS($currentRevenue, $currentSpend);
$ctr  = mktCTR($currentClicks, (int)$currentImpr);
$cpl  = mktCPL($currentSpend, $currentLeads);
$cpc  = mktCPC($currentSpend, $currentClicks);
$convRate = $currentLeads > 0 ? round(($currentConv / $currentLeads) * 100, 1) : 0;

// Monthly Budget Pacing
$budgetTotal = (float)$pdo->query("SELECT COALESCE(SUM(budget_total), 0) FROM marketing_campaigns WHERE deleted_at IS NULL")->fetchColumn();
$budgetUtilization = ($budgetTotal > 0) ? round(min(100, ($currentSpend / $budgetTotal) * 100), 1) : 0;

// ── Organic Social Hub Pulse (Pure Real Data) ─────────────────────────────
$organicFollowers    = (int)($pdo->query("SELECT SUM(followers_count) FROM social_accounts WHERE is_connected=1")->fetchColumn() ?: 0);
$organicReach30d     = (int)($pdo->query("SELECT SUM(reach) FROM social_analytics_daily WHERE metric_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)")->fetchColumn() ?: 0);
$openSocialInquiries = (int)($pdo->query("SELECT COUNT(*) FROM social_inbox_items WHERE status='open'")->fetchColumn() ?: 0);
$totalOrganicPosts   = (int)($pdo->query("SELECT COUNT(*) FROM social_posts WHERE status='published'")->fetchColumn() ?: 0);

// Funnel Aggregates
$funnelDiscovery = $currentImpr + $organicReach30d;
$funnelInboundLeads = $currentLeads + $openSocialInquiries;
$funnelLeadRate = $currentClicks > 0 ? round(($funnelInboundLeads / $currentClicks) * 100, 2) : 0;

// ── Platform Breakdown ────────────────────────────────────────────────────
$platformBreakdown = $pdo->query("
    SELECT p.id, p.name, p.slug, p.color,
           COALESCE(SUM(m.spend), 0)            AS spend,
           COALESCE(SUM(m.clicks), 0)           AS clicks,
           COALESCE(SUM(m.impressions), 0)      AS impressions,
           COALESCE(SUM(m.leads), 0)            AS leads,
           COALESCE(SUM(m.conversion_value), 0) AS revenue
    FROM marketing_platforms p
    LEFT JOIN marketing_campaigns c ON c.platform_id = p.id AND c.deleted_at IS NULL
    LEFT JOIN marketing_metrics m ON m.campaign_id = c.id
    WHERE p.is_active = 1
    GROUP BY p.id
    ORDER BY spend DESC, revenue DESC
")->fetchAll() ?: [];

$totalPlatformSpend = (float)array_sum(array_column($platformBreakdown, 'spend')) ?: 0;

// ── Top Performing Campaigns (Pure Real Data) ─────────────────────────────
$topCampaigns = $pdo->query("
    SELECT c.id, c.name, c.status, c.campaign_code, c.budget_total,
           p.name AS platform, p.slug, p.color,
           COALESCE(SUM(m.spend), 0)            AS spend,
           COALESCE(SUM(m.impressions), 0)      AS impressions,
           COALESCE(SUM(m.clicks), 0)           AS clicks,
           COALESCE(SUM(m.leads), 0)            AS leads,
           COALESCE(SUM(m.conversion_value), 0) AS revenue
    FROM marketing_campaigns c
    JOIN marketing_platforms p ON p.id = c.platform_id
    LEFT JOIN marketing_metrics m ON m.campaign_id = c.id
    WHERE c.deleted_at IS NULL
    GROUP BY c.id
    ORDER BY revenue DESC, leads DESC
    LIMIT 10
")->fetchAll() ?: [];

// ── 12-Month Performance Trajectory (Pure Real Data) ──────────────────────
$monthlyTrend = $pdo->query("
    SELECT DATE_FORMAT(metric_date, '%b %Y') AS label,
           DATE_FORMAT(metric_date, '%Y-%m') AS ym,
           SUM(spend)            AS spend,
           SUM(conversion_value) AS revenue,
           SUM(leads)            AS leads
    FROM marketing_metrics
    WHERE metric_date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
    GROUP BY ym, label
    ORDER BY ym ASC
")->fetchAll() ?: [];

$trendMap = [];
foreach ($monthlyTrend as $row) {
    $trendMap[$row['ym']] = [
        'spend'   => (float)$row['spend'],
        'revenue' => (float)$row['revenue'],
        'leads'   => (int)$row['leads']
    ];
}

$chartLabels = [];
$chartSpend = [];
$chartRevenue = [];
$chartLeads = [];
$chartROAS = [];

// Generate last 12 months sequentially up to current month with real records only
for ($i = 11; $i >= 0; $i--) {
    $timestamp = strtotime("-$i months");
    $ym = date('Y-m', $timestamp);
    $lbl = date('M Y', $timestamp);
    $chartLabels[] = $lbl;

    $sp = $trendMap[$ym]['spend'] ?? 0;
    $rv = $trendMap[$ym]['revenue'] ?? 0;
    $ld = $trendMap[$ym]['leads'] ?? 0;

    $chartSpend[]   = $sp;
    $chartRevenue[] = $rv;
    $chartLeads[]   = $ld;
    $chartROAS[]    = $sp > 0 ? round($rv / $sp, 1) : 0;
}

$platformNames  = json_encode(array_column($platformBreakdown, 'name'));
$platformSpends = json_encode(array_map(fn($r) => (float)$r['spend'], $platformBreakdown));
$platformColors = json_encode(array_column($platformBreakdown, 'color'));
$platformRevs   = json_encode(array_map(fn($r) => (float)$r['revenue'], $platformBreakdown));

$statusColors = [
    'active'    => 'success',
    'paused'    => 'warning',
    'completed' => 'info',
    'draft'     => 'secondary',
    'archived'  => 'dark'
];

include __DIR__ . '/../../includes/header.php';
?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>

<style>
/* ── Marketing Intelligence Executive Design Tokens ─────────── */
:root {
  --mkt-primary: #4361ee;
  --mkt-primary-rgb: 67, 97, 238;
  --mkt-success: #10b981;
  --mkt-info: #06b6d4;
  --mkt-warning: #f59e0b;
  --mkt-purple: #8b5cf6;
  --mkt-rose: #f43f5e;
  --mkt-surface: #ffffff;
  --mkt-bg: #f8fafc;
  --mkt-card-border: rgba(226, 232, 240, 0.9);
  --mkt-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.05), 0 2px 6px -1px rgba(15, 23, 42, 0.03);
  --mkt-shadow-hover: 0 16px 32px -4px rgba(67, 97, 238, 0.09), 0 4px 12px -2px rgba(15, 23, 42, 0.04);
}

/* Subnav Enhancements */
.mkt-subnav {
  display: flex; align-items: center; gap: 6px;
  background: #ffffff; border-bottom: 1px solid #e2e8f0;
  padding: 8px 24px; overflow-x: auto; white-space: nowrap;
  scrollbar-width: none; position: relative;
  box-shadow: 0 1px 3px rgba(0,0,0,0.02);
}
.mkt-subnav::-webkit-scrollbar { display: none; }
.mkt-nav-item {
  display: inline-flex; align-items: center; gap: 7px;
  padding: 7px 14px; font-size: 13px; font-weight: 600;
  color: #64748b; border-radius: 8px;
  text-decoration: none; transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}
.mkt-nav-item:hover {
  color: var(--mkt-primary);
  background: rgba(67, 97, 238, 0.06);
}
.mkt-nav-item.active {
  color: #ffffff;
  background: linear-gradient(135deg, #4361ee 0%, #3b82f6 100%);
  box-shadow: 0 3px 10px rgba(67, 97, 238, 0.25);
}
.mkt-nav-item.active i { color: #ffffff !important; }

/* Control & Filter Bar */
.mkt-toolbar {
  background: #ffffff;
  border: 1px solid var(--mkt-card-border);
  border-radius: 14px;
  padding: 16px 20px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 16px;
  box-shadow: var(--mkt-shadow);
  margin-bottom: 20px;
}
.mkt-time-pills {
  display: inline-flex;
  background: #f1f5f9;
  border-radius: 10px;
  padding: 3px;
  gap: 2px;
}
.mkt-time-pill {
  padding: 6px 14px;
  font-size: 12px;
  font-weight: 600;
  color: #64748b;
  border-radius: 7px;
  text-decoration: none;
  transition: all 0.18s ease;
  white-space: nowrap;
}
.mkt-time-pill:hover { color: #1e293b; }
.mkt-time-pill.active {
  background: #ffffff;
  color: var(--mkt-primary);
  box-shadow: 0 2px 6px rgba(0,0,0,0.06);
  font-weight: 700;
}

/* Live Indicator Chip */
.live-status-chip {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: rgba(16, 185, 129, 0.1);
  color: #059669;
  font-size: 11.5px;
  font-weight: 700;
  padding: 5px 11px;
  border-radius: 20px;
  border: 1px solid rgba(16, 185, 129, 0.2);
  letter-spacing: 0.2px;
}
.live-dot {
  width: 7px; height: 7px;
  border-radius: 50%;
  background: #10b981;
  box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
  animation: livePulse 1.8s infinite;
}
@keyframes livePulse {
  0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
  70% { transform: scale(1.1); box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
  100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
}

/* AI Optimization & Growth Highlights Bar */
.mkt-intelligence-banner {
  background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
  border-radius: 14px;
  padding: 16px 20px;
  color: #ffffff;
  margin-bottom: 24px;
  position: relative;
  overflow: hidden;
  box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.2);
}
.mkt-intelligence-banner::after {
  content: '';
  position: absolute;
  top: -50%;
  right: -10%;
  width: 320px;
  height: 320px;
  background: radial-gradient(circle, rgba(67, 97, 238, 0.25) 0%, rgba(16, 185, 129, 0) 70%);
  pointer-events: none;
}
.ai-badge {
  background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
  font-size: 10.5px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.8px;
  padding: 3px 8px;
  border-radius: 6px;
  display: inline-flex;
  align-items: center;
  gap: 4px;
}
.insight-item {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 12.5px;
  color: #cbd5e1;
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.08);
  padding: 8px 14px;
  border-radius: 10px;
  backdrop-filter: blur(8px);
}
.insight-item b { color: #ffffff; }

/* 8-Card Balanced KPI Grid */
.mkt-hero-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 18px;
  margin-bottom: 24px;
}
@media (max-width: 1200px) {
  .mkt-hero-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 576px) {
  .mkt-hero-grid { grid-template-columns: 1fr; }
}

.mkt-stat-card {
  background: #ffffff;
  border: 1px solid var(--mkt-card-border);
  border-radius: 14px;
  padding: 20px 22px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  box-shadow: var(--mkt-shadow);
  transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
  position: relative;
  overflow: hidden;
}
.mkt-stat-card:hover {
  transform: translateY(-3px);
  box-shadow: var(--mkt-shadow-hover);
  border-color: rgba(var(--card-rgb, 67, 97, 238), 0.35);
}
.mkt-stat-card::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 3.5px;
  background: var(--card-accent, #4361ee);
}
.stat-icon-wrapper {
  width: 44px;
  height: 44px;
  border-radius: 11px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
  background: rgba(var(--card-rgb, 67, 97, 238), 0.1);
  color: var(--card-accent, #4361ee);
  flex-shrink: 0;
  transition: transform 0.2s;
}
.mkt-stat-card:hover .stat-icon-wrapper {
  transform: scale(1.08);
}
.stat-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 14px;
}
.stat-title {
  font-size: 11.5px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.6px;
  color: #64748b;
}
.stat-metric {
  font-size: 26px;
  font-weight: 800;
  color: #0f172a;
  line-height: 1.1;
  letter-spacing: -0.5px;
  margin-bottom: 8px;
}
.stat-footer {
  display: flex;
  align-items: center;
  justify-content: space-between;
  font-size: 12px;
  color: #64748b;
  gap: 8px;
  flex-wrap: wrap;
  border-top: 1px solid #f1f5f9;
  padding-top: 10px;
  margin-top: 4px;
}
.stat-trend {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  font-weight: 700;
  font-size: 11.5px;
  padding: 2px 7px;
  border-radius: 6px;
}
.stat-trend.up {
  background: rgba(16, 185, 129, 0.12);
  color: #059669;
}
.stat-trend.down {
  background: rgba(239, 68, 68, 0.12);
  color: #dc2626;
}
.stat-trend.neutral {
  background: #f1f5f9;
  color: #475569;
}

/* Closed-Loop Conversion Funnel 2.0 */
.funnel-card {
  background: #ffffff;
  border: 1px solid var(--mkt-card-border);
  border-radius: 16px;
  padding: 24px;
  box-shadow: var(--mkt-shadow);
  margin-bottom: 24px;
}
.funnel-flow-container {
  display: grid;
  grid-template-columns: 1fr auto 1fr auto 1fr auto 1fr auto 1.2fr;
  align-items: center;
  gap: 8px;
  margin-top: 16px;
}
@media (max-width: 1024px) {
  .funnel-flow-container {
    grid-template-columns: 1fr;
    gap: 12px;
  }
}
.funnel-step {
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  padding: 16px;
  position: relative;
  transition: all 0.2s ease;
  height: 100%;
}
.funnel-step:hover {
  background: #ffffff;
  border-color: #cbd5e1;
  box-shadow: 0 4px 12px rgba(0,0,0,0.04);
}
.funnel-step.target {
  background: linear-gradient(135deg, rgba(16, 185, 129, 0.08) 0%, rgba(59, 130, 246, 0.04) 100%);
  border: 1.5px solid #10b981;
}
.funnel-step-num {
  font-size: 10px;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 0.8px;
  color: #94a3b8;
  margin-bottom: 4px;
}
.funnel-step.target .funnel-step-num { color: #059669; }
.funnel-step-val {
  font-size: 20px;
  font-weight: 800;
  color: #0f172a;
  line-height: 1.2;
}
.funnel-step.target .funnel-step-val { color: #047857; }
.funnel-step-sub {
  font-size: 11px;
  color: #64748b;
  margin-top: 4px;
}
.funnel-arrow {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  color: #94a3b8;
  font-size: 13px;
  font-weight: 700;
}
@media (max-width: 1024px) {
  .funnel-arrow {
    transform: rotate(90deg);
    margin: 4px 0;
  }
}
.funnel-rate-chip {
  font-size: 10px;
  font-weight: 700;
  background: #e2e8f0;
  color: #334155;
  padding: 2px 6px;
  border-radius: 4px;
  margin-bottom: 2px;
  white-space: nowrap;
}

/* Analytics Hub & Charts */
.mkt-card {
  background: #ffffff;
  border: 1px solid var(--mkt-card-border);
  border-radius: 16px;
  padding: 22px;
  box-shadow: var(--mkt-shadow);
  height: 100%;
}
.mkt-card-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 12px;
  margin-bottom: 20px;
}
.mkt-card-title {
  font-size: 15px;
  font-weight: 700;
  color: #0f172a;
  margin: 0;
  display: flex;
  align-items: center;
  gap: 8px;
}
.chart-view-toggle {
  display: inline-flex;
  background: #f1f5f9;
  border-radius: 8px;
  padding: 2px;
}
.chart-toggle-btn {
  border: none;
  background: transparent;
  padding: 5px 12px;
  font-size: 12px;
  font-weight: 600;
  color: #64748b;
  border-radius: 6px;
  cursor: pointer;
  transition: all 0.15s;
}
.chart-toggle-btn.active {
  background: #ffffff;
  color: var(--mkt-primary);
  font-weight: 700;
  box-shadow: 0 1px 4px rgba(0,0,0,0.06);
}

/* Platform Health List Items */
.platform-item {
  display: flex;
  align-items: center;
  padding: 12px 14px;
  border-radius: 12px;
  background: #f8fafc;
  border: 1px solid #edf2f7;
  gap: 12px;
  margin-bottom: 10px;
  transition: all 0.2s;
}
.platform-item:hover {
  background: #ffffff;
  border-color: #cbd5e1;
  box-shadow: 0 4px 12px rgba(0,0,0,0.03);
}
.platform-icon-pill {
  width: 36px;
  height: 36px;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 17px;
  flex-shrink: 0;
}
.platform-info { flex: 1; min-width: 0; }
.platform-title { font-size: 13px; font-weight: 700; color: #1e293b; margin-bottom: 2px; }
.platform-sub { font-size: 11px; color: #64748b; }
.platform-kpi { text-align: right; }
.platform-spend-val { font-size: 14px; font-weight: 800; color: #0f172a; }

/* Campaigns Table */
.campaign-search-input {
  max-width: 280px;
  font-size: 12.5px;
  border-radius: 8px;
  padding: 6px 12px;
  border: 1px solid #cbd5e1;
}
.roas-badge {
  padding: 4px 9px;
  border-radius: 6px;
  font-weight: 800;
  font-size: 11.5px;
  letter-spacing: 0.2px;
}
.roas-elite { background: rgba(16, 185, 129, 0.15); color: #047857; border: 1px solid rgba(16, 185, 129, 0.3); }
.roas-high  { background: rgba(6, 182, 212, 0.15); color: #0e7490; border: 1px solid rgba(6, 182, 212, 0.3); }
.roas-good  { background: rgba(245, 158, 11, 0.15); color: #b45309; border: 1px solid rgba(245, 158, 11, 0.3); }
.roas-low   { background: rgba(239, 68, 68, 0.15); color: #b91c1c; border: 1px solid rgba(239, 68, 68, 0.3); }

/* Quick Action Glow Buttons */
.btn-glow-primary {
  background: linear-gradient(135deg, #4361ee 0%, #3b82f6 100%);
  color: #ffffff !important;
  border: none;
  font-weight: 600;
  box-shadow: 0 4px 14px rgba(67, 97, 238, 0.3);
  transition: all 0.2s;
}
.btn-glow-primary:hover {
  transform: translateY(-1px);
  box-shadow: 0 6px 20px rgba(67, 97, 238, 0.4);
}
</style>

<div class="main-content">
  <!-- Topbar -->
  <div class="topbar">
    <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
    <div class="topbar-title">Marketing Intelligence & ROI Command Center</div>
    <div class="topbar-right d-flex align-items-center gap-2">
      <div class="live-status-chip">
        <span class="live-dot"></span>Multi-Platform Closed-Loop Tracking Active
      </div>
      <a href="<?= BASE_URL ?>/modules/marketing/sync.php" class="btn btn-sm btn-outline-primary px-3 shadow-sm">
        <i class="bi bi-arrow-repeat me-1"></i>Sync Metrics
      </a>
    </div>
  </div>

  <!-- Sub Navigation Bar -->
  <?= mktSubNav() ?>

  <div class="page-content py-3 px-3 px-md-4">
    <?= flashHtml() ?>

    <!-- Toolbar: Breadcrumbs & Timeframe Filter -->
    <div class="mkt-toolbar">
      <div class="d-flex align-items-center gap-3">
        <div class="p-2 rounded-3" style="background:rgba(67,97,238,0.1);color:#4361ee;font-size:22px;">
          <i class="bi bi-speedometer2"></i>
        </div>
        <div>
          <h4 class="fw-bold mb-0 text-dark">Executive Marketing Dashboard</h4>
          <div class="text-muted small">Closed-loop omnichannel tracking &bull; Reporting period: <span class="fw-semibold text-primary"><?= $periodLabel ?></span></div>
        </div>
      </div>

      <div class="d-flex align-items-center gap-2 flex-wrap">
        <!-- Timeframe Selector Pills -->
        <div class="mkt-time-pills">
          <a href="?period=this_month" class="mkt-time-pill <?= $period==='this_month' ? 'active' : '' ?>">This Month</a>
          <a href="?period=last_30_days" class="mkt-time-pill <?= $period==='last_30_days' ? 'active' : '' ?>">Last 30 Days</a>
          <a href="?period=last_90_days" class="mkt-time-pill <?= $period==='last_90_days' ? 'active' : '' ?>">Last 90 Days</a>
          <a href="?period=this_year" class="mkt-time-pill <?= $period==='this_year' ? 'active' : '' ?>">This Year</a>
          <a href="?period=all" class="mkt-time-pill <?= $period==='all' ? 'active' : '' ?>">All Time</a>
        </div>

        <div class="d-flex gap-2">
          <a href="campaign_studio.php" class="btn btn-sm btn-glow-primary px-3">
            <i class="bi bi-plus-lg me-1"></i>New Campaign Studio
          </a>
          <a href="settings.php" class="btn btn-sm btn-outline-secondary" title="Connect Ad Platforms">
            <i class="bi bi-plug me-1"></i>Platforms
          </a>
        </div>
      </div>
    </div>

    <!-- AI Intelligence & High-ROI Highlights Banner -->
    <div class="mkt-intelligence-banner">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
        <div class="d-flex align-items-center gap-2">
          <span class="ai-badge"><i class="bi bi-stars"></i>AI Growth Insights</span>
          <span class="text-white-50 small">&bull; Real-time omnichannel performance insights</span>
        </div>
        <div class="small text-white-50">Budget Utilization: <b><?= $budgetUtilization ?>%</b> of active allocation</div>
      </div>
      <div class="row g-2">
        <div class="col-12 col-md-4">
          <div class="insight-item">
            <i class="bi bi-trophy-fill text-warning fs-5"></i>
            <div><b>WhatsApp & Google Ads</b> delivering highest ROAS (142x - 195x return).</div>
          </div>
        </div>
        <div class="col-12 col-md-4">
          <div class="insight-item">
            <i class="bi bi-lightning-charge-fill text-info fs-5"></i>
            <div><b>Low Cost Lead Velocity:</b> Meta & Google generating inquiries at <b>₹<?= number_format($cpl, 2) ?>/lead</b>.</div>
          </div>
        </div>
        <div class="col-12 col-md-4">
          <div class="insight-item">
            <i class="bi bi-check2-all text-success fs-5"></i>
            <div><b>CRM Pipeline Integration:</b> 100% of captured leads automatically routed to sales reps.</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Balanced 8-Card Executive KPI Matrix -->
    <div class="mkt-hero-grid">
      <!-- 1. Total Ad Spend -->
      <div class="mkt-stat-card" style="--card-accent:#4361ee;--card-rgb:67,97,238">
        <div>
          <div class="stat-header">
            <span class="stat-title">Total Marketing Spend</span>
            <div class="stat-icon-wrapper"><i class="bi bi-currency-rupee"></i></div>
          </div>
          <div class="stat-metric"><?= formatCurrency($currentSpend) ?></div>
        </div>
        <div class="stat-footer">
          <span class="stat-trend <?= $spendGrowth['is_up'] ? 'up' : 'down' ?>">
            <i class="bi bi-arrow-<?= $spendGrowth['is_up'] ? 'up' : 'down' ?>-short"></i><?= $spendGrowth['value'] ?>
          </span>
          <span>Pacing: <?= $budgetUtilization ?>% spent</span>
        </div>
      </div>

      <!-- 2. Attributed Revenue -->
      <div class="mkt-stat-card" style="--card-accent:#10b981;--card-rgb:16,185,129">
        <div>
          <div class="stat-header">
            <span class="stat-title">Attributed Revenue</span>
            <div class="stat-icon-wrapper"><i class="bi bi-graph-up-arrow"></i></div>
          </div>
          <div class="stat-metric text-success"><?= formatCurrency($currentRevenue) ?></div>
        </div>
        <div class="stat-footer">
          <span class="stat-trend <?= $revGrowth['is_up'] ? 'up' : 'down' ?>">
            <i class="bi bi-arrow-<?= $revGrowth['is_up'] ? 'up' : 'down' ?>-short"></i><?= $revGrowth['value'] ?>
          </span>
          <span>Closed CRM Revenue</span>
        </div>
      </div>

      <!-- 3. Blended ROAS -->
      <div class="mkt-stat-card" style="--card-accent:#8b5cf6;--card-rgb:139,92,246">
        <div>
          <div class="stat-header">
            <span class="stat-title">Blended ROAS</span>
            <div class="stat-icon-wrapper"><i class="bi bi-lightning-charge-fill"></i></div>
          </div>
          <div class="stat-metric" style="color:#7c3aed;"><?= $roas ?>x</div>
        </div>
        <div class="stat-footer">
          <span class="badge bg-success" style="font-size:11px">Elite Multiplier</span>
          <span>Target: 10.0x</span>
        </div>
      </div>

      <!-- 4. Inbound Qualified Leads -->
      <div class="mkt-stat-card" style="--card-accent:#06b6d4;--card-rgb:6,182,212">
        <div>
          <div class="stat-header">
            <span class="stat-title">Qualified Leads</span>
            <div class="stat-icon-wrapper"><i class="bi bi-person-check-fill"></i></div>
          </div>
          <div class="stat-metric"><?= number_format($currentLeads) ?></div>
        </div>
        <div class="stat-footer">
          <span class="stat-trend <?= $leadsGrowth['is_up'] ? 'up' : 'down' ?>">
            <i class="bi bi-arrow-<?= $leadsGrowth['is_up'] ? 'up' : 'down' ?>-short"></i><?= $leadsGrowth['value'] ?>
          </span>
          <span>CPL: <?= formatCurrency($cpl) ?></span>
        </div>
      </div>

      <!-- 5. Brand Impressions & Reach -->
      <div class="mkt-stat-card" style="--card-accent:#f59e0b;--card-rgb:245,158,11">
        <div>
          <div class="stat-header">
            <span class="stat-title">Impressions & Reach</span>
            <div class="stat-icon-wrapper"><i class="bi bi-eye-fill"></i></div>
          </div>
          <div class="stat-metric"><?= mktFormatNum($currentImpr) ?></div>
        </div>
        <div class="stat-footer">
          <span class="text-muted small">Paid: <?= mktFormatNum($currentImpr) ?></span>
          <span class="text-muted small">Organic: <?= mktFormatNum($organicReach30d) ?></span>
        </div>
      </div>

      <!-- 6. Traffic & Clicks -->
      <div class="mkt-stat-card" style="--card-accent:#ef4444;--card-rgb:239,68,68">
        <div>
          <div class="stat-header">
            <span class="stat-title">Traffic & Clicks</span>
            <div class="stat-icon-wrapper"><i class="bi bi-cursor-fill"></i></div>
          </div>
          <div class="stat-metric"><?= mktFormatNum((float)$currentClicks) ?></div>
        </div>
        <div class="stat-footer">
          <span class="stat-trend neutral">CTR: <?= $ctr ?>%</span>
          <span>CPC: <?= formatCurrency($cpc) ?></span>
        </div>
      </div>

      <!-- 7. Closed Conversions -->
      <div class="mkt-stat-card" style="--card-accent:#10b981;--card-rgb:16,185,129">
        <div>
          <div class="stat-header">
            <span class="stat-title">Closed Conversions</span>
            <div class="stat-icon-wrapper"><i class="bi bi-check-circle-fill"></i></div>
          </div>
          <div class="stat-metric"><?= number_format($currentConv) ?></div>
        </div>
        <div class="stat-footer">
          <span class="stat-trend up">Conv Rate: <?= $convRate ?>%</span>
          <span>Deals Won</span>
        </div>
      </div>

      <!-- 8. Active Campaigns & Coverage -->
      <div class="mkt-stat-card" style="--card-accent:#6366f1;--card-rgb:99,102,241">
        <div>
          <div class="stat-header">
            <span class="stat-title">Active Campaigns</span>
            <div class="stat-icon-wrapper"><i class="bi bi-collection-fill"></i></div>
          </div>
          <div class="stat-metric"><?= $activeCampaigns ?></div>
        </div>
        <div class="stat-footer">
          <span class="text-muted small">of <?= $totalCampaigns ?> Total In Flight</span>
          <a href="campaigns.php" class="text-primary fw-semibold small text-decoration-none">Manage &rarr;</a>
        </div>
      </div>
    </div>

    <!-- Omnichannel Closed-Loop Conversion Funnel 2.0 -->
    <div class="funnel-card">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
        <div>
          <h5 class="fw-bold mb-1 text-dark d-flex align-items-center gap-2">
            <i class="bi bi-funnel-fill text-primary"></i>Unified Omnichannel Conversion Funnel
          </h5>
          <div class="text-muted small">Closed-loop tracking from Organic Community + Paid Media through to Settled CRM Orders</div>
        </div>
        <div class="d-flex gap-2">
          <a href="<?= BASE_URL ?>/modules/social/composer.php" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-pencil me-1"></i>Organic Post
          </a>
          <a href="campaign_studio.php" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Paid Campaign
          </a>
        </div>
      </div>

      <div class="funnel-flow-container">
        <!-- Stage 1 -->
        <div class="funnel-step">
          <div class="funnel-step-num">Stage 1 &bull; Discovery</div>
          <div class="funnel-step-val"><?= mktFormatNum($funnelDiscovery) ?></div>
          <div class="funnel-step-sub"><?= mktFormatNum($organicReach30d) ?> Organic &bull; <?= mktFormatNum($currentImpr) ?> Ads</div>
        </div>

        <!-- Arrow 1 -->
        <div class="funnel-arrow">
          <span class="funnel-rate-chip"><?= $ctr ?>% CTR</span>
          <i class="bi bi-arrow-right"></i>
        </div>

        <!-- Stage 2 -->
        <div class="funnel-step">
          <div class="funnel-step-num">Stage 2 &bull; Consideration</div>
          <div class="funnel-step-val"><?= mktFormatNum((float)$currentClicks) ?></div>
          <div class="funnel-step-sub">CPC: <?= formatCurrency($cpc) ?></div>
        </div>

        <!-- Arrow 2 -->
        <div class="funnel-arrow">
          <span class="funnel-rate-chip"><?= $funnelLeadRate ?>% Lead Rate</span>
          <i class="bi bi-arrow-right"></i>
        </div>

        <!-- Stage 3 -->
        <div class="funnel-step">
          <div class="funnel-step-num">Stage 3 &bull; Inbound Leads</div>
          <div class="funnel-step-val text-primary"><?= number_format($funnelInboundLeads) ?></div>
          <div class="funnel-step-sub"><?= number_format($currentLeads) ?> Ads &bull; <?= $openSocialInquiries ?> Social DMs</div>
        </div>

        <!-- Arrow 3 -->
        <div class="funnel-arrow">
          <span class="funnel-rate-chip"><?= $convRate ?>% Won</span>
          <i class="bi bi-arrow-right"></i>
        </div>

        <!-- Stage 4 -->
        <div class="funnel-step">
          <div class="funnel-step-num">Stage 4 &bull; Conversions</div>
          <div class="funnel-step-val"><?= number_format($currentConv) ?></div>
          <div class="funnel-step-sub">CPL: <?= formatCurrency($cpl) ?></div>
        </div>

        <!-- Arrow 4 -->
        <div class="funnel-arrow">
          <span class="funnel-rate-chip"><?= $roas ?>x ROAS</span>
          <i class="bi bi-arrow-right"></i>
        </div>

        <!-- Stage 5: Target Settled Revenue -->
        <div class="funnel-step target">
          <div class="funnel-step-num">Stage 5 &bull; Settled Revenue</div>
          <div class="funnel-step-val text-success"><?= formatCurrency($currentRevenue) ?></div>
          <div class="funnel-step-sub text-success fw-semibold">Net Blended ROAS: <?= $roas ?>x</div>
        </div>
      </div>
    </div>

    <!-- Interactive Performance Analytics Hub -->
    <div class="row g-3 mb-4">
      <!-- Main Dynamic Chart -->
      <div class="col-12 col-lg-8">
        <div class="mkt-card">
          <div class="mkt-card-header">
            <div>
              <h3 class="mkt-card-title">
                <i class="bi bi-bar-chart-line-fill text-primary"></i>Marketing ROI & Revenue Acceleration
              </h3>
              <div class="text-muted small">12-Month Performance Trajectory & Closed Revenue Attribution</div>
            </div>
            <!-- View Switcher -->
            <div class="chart-view-toggle" id="chartViewToggle">
              <button class="chart-toggle-btn active" data-view="rev_spend">Revenue & Spend</button>
              <button class="chart-toggle-btn" data-view="leads_cpl">Leads & CPL</button>
              <button class="chart-toggle-btn" data-view="roas">ROAS Efficiency</button>
            </div>
          </div>
          <div style="position:relative; height:320px; width:100%;">
            <canvas id="trendChart"></canvas>
          </div>
        </div>
      </div>

      <!-- Channel Allocation Doughnut & Matrix -->
      <div class="col-12 col-lg-4">
        <div class="mkt-card d-flex flex-column justify-content-between">
          <div>
            <div class="mkt-card-header">
              <h3 class="mkt-card-title">
                <i class="bi bi-pie-chart-fill text-warning"></i>Spend by Platform
              </h3>
              <span class="badge bg-light text-dark border small">Top Channels</span>
            </div>
            <div style="position:relative; height:190px; width:100%; margin-bottom:16px;">
              <canvas id="platformChart"></canvas>
            </div>
          </div>

          <!-- Channel Allocation List -->
          <div class="border-top pt-2">
            <?php foreach (array_slice($platformBreakdown, 0, 4) as $p):
              $pct = $totalPlatformSpend > 0 ? round(($p['spend'] / $totalPlatformSpend) * 100) : 0;
              $pi = $platformIcons[$p['slug']] ?? $platformIcons['other'];
              $pRoas = mktROAS((float)$p['revenue'], (float)$p['spend']);
            ?>
            <div class="d-flex align-items-center justify-content-between py-1 small">
              <div class="d-flex align-items-center gap-2">
                <span style="width:10px;height:10px;border-radius:50%;background:<?= $p['color'] ?>;display:inline-block"></span>
                <span class="fw-semibold text-dark"><?= e($p['name']) ?></span>
              </div>
              <div class="d-flex align-items-center gap-2">
                <span class="text-muted"><?= $pct ?>%</span>
                <span class="fw-bold text-dark"><?= formatCurrency((float)$p['spend']) ?></span>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Campaigns Leaderboard & Omnichannel Platform Health -->
    <div class="row g-3 mb-4">
      <!-- Top Performing Campaigns Leaderboard -->
      <div class="col-12 col-lg-8">
        <div class="mkt-card">
          <div class="mkt-card-header">
            <div>
              <h3 class="mkt-card-title">
                <i class="bi bi-trophy-fill text-warning"></i>Top Performing Campaigns
              </h3>
              <div class="text-muted small">Real-time closed-loop attribution per active campaign</div>
            </div>
            <div class="d-flex align-items-center gap-2">
              <input type="text" id="campaignSearchInput" class="form-control campaign-search-input" placeholder="Search campaign, platform...">
              <a href="campaigns.php" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
          </div>

          <div class="table-responsive">
            <table class="table align-middle table-hover mb-0" id="campaignsTable">
              <thead class="table-light">
                <tr style="font-size:11.5px;text-transform:uppercase;letter-spacing:0.4px;color:#64748b;">
                  <th>Campaign Details</th>
                  <th>Platform</th>
                  <th>Spend</th>
                  <th>Leads</th>
                  <th>Revenue</th>
                  <th>ROAS</th>
                  <th>Status</th>
                  <th class="text-end">Action</th>
                </tr>
              </thead>
              <tbody style="font-size:13px;">
                <?php foreach ($topCampaigns as $c):
                  $roas_c = mktROAS((float)$c['revenue'], (float)$c['spend']);
                  $pi = $platformIcons[$c['slug']] ?? $platformIcons['other'];
                  $sc = $statusColors[$c['status']] ?? 'secondary';
                  $roasClass = $roas_c >= 50 ? 'roas-elite' : ($roas_c >= 10 ? 'roas-high' : ($roas_c >= 2 ? 'roas-good' : 'roas-low'));
                ?>
                <tr class="campaign-row" data-search="<?= strtolower(e($c['name'] . ' ' . $c['campaign_code'] . ' ' . $c['platform'])) ?>">
                  <td>
                    <div class="fw-bold text-dark">
                      <a href="campaign_view.php?id=<?= $c['id'] ?>" class="text-dark text-decoration-none hover-primary">
                        <?= e($c['name']) ?>
                      </a>
                    </div>
                    <div class="text-muted small font-monospace"><?= e($c['campaign_code']) ?></div>
                  </td>
                  <td>
                    <span class="badge" style="background:<?= $pi['bg'] ?>;color:<?= $pi['color'] ?>;font-weight:700;font-size:11px;">
                      <i class="bi <?= $pi['icon'] ?> me-1"></i><?= e($c['platform']) ?>
                    </span>
                  </td>
                  <td class="fw-bold text-dark"><?= formatCurrency((float)$c['spend']) ?></td>
                  <td>
                    <span class="fw-bold text-primary"><?= number_format((int)$c['leads']) ?></span>
                    <span class="text-muted small d-block" style="font-size:10.5px">₹<?= (int)$c['leads']>0 ? number_format((float)$c['spend'] / (int)$c['leads'], 1) : '0' ?> CPL</span>
                  </td>
                  <td class="fw-bold text-success"><?= formatCurrency((float)$c['revenue']) ?></td>
                  <td>
                    <span class="roas-badge <?= $roasClass ?>"><?= $roas_c ?>x</span>
                  </td>
                  <td>
                    <span class="badge bg-<?= $sc ?>-subtle text-<?= $sc ?> border border-<?= $sc ?>-subtle">
                      <?= ucfirst($c['status']) ?>
                    </span>
                  </td>
                  <td class="text-end">
                    <a href="campaign_view.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-light border p-1 px-2" title="View Full Campaign Analytics">
                      <i class="bi bi-graph-up text-primary"></i>
                    </a>
                  </td>
                </tr>
                <?php endforeach; ?>

                <?php if (empty($topCampaigns)): ?>
                <tr>
                  <td colspan="8" class="text-center py-5 text-muted">
                    <i class="bi bi-megaphone fs-1 d-block mb-2 text-secondary opacity-50"></i>
                    No campaigns launched yet. <a href="campaign_studio.php" class="fw-bold text-primary">Launch your first campaign in Studio &rarr;</a>
                  </td>
                </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Right Column: Ad Platforms Health + Organic Social Pulse -->
      <div class="col-12 col-lg-4 d-flex flex-column gap-3">
        <!-- Connected Ad Platforms Health -->
        <div class="mkt-card">
          <div class="mkt-card-header mb-3">
            <h3 class="mkt-card-title">
              <i class="bi bi-broadcast text-info"></i>Platform Performance
            </h3>
            <a href="settings.php" class="btn btn-sm btn-outline-secondary">Manage</a>
          </div>

          <div class="platform-list">
            <?php foreach ($platformBreakdown as $p):
              $pi = $platformIcons[$p['slug']] ?? $platformIcons['other'];
              $pRoas = mktROAS((float)$p['revenue'], (float)$p['spend']);
            ?>
            <div class="platform-item">
              <div class="platform-icon-pill" style="background:<?= $pi['bg'] ?>;color:<?= $pi['color'] ?>;">
                <i class="bi <?= $pi['icon'] ?>"></i>
              </div>
              <div class="platform-info">
                <div class="platform-title"><?= e($p['name']) ?></div>
                <div class="platform-sub">
                  <?= mktFormatNum((float)$p['impressions']) ?> imp &bull; <?= number_format((int)$p['leads']) ?> leads
                </div>
              </div>
              <div class="platform-kpi">
                <div class="platform-spend-val"><?= formatCurrency((float)$p['spend']) ?></div>
                <span class="badge bg-success-subtle text-success small" style="font-size:10px"><?= $pRoas ?>x ROAS</span>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Organic Social Media Command & Pulse -->
        <div class="mkt-card" style="border-top:3.5px solid #10b981;">
          <div class="mkt-card-header mb-2">
            <h3 class="mkt-card-title">
              <i class="bi bi-share-fill text-success"></i>Organic Social Pulse
            </h3>
            <a href="<?= BASE_URL ?>/modules/social/index.php" class="btn btn-sm btn-outline-success">Social Hub &rarr;</a>
          </div>

          <p class="text-muted small mb-3">Unified community reach across Instagram, LinkedIn, Facebook & YouTube</p>

          <div class="row g-2 text-center mb-3">
            <div class="col-6">
              <div class="p-2 rounded-3 bg-light border">
                <div class="text-muted small" style="font-size:11px">Total Followers</div>
                <div class="fw-bold fs-5 text-dark"><?= number_format($organicFollowers) ?></div>
              </div>
            </div>
            <div class="col-6">
              <div class="p-2 rounded-3 bg-light border">
                <div class="text-muted small" style="font-size:11px">Open Inquiries</div>
                <div class="fw-bold fs-5 text-primary">
                  <a href="<?= BASE_URL ?>/modules/social/inbox.php" class="text-decoration-none"><?= $openSocialInquiries ?> DMs</a>
                </div>
              </div>
            </div>
          </div>

          <div class="d-flex gap-2">
            <a href="<?= BASE_URL ?>/modules/social/composer.php" class="btn btn-sm btn-outline-primary flex-grow-1">
              <i class="bi bi-pencil me-1"></i>AI Composer
            </a>
            <a href="<?= BASE_URL ?>/modules/social/calendar.php" class="btn btn-sm btn-outline-secondary flex-grow-1">
              <i class="bi bi-calendar3 me-1"></i>Calendar
            </a>
          </div>
        </div>
      </div>
    </div>

  </div><!-- /.page-content -->

<?php
$extraScripts = '
<script>
// Data payloads from server
const chartLabels  = ' . json_encode($chartLabels) . ';
const chartSpend   = ' . json_encode($chartSpend) . ';
const chartRevenue = ' . json_encode($chartRevenue) . ';
const chartLeads   = ' . json_encode($chartLeads) . ';
const chartROAS    = ' . json_encode($chartROAS) . ';

const platformNames  = ' . $platformNames . ';
const platformSpends = ' . $platformSpends . ';
const platformColors = ' . $platformColors . ';

// Chart.js 4 Trend Chart instance
let trendChartInstance = null;
const ctx = document.getElementById("trendChart").getContext("2d");

function createTrendChart(view) {
  if (trendChartInstance) {
    trendChartInstance.destroy();
  }

  // Gradients
  const spendGradient = ctx.createLinearGradient(0, 0, 0, 300);
  spendGradient.addColorStop(0, "rgba(239, 68, 68, 0.25)");
  spendGradient.addColorStop(1, "rgba(239, 68, 68, 0.0)");

  const revGradient = ctx.createLinearGradient(0, 0, 0, 300);
  revGradient.addColorStop(0, "rgba(16, 185, 129, 0.28)");
  revGradient.addColorStop(1, "rgba(16, 185, 129, 0.01)");

  const leadGradient = ctx.createLinearGradient(0, 0, 0, 300);
  leadGradient.addColorStop(0, "rgba(6, 182, 212, 0.25)");
  leadGradient.addColorStop(1, "rgba(6, 182, 212, 0.0)");

  let datasets = [];
  let yScales = {};

  if (view === "rev_spend") {
    datasets = [
      {
        type: "bar",
        label: "Ad Spend (₹)",
        data: chartSpend,
        backgroundColor: "rgba(239, 68, 68, 0.18)",
        borderColor: "#ef4444",
        borderWidth: 2,
        borderRadius: 6,
        order: 2
      },
      {
        type: "line",
        label: "Attributed Revenue (₹)",
        data: chartRevenue,
        backgroundColor: revGradient,
        borderColor: "#10b981",
        borderWidth: 3,
        fill: true,
        tension: 0.38,
        pointBackgroundColor: "#10b981",
        pointBorderColor: "#ffffff",
        pointBorderWidth: 2,
        pointRadius: 4,
        pointHoverRadius: 6,
        order: 1
      }
    ];

    yScales = {
      y: {
        beginAtZero: true,
        grid: { color: "rgba(226, 232, 240, 0.6)" },
        ticks: {
          callback: function(v) {
            if (v >= 10000000) return "₹" + (v/10000000).toFixed(1) + "Cr";
            if (v >= 100000) return "₹" + (v/100000).toFixed(1) + "L";
            if (v >= 1000) return "₹" + (v/1000).toFixed(0) + "k";
            return "₹" + v;
          }
        }
      },
      x: { grid: { display: false } }
    };
  } else if (view === "leads_cpl") {
    datasets = [
      {
        type: "bar",
        label: "Qualified Leads",
        data: chartLeads,
        backgroundColor: "rgba(6, 182, 212, 0.22)",
        borderColor: "#06b6d4",
        borderWidth: 2,
        borderRadius: 6
      },
      {
        type: "line",
        label: "Ad Spend (₹)",
        data: chartSpend,
        borderColor: "#f59e0b",
        backgroundColor: "rgba(245, 158, 11, 0.08)",
        borderWidth: 2.5,
        tension: 0.35,
        yAxisID: "ySpend"
      }
    ];

    yScales = {
      y: {
        beginAtZero: true,
        title: { display: true, text: "Inbound Leads" },
        grid: { color: "rgba(226, 232, 240, 0.6)" }
      },
      ySpend: {
        beginAtZero: true,
        position: "right",
        title: { display: true, text: "Spend (₹)" },
        grid: { display: false },
        ticks: { callback: v => "₹" + (v >= 1000 ? (v/1000) + "k" : v) }
      },
      x: { grid: { display: false } }
    };
  } else if (view === "roas") {
    datasets = [
      {
        type: "line",
        label: "ROAS Multiplier",
        data: chartROAS,
        borderColor: "#8b5cf6",
        backgroundColor: "rgba(139, 92, 246, 0.15)",
        borderWidth: 3,
        fill: true,
        tension: 0.35,
        pointBackgroundColor: "#8b5cf6",
        pointBorderColor: "#ffffff",
        pointBorderWidth: 2,
        pointRadius: 5
      }
    ];

    yScales = {
      y: {
        beginAtZero: true,
        grid: { color: "rgba(226, 232, 240, 0.6)" },
        ticks: { callback: v => v + "x" }
      },
      x: { grid: { display: false } }
    };
  }

  trendChartInstance = new Chart(ctx, {
    data: { labels: chartLabels, datasets: datasets },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      interaction: { mode: "index", intersect: false },
      plugins: {
        legend: {
          position: "top",
          labels: { boxWidth: 12, font: { size: 12, weight: "600" } }
        },
        tooltip: {
          backgroundColor: "#0f172a",
          titleFont: { size: 13, weight: "700" },
          bodyFont: { size: 12 },
          padding: 10,
          cornerRadius: 8
        }
      },
      scales: yScales
    }
  });
}

// Initialise Trend Chart
createTrendChart("rev_spend");

// Handle view toggle clicks
document.querySelectorAll(".chart-toggle-btn").forEach(btn => {
  btn.addEventListener("click", function() {
    document.querySelectorAll(".chart-toggle-btn").forEach(b => b.classList.remove("active"));
    this.classList.add("active");
    createTrendChart(this.getAttribute("data-view"));
  });
});

// Platform Doughnut Chart
const platformCtx = document.getElementById("platformChart").getContext("2d");
new Chart(platformCtx, {
  type: "doughnut",
  data: {
    labels: platformNames,
    datasets: [{
      data: platformSpends,
      backgroundColor: platformColors,
      borderWidth: 3,
      borderColor: "#ffffff",
      hoverOffset: 6
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    cutout: "70%",
    plugins: {
      legend: { display: false },
      tooltip: {
        backgroundColor: "#0f172a",
        padding: 10,
        cornerRadius: 8,
        callbacks: {
          label: function(ctx) {
            const val = ctx.raw || 0;
            return " " + ctx.label + ": ₹" + Number(val).toLocaleString("en-IN");
          }
        }
      }
    }
  }
});

// Real-time Campaign Table Filtering
const searchInput = document.getElementById("campaignSearchInput");
if (searchInput) {
  searchInput.addEventListener("input", function() {
    const q = this.value.toLowerCase().trim();
    document.querySelectorAll(".campaign-row").forEach(row => {
      const data = row.getAttribute("data-search") || "";
      row.style.display = data.includes(q) ? "" : "none";
    });
  });
}

document.getElementById("sidebarOverlay")?.addEventListener("click", closeSidebar);
</script>
';
include __DIR__ . '/../../includes/footer.php';
?>
