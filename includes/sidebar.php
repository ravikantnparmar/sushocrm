<?php
$currentPath = $_SERVER['PHP_SELF'];
if (!function_exists('isActive')) {
    function isActive(string $path): string {
        return strpos($_SERVER['PHP_SELF'], $path) !== false ? 'active' : '';
    }
}
$_sidebarUser = currentUser();
?>
<nav class="sidebar" id="sidebar">
  <!-- Brand -->
  <div class="sidebar-brand">
    <div class="brand-logo">
      <img src="<?= BASE_URL ?>/assets/img/logo.png?v=<?= filemtime(__DIR__ . '/../assets/img/logo.png') ?>" alt="Logo" style="width: 100%; height: 100%; object-fit: contain;">
    </div>
    <div class="brand-text">
      <span class="brand-name"><?= APP_NAME ?></span>
      <span class="brand-tagline"><?= APP_TAGLINE ?></span>
    </div>
    <button class="sidebar-toggle-btn d-lg-none" id="sidebarClose"><i class="bi bi-x-lg"></i></button>
  </div>

  <!-- User Card -->
  <div class="sidebar-user">
    <div class="sidebar-user-avatar">
      <?php if (!empty($_sidebarUser['avatar'])): ?>
        <img src="<?= BASE_URL ?>/<?= e($_sidebarUser['avatar']) ?>" alt="Avatar">
      <?php else: ?>
        <span><?= strtoupper(substr($_sidebarUser['name'] ?? 'U', 0, 1)) ?></span>
      <?php endif; ?>
    </div>
    <div class="sidebar-user-info">
      <span class="user-name"><?= e($_sidebarUser['name'] ?? 'User') ?></span>
      <span class="user-role"><?= ucwords(str_replace('_', ' ', $_sidebarUser['role_slug'] ?? '')) ?></span>
    </div>
  </div>

  <div class="sidebar-menu" id="sortableSidebar">
    <script>
      (function() {
        try {
          var sp = sessionStorage.getItem('crm_sidebar_scroll_top');
          if (sp !== null) {
            var el = document.getElementById('sortableSidebar');
            if (el) el.scrollTop = parseInt(sp, 10) || 0;
          }
        } catch(e) {}
      })();
    </script>
    <?php
    $_sidebarItems = (function() {
        $defaultMenu = [
            ['type' => 'link', 'id' => 'dashboard', 'url' => '/modules/dashboard/index.php', 'icon' => 'bi-speedometer2', 'label' => 'Dashboard', 'match' => '/dashboard/'],
            
            ['type' => 'header', 'id' => 'h_crm', 'label' => 'CRM'],
            ['type' => 'link', 'id' => 'leads', 'url' => '/modules/prospects/index.php', 'icon' => 'bi-funnel-fill', 'label' => 'Opportunities', 'match' => '/prospects/'],
            ['type' => 'link', 'id' => 'customers', 'url' => '/modules/customers/index.php', 'icon' => 'bi-people-fill', 'label' => 'Customers', 'match' => '/customers/'],
            ['type' => 'link', 'id' => 'contacts', 'url' => '/modules/contacts/index.php', 'icon' => 'bi-person-lines-fill', 'label' => 'Contact', 'match' => '/contacts/'],

            ['type' => 'header', 'id' => 'h_sales', 'label' => 'Sales'],
            ['type' => 'link', 'id' => 'quotations', 'url' => '/modules/quotations/index.php', 'icon' => 'bi-file-text-fill', 'label' => 'Quotations', 'match' => '/quotations/'],
            ['type' => 'link', 'id' => 'orders', 'url' => '/modules/orders/index.php', 'icon' => 'bi-cart-fill', 'label' => 'Orders', 'match' => '/orders/'],
            ['type' => 'link', 'id' => 'invoices', 'url' => '/modules/invoices/index.php', 'icon' => 'bi-receipt-cutoff', 'label' => 'Invoices', 'match' => '/invoices/'],

            ['type' => 'header', 'id' => 'h_inventory', 'label' => 'Inventory'],
            ['type' => 'link', 'id' => 'products', 'url' => '/modules/products/index.php', 'icon' => 'bi-box-seam-fill', 'label' => 'Products & Services', 'match' => '/products/'],

            ['type' => 'header', 'id' => 'h_purchase', 'label' => 'Purchase'],
            ['type' => 'link', 'id' => 'vendors', 'url' => '/modules/vendors/index.php', 'icon' => 'bi-truck', 'label' => 'Vendors', 'match' => '/vendors/'],
            ['type' => 'link', 'id' => 'purchases', 'url' => '/modules/purchases/index.php', 'icon' => 'bi-bag-fill', 'label' => 'Purchases', 'match' => '/purchases/'],

            ['type' => 'header', 'id' => 'h_work', 'label' => 'Work Management'],
            ['type' => 'link', 'id' => 'tasks', 'url' => '/modules/tasks/index.php', 'icon' => 'bi-list-task', 'label' => 'Tasks', 'match' => '/tasks/'],
            ['type' => 'link', 'id' => 'projects', 'url' => '/modules/projects/index.php', 'icon' => 'bi-briefcase', 'label' => 'Projects', 'match' => '/projects/'],
            ['type' => 'link', 'id' => 'travels', 'url' => '/modules/travels/index.php', 'icon' => 'bi-airplane-fill', 'label' => 'Travel & Visits', 'match' => '/travels/'],

            ['type' => 'header', 'id' => 'h_finance', 'label' => 'Finance'],
            ['type' => 'link', 'id' => 'payments', 'url' => '/modules/payments/index.php', 'icon' => 'bi-wallet2', 'label' => 'Invoice Payments', 'match' => '/payments/'],
            ['type' => 'link', 'id' => 'receipts', 'url' => '/modules/receipts/index.php', 'icon' => 'bi-receipt', 'label' => 'Receipts', 'match' => '/receipts/'],
            ['type' => 'link', 'id' => 'expenses', 'url' => '/modules/expenses/index.php', 'icon' => 'bi-cash-stack', 'label' => 'Expenses', 'match' => '/expenses/'],

            ['type' => 'header', 'id' => 'h_hr', 'label' => 'HR'],
            ['type' => 'link', 'id' => 'employees', 'url' => '/modules/employees/index.php', 'icon' => 'bi-person-badge-fill', 'label' => 'Employees', 'match' => '/employees/'],
            ['type' => 'link', 'id' => 'attendance', 'url' => '/modules/attendance/index.php', 'icon' => 'bi-calendar-check', 'label' => 'Attendance', 'match' => '/attendance/'],
            ['type' => 'link', 'id' => 'salary', 'url' => '/modules/salary/index.php', 'icon' => 'bi-currency-exchange', 'label' => 'Salary Management', 'match' => '/salary/'],

            ['type' => 'header', 'id' => 'h_social', 'label' => 'Social Hub (Organic)'],
            ['type' => 'link', 'id' => 'soc_overview', 'url' => '/modules/social/index.php', 'icon' => 'bi-share-fill', 'label' => 'Social Overview', 'match' => '/social/index'],
            ['type' => 'link', 'id' => 'soc_composer', 'url' => '/modules/social/composer.php', 'icon' => 'bi-pencil-square', 'label' => 'Post Composer', 'match' => '/social/composer'],
            ['type' => 'link', 'id' => 'soc_calendar', 'url' => '/modules/social/calendar.php', 'icon' => 'bi-calendar3', 'label' => 'Content Calendar', 'match' => '/social/calendar'],
            ['type' => 'link', 'id' => 'soc_inbox', 'url' => '/modules/social/inbox.php', 'icon' => 'bi-chat-left-text-fill', 'label' => 'Social Inbox', 'match' => '/social/inbox'],
            ['type' => 'link', 'id' => 'soc_media', 'url' => '/modules/social/media.php', 'icon' => 'bi-images', 'label' => 'Media Library', 'match' => '/social/media'],
            ['type' => 'link', 'id' => 'soc_analytics', 'url' => '/modules/social/analytics.php', 'icon' => 'bi-graph-up-arrow', 'label' => 'Social Analytics', 'match' => '/social/analytics'],
            ['type' => 'link', 'id' => 'soc_accounts', 'url' => '/modules/social/accounts.php', 'icon' => 'bi-diagram-2', 'label' => 'Connected Channels', 'match' => '/social/accounts'],

            ['type' => 'header', 'id' => 'h_marketing', 'label' => 'Campaign Hub (Paid Ads)'],
            ['type' => 'link', 'id' => 'mkt_dashboard', 'url' => '/modules/marketing/index.php', 'icon' => 'bi-speedometer2', 'label' => 'Executive Dashboard', 'match' => '/marketing/index'],
            ['type' => 'link', 'id' => 'mkt_studio', 'url' => '/modules/marketing/campaign_studio.php', 'icon' => 'bi-lightning-charge-fill', 'label' => 'Campaign Studio', 'match' => '/marketing/campaign_studio'],
            ['type' => 'link', 'id' => 'mkt_campaigns', 'url' => '/modules/marketing/campaigns.php', 'icon' => 'bi-collection-fill', 'label' => 'All Campaigns', 'match' => '/marketing/campaigns'],
            ['type' => 'link', 'id' => 'mkt_performance', 'url' => '/modules/marketing/performance.php', 'icon' => 'bi-graph-up-arrow', 'label' => 'Performance', 'match' => '/marketing/performance'],
            ['type' => 'link', 'id' => 'mkt_attribution', 'url' => '/modules/marketing/attribution.php', 'icon' => 'bi-diagram-3-fill', 'label' => 'Lead Attribution', 'match' => '/marketing/attribution'],
            ['type' => 'link', 'id' => 'mkt_automation', 'url' => '/modules/marketing/automation.php', 'icon' => 'bi-lightning-fill', 'label' => 'Automation', 'match' => '/marketing/automation'],
            ['type' => 'link', 'id' => 'mkt_webhook', 'url' => '/modules/marketing/webhook.php', 'icon' => 'bi-broadcast', 'label' => 'Webhook Engine', 'match' => '/marketing/webhook'],
            ['type' => 'link', 'id' => 'mkt_settings', 'url' => '/modules/marketing/settings.php', 'icon' => 'bi-plug-fill', 'label' => 'Platform Settings', 'match' => '/marketing/settings'],

            ['type' => 'header', 'id' => 'h_reports', 'label' => 'Analytics'],
            ['type' => 'link', 'id' => 'reports', 'url' => '/modules/reports/index.php', 'icon' => 'bi-bar-chart-fill', 'label' => 'Reports', 'match' => '/reports/']
        ];

        if (isAdmin()) {
            $defaultMenu[] = ['type' => 'header', 'id' => 'h_admin', 'label' => 'Admin'];
            $defaultMenu[] = ['type' => 'link', 'id' => 'approvals', 'url' => '/modules/approvals/index.php', 'icon' => 'bi-shield-check', 'label' => 'Approvals', 'match' => '/approvals/'];
            $defaultMenu[] = ['type' => 'link', 'id' => 'users', 'url' => '/modules/settings/users.php', 'icon' => 'bi-person-gear', 'label' => 'Users', 'match' => '/settings/users'];
            $defaultMenu[] = ['type' => 'link', 'id' => 'announcements', 'url' => '/modules/settings/announcements.php', 'icon' => 'bi-megaphone-fill', 'label' => 'Comm. Board', 'match' => '/settings/announcements'];
            $defaultMenu[] = ['type' => 'link', 'id' => 'masters', 'url' => '/modules/settings/masters.php', 'icon' => 'bi-database-fill-gear', 'label' => 'Master Data', 'match' => '/settings/masters'];
            $defaultMenu[] = ['type' => 'link', 'id' => 'settings', 'url' => '/modules/settings/index.php', 'icon' => 'bi-gear-fill', 'label' => 'Settings', 'match' => '/settings/index'];
            $defaultMenu[] = ['type' => 'link', 'id' => 'backup', 'url' => '/modules/settings/backup.php', 'icon' => 'bi-shield-check', 'label' => 'System Backup', 'match' => '/settings/backup'];
            $defaultMenu[] = ['type' => 'link', 'id' => 'activity_logs', 'url' => '/modules/settings/activity-logs.php', 'icon' => 'bi-clock-history', 'label' => 'Activity Logs', 'match' => '/activity-logs'];
        }

        // Convert to associative array for easy lookup
        $menuDict = [];
        foreach ($defaultMenu as $item) {
            $menuDict[$item['id']] = $item;
        }

        // Fetch user preferences for order
        $uid = $_SESSION['user_id'] ?? 0;
        $orderStmt = db()->prepare("SELECT preference_value FROM user_preferences WHERE user_id = ? AND preference_key = 'sidebar_order'");
        $orderStmt->execute([$uid]);
        $savedOrderJson = $orderStmt->fetchColumn();
        $savedOrder = $savedOrderJson ? json_decode($savedOrderJson, true) : null;

        $menu = [];
        if ($savedOrder && is_array($savedOrder)) {
            foreach ($savedOrder as $savedId) {
                if (isset($menuDict[$savedId])) {
                    $menu[] = $menuDict[$savedId];
                    unset($menuDict[$savedId]); // Remove from dict to find remaining
                }
            }
            // Add any new items that weren't in the saved order
            foreach ($menuDict as $item) {
                $menu[] = $item;
            }
        } else {
            $menu = $defaultMenu;
        }

        return $menu;
    })();

    foreach ($_sidebarItems as $_sidebarItem):
    ?>
      <div class="sidebar-sortable-item" data-id="<?= e($_sidebarItem['id']) ?>">
        <?php if ($_sidebarItem['type'] === 'header'): ?>
          <div class="menu-section-title d-flex align-items-center" style="margin-top: 15px;">
            <i class="bi bi-grip-vertical text-muted drag-handle" style="font-size: 1.2rem; cursor: grab; margin-left: -15px; margin-right: 2px;" title="Drag to reorder"></i>
            <span><?= e($_sidebarItem['label']) ?></span>
          </div>
        <?php else: ?>
          <div class="d-flex align-items-center position-relative">
            <i class="bi bi-grip-vertical text-muted drag-handle" style="font-size: 1.2rem; cursor: grab; opacity: 0.6; position: absolute; left: -15px; z-index: 10; padding: 10px 5px;" title="Drag to reorder"></i>
            <a href="<?= BASE_URL . $_sidebarItem['url'] ?>" class="menu-item flex-grow-1 mb-0 <?= isActive($_sidebarItem['match']) ?>">
              <i class="bi <?= $_sidebarItem['icon'] ?>"></i><span class="ms-1"><?= e($_sidebarItem['label']) ?></span>
            </a>
          </div>
        <?php endif; ?>
      </div>
    <?php endforeach;
    unset($_sidebarItems, $_sidebarItem, $_sidebarUser);
    ?>
  </div>
  <script>
    (function() {
      try {
        var sp = sessionStorage.getItem('crm_sidebar_scroll_top');
        if (sp !== null) {
          var el = document.getElementById('sortableSidebar');
          if (el) el.scrollTop = parseInt(sp, 10) || 0;
        }
      } catch(e) {}
    })();
  </script>

  <!-- Security & Logout -->
  <div class="sidebar-footer">
    <a href="<?= BASE_URL ?>/modules/auth/change-password.php" class="menu-item <?= isActive('/auth/change-password') ?>">
      <i class="bi bi-shield-lock"></i><span>Change Password</span>
    </a>
    <a href="<?= BASE_URL ?>/modules/auth/logout.php" class="menu-item menu-item-logout">
      <i class="bi bi-box-arrow-left"></i><span>Logout</span>
    </a>
  </div>

  <script>
  (function() {
    var sb = document.getElementById('sidebar');
    var sm = document.getElementById('sortableSidebar');
    if (!sb || !sm) return;

    var KEY = 'crm_sidebar_scroll_top';
    var isRestoring = false;

    // Apply saved scroll position immediately
    try {
      var saved = sessionStorage.getItem(KEY);
      if (saved !== null) {
        var target = parseInt(saved, 10) || 0;
        isRestoring = true;
        sm.scrollTop = target;
        setTimeout(function() { isRestoring = false; }, 60);
      }
    } catch(e) {}

    // Save position on manual user scroll
    var timer = null;
    sm.addEventListener('scroll', function() {
      if (!isRestoring) {
        clearTimeout(timer);
        timer = setTimeout(function() {
          try { sessionStorage.setItem(KEY, sm.scrollTop); } catch(e) {}
        }, 30);
      }
    }, { passive: true });

    // Capture position immediately on click of any link within the sidebar BEFORE browser navigation
    sb.addEventListener('click', function(e) {
      var link = e.target.closest('a');
      if (link && sm) {
        try { sessionStorage.setItem(KEY, sm.scrollTop); } catch(e) {}
      }
    }, { capture: true, passive: true });
  })();
  </script>
</nav>
