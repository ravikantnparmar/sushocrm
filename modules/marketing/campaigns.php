<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/helpers.php';
requireLogin();

$pageTitle = 'Campaign Hub — Marketing Intelligence';
$pdo = db();

// Handle Campaign Actions: Pause, Resume, Duplicate, Delete
if (isset($_GET['action']) && isset($_GET['id'])) {
    $cId = (int)$_GET['id'];
    $act = $_GET['action'];

    if ($act === 'toggle_status') {
        $cur = $pdo->query("SELECT status FROM marketing_campaigns WHERE id = $cId")->fetchColumn();
        $newStat = ($cur === 'active') ? 'paused' : 'active';
        $pdo->prepare("UPDATE marketing_campaigns SET status = ? WHERE id = ?")->execute([$newStat, $cId]);
        setFlash('success', "Campaign status updated to " . ucfirst($newStat));
        header('Location: campaigns.php'); exit;
    }

    if ($act === 'duplicate') {
        $c = $pdo->query("SELECT * FROM marketing_campaigns WHERE id = $cId")->fetch(PDO::FETCH_ASSOC);
        if ($c) {
            $newCode = 'MKT-' . strtoupper(substr(md5(uniqid()), 0, 6));
            $ins = $pdo->prepare("
                INSERT INTO marketing_campaigns (campaign_code, platform_id, name, objective, status, start_date, end_date, budget_total, budget_daily, target_audience, target_locations, notes, created_by)
                VALUES (?, ?, ?, ?, 'draft', ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $ins->execute([
                $newCode, $c['platform_id'], $c['name'] . ' (Copy)', $c['objective'], $c['start_date'], $c['end_date'], $c['budget_total'], $c['budget_daily'], $c['target_audience'], $c['target_locations'], $c['notes'], $_SESSION['user_id'] ?? 1
            ]);
            setFlash('success', "Campaign duplicated successfully as draft ({$newCode})!");
            header('Location: campaigns.php'); exit;
        }
    }

    if ($act === 'delete') {
        $pdo->prepare("UPDATE marketing_campaigns SET deleted_at = NOW() WHERE id = ?")->execute([$cId]);
        setFlash('success', "Campaign deleted successfully.");
        header('Location: campaigns.php'); exit;
    }
}

$search    = sanitize($_GET['search'] ?? '');
$platform  = sanitize($_GET['platform'] ?? '');
$status    = sanitize($_GET['status'] ?? '');
$objective = sanitize($_GET['objective'] ?? '');
$page      = max(1,(int)($_GET['page'] ?? 1));
$per       = 20;

$where  = ['c.deleted_at IS NULL'];
$params = [];
if ($search)    { $where[] = '(c.name LIKE ? OR c.campaign_code LIKE ?)'; $params[] = "%$search%"; $params[] = "%$search%"; }
if ($platform)  { $where[] = 'p.slug = ?'; $params[] = $platform; }
if ($status)    { $where[] = 'c.status = ?'; $params[] = $status; }
if ($objective) { $where[] = 'c.objective = ?'; $params[] = $objective; }
$ws = implode(' AND ', $where);

$total = (int)$pdo->prepare("SELECT COUNT(*) FROM marketing_campaigns c JOIN marketing_platforms p ON p.id=c.platform_id WHERE $ws")->execute($params) ? 
    $pdo->prepare("SELECT COUNT(*) FROM marketing_campaigns c JOIN marketing_platforms p ON p.id=c.platform_id WHERE $ws")->execute($params) : 0;

// Re-run count properly
$cntStmt = $pdo->prepare("SELECT COUNT(*) FROM marketing_campaigns c JOIN marketing_platforms p ON p.id=c.platform_id WHERE $ws");
$cntStmt->execute($params);
$total = (int)$cntStmt->fetchColumn();
$totalPages = max(1, ceil($total / $per));
$offset = ($page - 1) * $per;

$campaigns = $pdo->prepare("
    SELECT c.*, p.name AS platform_name, p.slug AS platform_slug, p.color AS platform_color,
           COALESCE(SUM(m.spend),0) AS total_spend,
           COALESCE(SUM(m.impressions),0) AS total_impressions,
           COALESCE(SUM(m.clicks),0) AS total_clicks,
           COALESCE(SUM(m.leads),0) AS total_leads,
           COALESCE(SUM(m.conversion_value),0) AS total_revenue
    FROM marketing_campaigns c
    JOIN marketing_platforms p ON p.id = c.platform_id
    LEFT JOIN marketing_metrics m ON m.campaign_id = c.id
    WHERE $ws
    GROUP BY c.id
    ORDER BY c.created_at DESC
    LIMIT $per OFFSET $offset
");
$campaigns->execute($params);
$campaigns = $campaigns->fetchAll();

$platforms = $pdo->query("SELECT * FROM marketing_platforms WHERE is_active=1 ORDER BY sort_order")->fetchAll();



$statusColors = ['active'=>'success','paused'=>'warning','completed'=>'info','draft'=>'secondary','archived'=>'dark'];
include __DIR__ . '/../../includes/header.php'; ?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>

<style>
.mkt-subnav{display:flex;align-items:center;gap:4px;background:#fff;border-bottom:1px solid var(--border-color);padding:0 20px;overflow-x:auto;white-space:nowrap;scrollbar-width:none}
.mkt-subnav::-webkit-scrollbar{display:none}
.mkt-nav-item{display:inline-flex;align-items:center;gap:6px;padding:10px 14px;font-size:12.5px;font-weight:600;color:var(--text-muted);border-bottom:2px solid transparent;text-decoration:none;transition:all .2s;white-space:nowrap}
.mkt-nav-item:hover{color:var(--primary)}.mkt-nav-item.active{color:var(--primary);border-bottom-color:var(--primary)}.mkt-nav-item i{font-size:14px}
.platform-pill{display:inline-flex;align-items:center;gap:5px;font-size:12px;font-weight:600;padding:3px 8px;border-radius:20px}
</style>

<div class="main-content">
  <div class="topbar">
    <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
    <div class="topbar-title">Campaign Hub</div>
  </div>

  <?= mktSubNav() ?>

  <div class="page-content">
    <?= flashHtml() ?>
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
      <div class="page-header-left">
        <h1 class="h3 fw-bold mb-1">Universal Campaign Hub</h1>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="index.php">Marketing Intelligence</a></li>
          <li class="breadcrumb-item active">Campaigns</li>
        </ol></nav>
      </div>
      <div class="d-flex gap-2">
        <a href="webhook.php" class="btn btn-outline-secondary"><i class="bi bi-broadcast me-1"></i>Webhooks</a>
        <a href="campaign_studio.php" class="btn btn-primary shadow-sm"><i class="bi bi-plus-lg me-1"></i>New Campaign Studio</a>
      </div>
    </div>

    <!-- Filters -->
    <div class="table-wrapper">
      <div class="table-toolbar">
        <form method="GET" class="d-flex gap-2 flex-wrap flex-grow-1">
          <div class="table-search"><i class="bi bi-search"></i>
            <input type="text" name="search" placeholder="Search campaigns..." value="<?= e($search) ?>">
          </div>
          <select name="platform" class="form-select form-select-sm" style="width:160px">
            <option value="">All Platforms</option>
            <?php foreach($platforms as $pl): ?>
            <option value="<?= e($pl['slug']) ?>" <?= $platform===$pl['slug']?'selected':'' ?>><?= e($pl['name']) ?></option>
            <?php endforeach; ?>
          </select>
          <select name="status" class="form-select form-select-sm" style="width:130px">
            <option value="">All Status</option>
            <?php foreach($campaignStatuses as $s): ?>
            <option value="<?= $s ?>" <?= $status===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
            <?php endforeach; ?>
          </select>
          <button class="btn btn-sm btn-primary" type="submit">Filter</button>
          <?php if($search||$platform||$status): ?>
            <a href="campaigns.php" class="btn btn-sm btn-outline-secondary">Clear</a>
          <?php endif; ?>
        </form>
        <span class="text-muted small"><?= number_format($total) ?> Campaigns</span>
      </div>

      <div class="table-responsive">
        <table class="table crm-table table-hover mb-0">
          <thead><tr>
            <th>Campaign</th><th>Platform</th><th>Status</th><th>Budget</th>
            <th>Spend</th><th>Impressions</th><th>Clicks</th><th>Leads</th><th>Revenue</th><th>ROAS</th><th class="text-end">Actions</th>
          </tr></thead>
          <tbody>
          <?php foreach($campaigns as $c):
            $pi   = $platformIcons[$c['platform_slug']] ?? $platformIcons['other'];
            $sc   = $statusColors[$c['status']] ?? 'secondary';
            $roas = mktROAS((float)$c['total_revenue'],(float)$c['total_spend']);
            $ctr  = mktCTR((int)$c['total_clicks'],(int)$c['total_impressions']);

            // Native ad manager URLs
            $nativeUrls = [
                'meta'     => 'https://adsmanager.facebook.com/adsmanager/manage/campaigns',
                'google'   => 'https://ads.google.com/aw/campaigns',
                'linkedin' => 'https://www.linkedin.com/campaignmanager/accounts',
                'whatsapp' => 'https://business.facebook.com/wa/manage/',
            ];
            $nativeUrl = $nativeUrls[$c['platform_slug']] ?? '#';
          ?>
          <tr>
            <td>
              <div class="fw-semibold"><a href="campaign_view.php?id=<?= $c['id'] ?>" class="text-dark"><?= e($c['name']) ?></a></div>
              <div class="text-muted" style="font-size:10px;text-transform:uppercase;letter-spacing:.5px">
                <?= e($c['campaign_code']) ?> · <?= e($c['objective'] ?: '—') ?>
              </div>
            </td>
            <td>
              <span class="platform-pill" style="background:<?= $pi['bg'] ?>;color:<?= $pi['color'] ?>">
                <i class="bi <?= $pi['icon'] ?>"></i><?= e($c['platform_name']) ?>
              </span>
            </td>
            <td><span class="badge bg-<?= $sc ?>"><?= ucfirst($c['status']) ?></span></td>
            <td class="small"><?= formatCurrency((float)$c['budget_total']) ?></td>
            <td class="small fw-semibold"><?= formatCurrency((float)$c['total_spend']) ?></td>
            <td class="small"><?= mktFormatNum((float)$c['total_impressions']) ?></td>
            <td class="small"><?= mktFormatNum((float)$c['total_clicks']) ?> <span class="text-muted">(<?= $ctr ?>%)</span></td>
            <td class="small fw-semibold"><?= number_format((int)$c['total_leads']) ?></td>
            <td class="small fw-semibold text-success"><?= formatCurrency((float)$c['total_revenue']) ?></td>
            <td><span class="badge bg-<?= $roas >= 3 ? 'success' : ($roas >= 1 ? 'warning' : 'danger') ?>"><?= $roas ?>x</span></td>
            <td class="text-end">
              <div class="d-flex justify-content-end gap-1">
                <!-- View -->
                <a href="campaign_view.php?id=<?= $c['id'] ?>" class="btn btn-icon btn-sm btn-outline-info" title="View Campaign Details"><i class="bi bi-eye"></i></a>
                <!-- Edit in Studio -->
                <a href="campaign_studio.php?id=<?= $c['id'] ?>" class="btn btn-icon btn-sm btn-outline-primary" title="Edit in Studio"><i class="bi bi-pencil"></i></a>
                <!-- Pause / Resume -->
                <?php if ($c['status'] === 'active'): ?>
                  <a href="campaigns.php?action=toggle_status&id=<?= $c['id'] ?>" class="btn btn-icon btn-sm btn-outline-warning" title="Pause Campaign"><i class="bi bi-pause-fill"></i></a>
                <?php else: ?>
                  <a href="campaigns.php?action=toggle_status&id=<?= $c['id'] ?>" class="btn btn-icon btn-sm btn-outline-success" title="Resume Campaign"><i class="bi bi-play-fill"></i></a>
                <?php endif; ?>
                <!-- Duplicate -->
                <a href="campaigns.php?action=duplicate&id=<?= $c['id'] ?>" class="btn btn-icon btn-sm btn-outline-secondary" title="Duplicate Campaign" onclick="return confirm('Duplicate this campaign?')"><i class="bi bi-copy"></i></a>
                <!-- Open in Native Platform -->
                <?php if ($nativeUrl !== '#'): ?>
                  <a href="<?= $nativeUrl ?>" target="_blank" rel="noopener" class="btn btn-icon btn-sm btn-outline-dark" title="Open in <?= e($c['platform_name']) ?> Ad Manager"><i class="bi bi-box-arrow-up-right"></i></a>
                <?php endif; ?>
                <!-- Delete -->
                <a href="campaigns.php?action=delete&id=<?= $c['id'] ?>" class="btn btn-icon btn-sm btn-outline-danger" title="Delete Campaign" onclick="return confirm('Are you sure you want to delete this campaign?')"><i class="bi bi-trash"></i></a>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if(empty($campaigns)): ?>
          <tr><td colspan="11" class="text-center py-5 text-muted">
            <i class="bi bi-collection" style="font-size:2rem;opacity:.3;display:block;margin-bottom:8px"></i>
            No campaigns found. <a href="campaign_studio.php" class="text-primary fw-semibold">Launch your first campaign in Studio →</a>
          </td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>

      <?php if($totalPages > 1): ?>
      <div class="px-4 py-3 border-top d-flex justify-content-between align-items-center">
        <small class="text-muted">Page <?= $page ?> of <?= $totalPages ?></small>
        <div class="d-flex gap-1">
          <?php for($p=1;$p<=$totalPages;$p++): ?>
          <a href="?page=<?= $p ?>&search=<?= urlencode($search) ?>&platform=<?= urlencode($platform) ?>&status=<?= urlencode($status) ?>"
             class="btn btn-sm <?= $p===$page?'btn-primary':'btn-outline-secondary' ?>"><?= $p ?></a>
          <?php endfor; ?>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
