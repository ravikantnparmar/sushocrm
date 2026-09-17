<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

requireLogin();
requireRole(['super_admin', 'admin']);

$pageTitle = 'Master Data Studio — Admin Settings';

// Master data catalog structure
$masterDirectory = [
    'CRM & Pipelines' => [
        'icon' => 'bi-funnel-fill',
        'color' => '#3b82f6',
        'items' => [
            'lead_statuses'      => ['label' => 'Lead Statuses',       'icon' => 'bi-kanban',           'col' => 'status_name',   'has_color' => true,  'desc' => 'Lifecycle pipeline stages for leads and inquiries.'],
            'lead_priorities'    => ['label' => 'Lead Priorities',     'icon' => 'bi-flag-fill',        'col' => 'priority_name', 'has_color' => true,  'desc' => 'Urgency levels (Cold, Warm, Hot, Qualified, Urgent).'],
            'lead_sources'       => ['label' => 'Lead Sources',        'icon' => 'bi-diagram-3-fill',   'col' => 'source_name',   'has_color' => true,  'desc' => 'Acquisition channels (Digital Ads, Referrals, Exhibitions).'],
            'lead_types'         => ['label' => 'Lead Types',          'icon' => 'bi-tags-fill',        'col' => 'type_name',     'has_color' => true,  'desc' => 'Inquiry origin classifications (Website, Instagram, WhatsApp).'],
            'site_stages'        => ['label' => 'Site Stages',         'icon' => 'bi-bricks',           'col' => 'stage_name',    'has_color' => false, 'desc' => 'Site work milestones (Blueprint, Interior, Modular, Flooring).'],
            'project_types'      => ['label' => 'Project Types',       'icon' => 'bi-building-fill',    'col' => 'type_name',     'has_color' => false, 'desc' => 'Property categories (Residential, Commercial, Turnkey).'],
            'lead_product_types' => ['label' => 'Product Scopes',      'icon' => 'bi-layers-fill',      'col' => 'type_name',     'has_color' => false, 'desc' => 'Service scope contracts (Bespoke, Turnkey, Supply Only).'],
            'sales_stages'       => ['label' => 'Sales Stages',        'icon' => 'bi-graph-up-arrow',   'col' => 'stage_name',    'has_color' => false, 'desc' => 'Sales closing stages from inquiry to won contract.'],
        ]
    ],
    'Products & Catalog' => [
        'icon' => 'bi-box-seam-fill',
        'color' => '#8b5cf6',
        'items' => [
            'interested_products'=> ['label' => 'Interested Products', 'icon' => 'bi-cart-check-fill',  'col' => 'product_name',  'has_color' => false, 'desc' => 'Client requirement items (Cabinets, Mirrors, Kitchen, Wardrobe).'],
            'product_categories' => ['label' => 'Product Categories',  'icon' => 'bi-grid-3x3-gap-fill','col' => 'name',          'has_color' => false, 'desc' => 'Inventory & service categories for quotations and products.'],
        ]
    ],
    'Companies & Contacts' => [
        'icon' => 'bi-people-fill',
        'color' => '#06b6d4',
        'items' => [
            'contact_types'      => ['label' => 'Contact Designations','icon' => 'bi-person-badge-fill','col' => 'type_name',    'has_color' => false, 'desc' => 'Professional titles (Architect, Interior Designer, Builder).'],
            'company_types'      => ['label' => 'Company Types',       'icon' => 'bi-buildings-fill',   'col' => 'type_name',     'has_color' => false, 'desc' => 'Legal entities (Private Ltd, LLP, Partnership, Individual).'],
            'industry_types'     => ['label' => 'Industry Types',      'icon' => 'bi-briefcase-fill',   'col' => 'type_name',     'has_color' => false, 'desc' => 'Business domains (Manufacturing, Construction, Real Estate).'],
            'business_categories'=> ['label' => 'Business Categories', 'icon' => 'bi-pie-chart-fill',   'col' => 'category_name', 'has_color' => false, 'desc' => 'Commercial models (B2B, B2C, D2C, Export, Import).'],
            'company_statuses'   => ['label' => 'Company Statuses',    'icon' => 'bi-shield-fill-check','col' => 'status_name',   'has_color' => true,  'desc' => 'Account relationship status (Active, Prospect, Blacklisted).'],
        ]
    ],
    'Customers & Billing' => [
        'icon' => 'bi-person-lines-fill',
        'color' => '#10b981',
        'items' => [
            'customer_types'     => ['label' => 'Customer Types',      'icon' => 'bi-person-hearts',    'col' => 'type_name',     'has_color' => false, 'desc' => 'Customer tier classifications (Dealer, Retail, Corporate, End User).'],
            'address_types'      => ['label' => 'Address Types',       'icon' => 'bi-geo-alt-fill',     'col' => 'type_name',     'has_color' => false, 'desc' => 'Premises classifications (Site Address, Office, Billing, Warehouse).'],
        ]
    ],
    'Visits & Meetings' => [
        'icon' => 'bi-calendar2-check-fill',
        'color' => '#f59e0b',
        'items' => [
            'meeting_types'      => ['label' => 'Meeting Types',       'icon' => 'bi-chat-dots-fill',   'col' => 'type_name',     'has_color' => false, 'desc' => 'Discussion types (Site Visit, Office Meeting, Virtual, Telephonic).'],
            'meeting_statuses'   => ['label' => 'Meeting Statuses',    'icon' => 'bi-clock-fill',       'col' => 'status_name',   'has_color' => true,  'desc' => 'Meeting outcomes (Scheduled, Completed, Postponed, Cancelled).'],
        ]
    ],
    'Finance & Org' => [
        'icon' => 'bi-bank2',
        'color' => '#ef4444',
        'items' => [
            'expense_categories' => ['label' => 'Expense Categories',  'icon' => 'bi-cash-stack',       'col' => 'name',          'has_color' => false, 'desc' => 'Accounts and expenditure heads for financial tracking.'],
            'branches'           => ['label' => 'Branch Offices',      'icon' => 'bi-building-gear',    'col' => 'name',          'has_color' => false, 'desc' => 'Company branch locations and regional operational hubs.', 'is_branch' => true],
        ]
    ],
];

// Flat lookup of all masters
$flatMasters = [];
foreach ($masterDirectory as $groupName => $grp) {
    foreach ($grp['items'] as $tbl => $item) {
        $flatMasters[$tbl] = array_merge($item, ['group' => $groupName, 'table' => $tbl]);
    }
}

include __DIR__ . '/../../includes/header.php';
?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>

<div class="main-content">
  <div class="topbar">
    <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
    <div class="topbar-title">Master Data Studio</div>
  </div>

  <div class="page-content">
    <!-- Floating Notification Toast -->
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1090;">
      <div id="masterToast" class="toast align-items-center border-0 shadow-lg text-white" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
          <div class="toast-body d-flex align-items-center gap-2 py-3 px-3 fs-6">
            <i class="bi bi-check-circle-fill fs-5" id="toastIcon"></i>
            <span id="toastMsg">Operation successful.</span>
          </div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
      </div>
    </div>

    <!-- Standard Page Header -->
    <div class="page-header mb-4">
      <div class="page-header-left">
        <div class="d-flex align-items-center gap-2 mb-1">
          <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 font-monospace small">
            <i class="bi bi-shield-check me-1"></i>Super User Full Access
          </span>
          <span class="text-muted small">• Admin Settings</span>
        </div>
        <h1>Master Data Studio</h1>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/modules/dashboard/index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/modules/settings/index.php">Admin Settings</a></li>
            <li class="breadcrumb-item active">Master Data Studio</li>
          </ol>
        </nav>
      </div>
      <div class="page-header-right d-flex align-items-center gap-2">
        <a href="<?= BASE_URL ?>/modules/settings/index.php" class="btn btn-outline-secondary btn-sm px-3 shadow-sm rounded-pill">
          <i class="bi bi-gear-fill me-1"></i>Settings Hub
        </a>
      </div>
    </div>

    <!-- Two-Column Workspace -->
    <div class="row g-4 align-items-start">
      <!-- Left Master Selector (Directory) -->
      <div class="col-xl-3 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
          <div class="p-3 border-bottom bg-light">
            <div class="position-relative">
              <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
              <input type="text" id="masterDirectorySearch" class="form-control form-control-sm ps-5 rounded-pill border-secondary-subtle" 
                     placeholder="Search masters (e.g. status, stage)..." onkeyup="filterDirectory(this.value)">
            </div>
          </div>

          <div class="directory-scroll-list" style="max-height: calc(100vh - 250px); overflow-y: auto;">
            <?php foreach ($masterDirectory as $groupName => $grp): ?>
            <div class="directory-group mb-1">
              <div class="directory-group-header px-3 py-2 text-uppercase fw-bold text-muted d-flex align-items-center justify-content-between" style="font-size: 0.68rem; letter-spacing: 0.08em; background: #f8fafc;">
                <span><?= e($groupName) ?></span>
                <span class="badge rounded-pill bg-secondary-subtle text-secondary" style="font-size: 0.65rem;"><?= count($grp['items']) ?></span>
              </div>
              <div class="directory-items-wrapper">
                <?php foreach ($grp['items'] as $tbl => $item): ?>
                <button type="button" 
                        class="directory-item w-100 text-start border-0 bg-transparent px-3 py-2 d-flex align-items-center justify-content-between transition-all"
                        id="nav-<?= $tbl ?>"
                        data-table="<?= $tbl ?>"
                        data-search="<?= e(strtolower($item['label'] . ' ' . $groupName . ' ' . $item['desc'])) ?>"
                        onclick="selectMaster('<?= $tbl ?>')">
                  <div class="d-flex align-items-center gap-2 overflow-hidden">
                    <span class="directory-icon-wrap rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 28px; height: 28px; background: rgba(67, 97, 238, 0.08); color: var(--primary);">
                      <i class="bi <?= $item['icon'] ?> small"></i>
                    </span>
                    <span class="directory-label fw-medium text-dark text-truncate" style="font-size: 0.83rem;">
                      <?= e($item['label']) ?>
                    </span>
                  </div>
                  <span class="badge rounded-pill bg-light text-muted border font-monospace count-badge" id="dir-count-<?= $tbl ?>" style="font-size: 0.7rem;">-</span>
                </button>
                <?php endforeach; ?>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- Right Master Data Viewport & Grid -->
      <div class="col-xl-9 col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
          <!-- Viewport Header -->
          <div class="p-3 p-md-4 border-bottom bg-white d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
              <div class="active-master-icon rounded-4 d-flex align-items-center justify-content-center shadow-sm" id="activeIconWrap" style="width: 48px; height: 48px; background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); color: white;">
                <i class="bi bi-kanban fs-4" id="activeIcon"></i>
              </div>
              <div>
                <div class="d-flex align-items-center gap-2">
                  <h2 class="h5 fw-bold text-dark mb-0" id="activeTitle">Lead Statuses</h2>
                  <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 font-monospace" id="activeBadgeCount" style="font-size: 0.72rem;">0 Records</span>
                </div>
                <p class="text-muted small mb-0 mt-1" id="activeDesc">Lifecycle pipeline stages for leads and inquiries.</p>
              </div>
            </div>

            <!-- Primary Create Button -->
            <button type="button" class="btn btn-primary px-4 py-2 rounded-pill fw-semibold shadow-sm d-flex align-items-center gap-2" id="btnAddRecord" onclick="openAddModal()">
              <i class="bi bi-plus-lg fs-6"></i>
              <span id="btnAddLabel">Add Lead Status</span>
            </button>
          </div>

          <!-- Filter & Search Toolbar -->
          <div class="px-3 px-md-4 py-2 border-bottom bg-light d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 360px;">
              <div class="input-group input-group-sm">
                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-funnel"></i></span>
                <input type="text" id="gridQuickSearch" class="form-control border-start-0 ps-0" placeholder="Filter current list..." onkeyup="filterGridRows(this.value)">
              </div>
            </div>

            <div class="d-flex align-items-center gap-2">
              <div class="btn-group btn-group-sm shadow-0" role="group">
                <input type="radio" class="btn-check" name="statusFilter" id="filterAll" autocomplete="off" checked onchange="applyStatusFilter('all')">
                <label class="btn btn-outline-secondary px-2" for="filterAll">All</label>

                <input type="radio" class="btn-check" name="statusFilter" id="filterActive" autocomplete="off" onchange="applyStatusFilter('active')">
                <label class="btn btn-outline-secondary px-2" for="filterActive">Active</label>

                <input type="radio" class="btn-check" name="statusFilter" id="filterInactive" autocomplete="off" onchange="applyStatusFilter('inactive')">
                <label class="btn btn-outline-secondary px-2" for="filterInactive">Inactive</label>
              </div>

              <button class="btn btn-sm btn-light border" title="Refresh Table" onclick="loadActiveMaster(true)">
                <i class="bi bi-arrow-clockwise"></i>
              </button>
            </div>
          </div>

          <!-- Enterprise Master Data Table -->
          <div class="table-responsive" style="min-height: 380px;">
            <table class="table table-hover align-middle mb-0" id="masterDataTable">
              <thead class="bg-light text-muted" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                <tr>
                  <th width="70" class="ps-4 text-center">ORDER</th>
                  <th id="thName">NAME / VALUE</th>
                  <th id="thMeta">ATTRIBUTES</th>
                  <th id="thDesc">NOTES / DETAILS</th>
                  <th width="120" class="text-center">STATUS</th>
                  <th width="120" class="pe-4 text-end">ACTIONS</th>
                </tr>
              </thead>
              <tbody id="masterTableBody">
                <tr>
                  <td colspan="6" class="text-center py-5 text-muted">
                    <div class="spinner-border spinner-border-sm text-primary mb-2" role="status"></div>
                    <div>Loading master records...</div>
                  </td>
                </tr>
              </tbody>
            </table>

            <!-- Empty State Container -->
            <div id="gridEmptyState" class="text-center py-5 d-none">
              <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light mb-3" style="width: 64px; height: 64px;">
                <i class="bi bi-inbox fs-2 text-muted opacity-50"></i>
              </div>
              <h6 class="fw-bold text-dark mb-1">No Records Found</h6>
              <p class="text-muted small mb-3">No master records match your search or filter criteria.</p>
              <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="openAddModal()">
                <i class="bi bi-plus-lg me-1"></i>Create New Record
              </button>
            </div>
          </div>

          <!-- Viewport Footer -->
          <div class="p-3 border-top bg-light d-flex justify-content-between align-items-center flex-wrap gap-2 text-muted small">
            <div>
              Showing <span class="fw-bold text-dark" id="showingCount">0</span> items in <span class="fw-bold text-dark" id="currentMasterName">Lead Statuses</span>
            </div>
            <div class="d-flex align-items-center gap-1">
              <i class="bi bi-info-circle text-primary"></i>
              <span>All changes persist immediately to database dropdowns.</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ============================================================
     Super User Add / Edit Master Modal
     ============================================================ -->
<div class="modal fade" id="masterEditModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
      <div class="modal-header border-0 px-4 py-3 bg-dark text-white">
        <div class="d-flex align-items-center gap-2">
          <span class="rounded-circle d-flex align-items-center justify-content-center bg-primary text-white" style="width: 28px; height: 28px;">
            <i class="bi bi-pencil-square" id="modalHeaderIcon" style="font-size: 0.85rem;"></i>
          </span>
          <h6 class="modal-title fw-bold mb-0" id="modalTitle">Edit Record</h6>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form id="masterRecordForm" onsubmit="handleFormSubmit(event)">
        <div class="modal-body px-4 py-3">
          <input type="hidden" id="form_table" name="table">
          <input type="hidden" id="form_id" name="id">

          <!-- Name / Label Field -->
          <div class="mb-3">
            <label class="form-label fw-semibold small text-uppercase" id="formNameLabel">Item Name / Title <span class="text-danger">*</span></label>
            <input type="text" class="form-control form-control-lg fs-6" id="form_name" name="name" required placeholder="Enter name">
          </div>

          <!-- Branch Specific Extra Inputs (Code, City, State) -->
          <div id="form_branch_group" style="display: none;">
            <div class="mb-3">
              <label class="form-label fw-semibold small text-uppercase">Branch Code</label>
              <input type="text" class="form-control font-monospace" id="form_code" name="code" placeholder="e.g. BR-BLR, HO-AHM">
            </div>
            <div class="row g-2 mb-3">
              <div class="col-6">
                <label class="form-label fw-semibold small text-uppercase">City</label>
                <input type="text" class="form-control" id="form_city" name="city" placeholder="e.g. Bengaluru">
              </div>
              <div class="col-6">
                <label class="form-label fw-semibold small text-uppercase">State</label>
                <input type="text" class="form-control" id="form_state" name="state" placeholder="e.g. Karnataka">
              </div>
            </div>
          </div>

          <!-- Color Swatch & Palette Section -->
          <div class="mb-3" id="form_color_group" style="display: none;">
            <label class="form-label fw-semibold small text-uppercase">Badge Color Theme</label>
            
            <!-- Quick Preset Color Palette -->
            <div class="d-flex align-items-center gap-2 mb-2 flex-wrap" id="colorPresets">
              <button type="button" class="color-preset-btn" style="background:#3b82f6;" onclick="selectPresetColor('#3b82f6')" title="Blue"></button>
              <button type="button" class="color-preset-btn" style="background:#6366f1;" onclick="selectPresetColor('#6366f1')" title="Indigo"></button>
              <button type="button" class="color-preset-btn" style="background:#10b981;" onclick="selectPresetColor('#10b981')" title="Emerald"></button>
              <button type="button" class="color-preset-btn" style="background:#06b6d4;" onclick="selectPresetColor('#06b6d4')" title="Cyan"></button>
              <button type="button" class="color-preset-btn" style="background:#f59e0b;" onclick="selectPresetColor('#f59e0b')" title="Amber"></button>
              <button type="button" class="color-preset-btn" style="background:#f97316;" onclick="selectPresetColor('#f97316')" title="Orange"></button>
              <button type="button" class="color-preset-btn" style="background:#ef4444;" onclick="selectPresetColor('#ef4444')" title="Red"></button>
              <button type="button" class="color-preset-btn" style="background:#8b5cf6;" onclick="selectPresetColor('#8b5cf6')" title="Purple"></button>
              <button type="button" class="color-preset-btn" style="background:#64748b;" onclick="selectPresetColor('#64748b')" title="Slate"></button>
            </div>

            <div class="d-flex align-items-center gap-2">
              <input type="color" class="form-control form-control-color border-0 rounded-3 shadow-sm p-1" id="form_color_picker" value="#3b82f6" style="width: 48px; height: 38px;">
              <input type="text" class="form-control font-monospace" id="form_color_code" name="color_code" value="#3b82f6" maxlength="7" placeholder="#3b82f6">
            </div>
          </div>

          <!-- Description / Definition Field -->
          <div class="mb-3">
            <label class="form-label fw-semibold small text-uppercase">Definition / Description</label>
            <textarea class="form-control" id="form_description" name="description" rows="2" placeholder="Brief notes or guidelines for this option..."></textarea>
          </div>

          <!-- Sort Order & Active Switch in 2 columns -->
          <div class="row g-3 align-items-center">
            <div class="col-sm-6">
              <label class="form-label fw-semibold small text-uppercase">Sort Order</label>
              <input type="number" class="form-control" id="form_sort_order" name="sort_order" value="0" min="0">
              <div class="form-text small">Lower numbers appear higher.</div>
            </div>
            <div class="col-sm-6 pt-sm-3">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" role="switch" id="form_is_active" name="is_active" value="1" checked>
                <label class="form-check-label fw-semibold small" for="form_is_active">Active & Selectable</label>
              </div>
            </div>
          </div>
        </div>

        <div class="modal-footer border-0 px-4 pb-3 pt-0 gap-2">
          <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm" id="btnSubmitForm">
            <i class="bi bi-check-lg me-1"></i>Save Changes
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<style>
/* Directory Styling */
.directory-item {
  border-radius: 8px;
  margin-bottom: 2px;
  cursor: pointer;
}
.directory-item:hover {
  background: #f1f5f9;
}
.directory-item.active {
  background: rgba(67, 97, 238, 0.1) !important;
  color: var(--primary) !important;
  font-weight: 600;
}
.directory-item.active .directory-label {
  color: var(--primary) !important;
  font-weight: 700;
}
.directory-item.active .directory-icon-wrap {
  background: var(--primary) !important;
  color: #fff !important;
}
.directory-item.active .count-badge {
  background: var(--primary) !important;
  color: #fff !important;
  border-color: var(--primary) !important;
}

/* Color Presets */
.color-preset-btn {
  width: 24px;
  height: 24px;
  border-radius: 50%;
  border: 2px solid #fff;
  box-shadow: 0 1px 3px rgba(0,0,0,0.2);
  transition: transform 0.15s ease;
  cursor: pointer;
}
.color-preset-btn:hover {
  transform: scale(1.2);
}

/* Grid Badges & Controls */
.status-pill-badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 4px 10px;
  border-radius: 9999px;
  font-size: 0.76rem;
  font-weight: 600;
  color: #fff;
  box-shadow: 0 1px 2px rgba(0,0,0,0.1);
}
.grid-active-indicator {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  cursor: pointer;
  padding: 3px 8px;
  border-radius: 9999px;
  font-size: 0.72rem;
  font-weight: 600;
  transition: all 0.15s;
}
.grid-active-indicator.active {
  background: #dcfce7;
  color: #15803d;
}
.grid-active-indicator.inactive {
  background: #f1f5f9;
  color: #64748b;
}

.table > :not(caption) > * > * {
  padding: 0.85rem 0.75rem;
}

.row-inactive {
  opacity: 0.6;
  background-color: #fafbfc;
}
</style>

<script>
const AJAX_URL = '<?= BASE_URL ?>/modules/settings/masters_ajax.php';
const ALL_MASTERS = <?= json_encode($flatMasters) ?>;

let currentTable = 'lead_statuses';
let currentTableData = [];
let currentStatusFilter = 'all';

// Helper to get clean singular label
function getSingularLabel(label) {
  if (!label) return 'Item';
  if (label.endsWith('ies')) return label.slice(0, -3) + 'y';
  if (label.endsWith('es')) return label.slice(0, -2);
  if (label.endsWith('s')) return label.slice(0, -1);
  return label;
}

// Select Master from Left Directory
function selectMaster(table) {
  if (!ALL_MASTERS[table]) return;
  currentTable = table;

  // Update Left Directory Active State
  document.querySelectorAll('.directory-item').forEach(el => el.classList.remove('active'));
  const navItem = document.getElementById('nav-' + table);
  if (navItem) navItem.classList.add('active');

  // Update Viewport Header
  const meta = ALL_MASTERS[table];
  const singular = getSingularLabel(meta.label);

  document.getElementById('activeTitle').textContent = meta.label;
  document.getElementById('currentMasterName').textContent = meta.label;
  document.getElementById('activeDesc').textContent = meta.desc || 'System master data parameters.';
  document.getElementById('btnAddLabel').textContent = 'Add ' + singular;
  document.getElementById('activeIcon').className = 'bi ' + (meta.icon || 'bi-kanban') + ' fs-4';

  // Clear Quick Filter
  document.getElementById('gridQuickSearch').value = '';
  currentStatusFilter = 'all';
  document.getElementById('filterAll').checked = true;

  // Load Table Data
  loadActiveMaster();
}

// Load data for currently active master
function loadActiveMaster(forceToast = false) {
  const tbody = document.getElementById('masterTableBody');
  const emptyState = document.getElementById('gridEmptyState');
  tbody.innerHTML = `
    <tr>
      <td colspan="6" class="text-center py-5 text-muted">
        <div class="spinner-border spinner-border-sm text-primary mb-2" role="status"></div>
        <div>Loading ${escapeHtml(ALL_MASTERS[currentTable]?.label || '')}...</div>
      </td>
    </tr>
  `;
  emptyState.classList.add('d-none');

  fetch(`${AJAX_URL}?action=list&table=${currentTable}&_t=${Date.now()}`, { cache: 'no-store' })
    .then(r => r.json())
    .then(res => {
      if (!res.success) {
        tbody.innerHTML = `<tr><td colspan="6" class="text-danger text-center py-4">${escapeHtml(res.message)}</td></tr>`;
        return;
      }

      currentTableData = res.data || [];

      // Update Directory count & Viewport count
      const countEl = document.getElementById('dir-count-' + currentTable);
      if (countEl) countEl.textContent = currentTableData.length;
      document.getElementById('activeBadgeCount').textContent = `${currentTableData.length} Records`;
      document.getElementById('showingCount').textContent = currentTableData.length;

      renderGridTable();

      if (forceToast) {
        showToast('Table data reloaded.', 'success');
      }
    })
    .catch(err => {
      tbody.innerHTML = `<tr><td colspan="6" class="text-danger text-center py-4">Load error: ${escapeHtml(err.message)}</td></tr>`;
    });
}

// Render data into the grid table based on search and status filter
function renderGridTable() {
  const tbody = document.getElementById('masterTableBody');
  const emptyState = document.getElementById('gridEmptyState');
  const meta = ALL_MASTERS[currentTable] || {};
  const col = meta.col;
  const hasColor = !!meta.has_color;
  const isBranch = !!meta.is_branch;

  const q = document.getElementById('gridQuickSearch').value.toLowerCase().trim();

  let filtered = currentTableData.filter(item => {
    // Status filter
    const isActive = (item.is_active === undefined || item.is_active == 1);
    if (currentStatusFilter === 'active' && !isActive) return false;
    if (currentStatusFilter === 'inactive' && isActive) return false;

    // Search query filter
    if (q) {
      const nameVal = String(item[col] || item.name || '').toLowerCase();
      const descVal = String(item.description || '').toLowerCase();
      const codeVal = String(item.code || '').toLowerCase();
      const cityVal = String(item.city || '').toLowerCase();
      if (!nameVal.includes(q) && !descVal.includes(q) && !codeVal.includes(q) && !cityVal.includes(q)) {
        return false;
      }
    }
    return true;
  });

  document.getElementById('showingCount').textContent = filtered.length;

  if (filtered.length === 0) {
    tbody.innerHTML = '';
    emptyState.classList.remove('d-none');
    return;
  }

  emptyState.classList.add('d-none');

  tbody.innerHTML = filtered.map((item, idx) => {
    const nameVal = item[col] || item.name || 'Unnamed';
    const isInactive = item.is_active !== undefined && item.is_active == 0;
    const colorVal = item.color_code || '#64748b';
    const sortVal = item.sort_order !== undefined ? item.sort_order : (idx + 1);

    return `
      <tr class="${isInactive ? 'row-inactive' : ''}" data-id="${item.id}">
        <!-- Order -->
        <td class="ps-4 text-center">
          <span class="badge bg-light text-muted border font-monospace" style="font-size:0.75rem;">#${sortVal}</span>
        </td>

        <!-- Name / Value -->
        <td>
          <div class="d-flex align-items-center gap-2">
            ${hasColor ? `
              <span class="status-pill-badge" style="background-color: ${colorVal};">
                ${escapeHtml(nameVal)}
              </span>
            ` : `
              <span class="fw-bold text-dark fs-6">${escapeHtml(nameVal)}</span>
            `}
          </div>
        </td>

        <!-- Attributes / Extra info -->
        <td>
          ${isBranch ? `
            <div class="d-flex align-items-center gap-1">
              ${item.code ? `<span class="badge bg-dark-subtle text-dark border font-monospace">${escapeHtml(item.code)}</span>` : ''}
              ${item.city ? `<span class="small text-muted"><i class="bi bi-geo-alt"></i> ${escapeHtml(item.city)}</span>` : ''}
            </div>
          ` : (hasColor ? `
            <div class="d-flex align-items-center gap-2">
              <span style="display:inline-block; width:12px; height:12px; border-radius:50%; background:${colorVal}; border:1px solid rgba(0,0,0,0.1);"></span>
              <code class="small text-muted">${colorVal}</code>
            </div>
          ` : `<span class="text-muted small">—</span>`)}
        </td>

        <!-- Notes / Description -->
        <td>
          <span class="small text-muted" style="max-width: 280px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
            ${item.description ? escapeHtml(item.description) : '<span class="opacity-30">No definition provided</span>'}
          </span>
        </td>

        <!-- Status Toggle -->
        <td class="text-center">
          <button type="button" class="grid-active-indicator border-0 ${isInactive ? 'inactive' : 'active'}" 
                  onclick="toggleItemStatus(${item.id})" title="Click to toggle status">
            <i class="bi ${isInactive ? 'bi-circle' : 'bi-check-circle-fill'}"></i>
            <span>${isInactive ? 'Inactive' : 'Active'}</span>
          </button>
        </td>

        <!-- Action Buttons -->
        <td class="pe-4 text-end">
          <div class="btn-group btn-group-sm">
            <button type="button" class="btn btn-outline-primary border-0 rounded-circle p-2" title="Edit Record" onclick="openEditModal(${item.id})">
              <i class="bi bi-pencil-fill"></i>
            </button>
            <button type="button" class="btn btn-outline-danger border-0 rounded-circle p-2" title="Delete" onclick="deleteItem(${item.id}, '${escapeHtml(nameVal)}')">
              <i class="bi bi-trash3-fill"></i>
            </button>
          </div>
        </td>
      </tr>
    `;
  }).join('');
}

// Quick search in grid rows
function filterGridRows(val) {
  renderGridTable();
}

// Status tab filter
function applyStatusFilter(status) {
  currentStatusFilter = status;
  renderGridTable();
}

// Directory Search
function filterDirectory(q) {
  const query = q.toLowerCase().trim();
  const items = document.querySelectorAll('.directory-item');
  const groups = document.querySelectorAll('.directory-group');

  groups.forEach(grp => {
    let groupHasMatch = false;
    const grpItems = grp.querySelectorAll('.directory-item');
    grpItems.forEach(item => {
      const searchStr = item.getAttribute('data-search') || '';
      if (!query || searchStr.includes(query)) {
        item.style.display = 'flex';
        groupHasMatch = true;
      } else {
        item.style.display = 'none';
      }
    });
    grp.style.display = groupHasMatch ? 'block' : 'none';
  });
}

// Preset color selection
function selectPresetColor(colorHex) {
  document.getElementById('form_color_picker').value = colorHex;
  document.getElementById('form_color_code').value = colorHex;
}
document.getElementById('form_color_picker')?.addEventListener('input', function() {
  document.getElementById('form_color_code').value = this.value;
});
document.getElementById('form_color_code')?.addEventListener('input', function() {
  if (/^#[0-9a-fA-F]{6}$/.test(this.value)) {
    document.getElementById('form_color_picker').value = this.value;
  }
});

// Open Add Modal
function openAddModal() {
  const meta = ALL_MASTERS[currentTable] || {};
  const singular = getSingularLabel(meta.label);
  const form = document.getElementById('masterRecordForm');
  form.reset();

  document.getElementById('form_table').value = currentTable;
  document.getElementById('form_id').value = '';
  document.getElementById('modalTitle').textContent = 'Add ' + singular;
  document.getElementById('modalHeaderIcon').className = 'bi bi-plus-lg';
  document.getElementById('formNameLabel').innerHTML = `${singular} Name <span class="text-danger">*</span>`;

  // Color Section
  document.getElementById('form_color_group').style.display = meta.has_color ? 'block' : 'none';
  selectPresetColor('#3b82f6');

  // Branch Section
  document.getElementById('form_branch_group').style.display = meta.is_branch ? 'block' : 'none';

  // Default Values
  document.getElementById('form_sort_order').value = currentTableData.length + 1;
  document.getElementById('form_is_active').checked = true;

  const modal = new bootstrap.Modal(document.getElementById('masterEditModal'));
  modal.show();
  setTimeout(() => document.getElementById('form_name').focus(), 300);
}

// Open Edit Modal
function openEditModal(id) {
  const item = currentTableData.find(x => x.id == id);
  if (!item) return;

  const meta = ALL_MASTERS[currentTable] || {};
  const singular = getSingularLabel(meta.label);
  const col = meta.col;

  document.getElementById('form_table').value = currentTable;
  document.getElementById('form_id').value = item.id;
  document.getElementById('modalTitle').textContent = 'Edit ' + singular;
  document.getElementById('modalHeaderIcon').className = 'bi bi-pencil-square';
  document.getElementById('formNameLabel').innerHTML = `${singular} Name <span class="text-danger">*</span>`;

  document.getElementById('form_name').value = item[col] || item.name || '';
  document.getElementById('form_description').value = item.description || '';
  document.getElementById('form_sort_order').value = item.sort_order || 0;
  document.getElementById('form_is_active').checked = (item.is_active === undefined || item.is_active == 1);

  // Color Section
  document.getElementById('form_color_group').style.display = meta.has_color ? 'block' : 'none';
  if (meta.has_color) {
    selectPresetColor(item.color_code || '#64748b');
  }

  // Branch Section
  document.getElementById('form_branch_group').style.display = meta.is_branch ? 'block' : 'none';
  if (meta.is_branch) {
    document.getElementById('form_code').value = item.code || '';
    document.getElementById('form_city').value = item.city || '';
    document.getElementById('form_state').value = item.state || '';
  }

  const modal = new bootstrap.Modal(document.getElementById('masterEditModal'));
  modal.show();
}

// Handle Form Submission (Save)
function handleFormSubmit(e) {
  e.preventDefault();
  const form = document.getElementById('masterRecordForm');
  const btn = document.getElementById('btnSubmitForm');
  const originalHtml = btn.innerHTML;

  btn.disabled = true;
  btn.innerHTML = `<span class="spinner-border spinner-border-sm me-1"></span> Saving...`;

  const fd = new FormData(form);
  fd.append('action', 'save');
  if (!document.getElementById('form_is_active').checked) {
    fd.set('is_active', '0');
  }

  fetch(AJAX_URL, {
    method: 'POST',
    body: fd
  })
    .then(r => r.json())
    .then(res => {
      btn.disabled = false;
      btn.innerHTML = originalHtml;

      if (res.success) {
        bootstrap.Modal.getInstance(document.getElementById('masterEditModal'))?.hide();
        showToast(res.message || 'Saved successfully!', 'success');

        // Immediately update in-memory record so UI updates instantly
        if (res.item && res.item.id) {
          const idx = currentTableData.findIndex(x => x.id == res.item.id);
          if (idx !== -1) {
            currentTableData[idx] = Object.assign({}, currentTableData[idx], res.item);
          } else {
            currentTableData.push(res.item);
          }
          renderGridTable();
        }

        // Fresh sync with database
        loadActiveMaster();

        // Update count badge
        const dirEl = document.getElementById('dir-count-' + currentTable);
        if (dirEl) dirEl.textContent = currentTableData.length;
      } else {
        alert(res.message || 'Operation failed.');
      }
    })
    .catch(err => {
      btn.disabled = false;
      btn.innerHTML = originalHtml;
      alert('Network/Server error: ' + err.message);
    });
}

// Toggle status directly from table row
function toggleItemStatus(id) {
  const fd = new FormData();
  fd.append('action', 'toggle_status');
  fd.append('table', currentTable);
  fd.append('id', id);

  fetch(AJAX_URL, { method: 'POST', body: fd })
    .then(r => r.json())
    .then(res => {
      if (res.success) {
        showToast(res.message || 'Status updated.', 'success');
        const item = currentTableData.find(x => x.id == id);
        if (item) {
          item.is_active = res.is_active;
          renderGridTable();
        }
        loadActiveMaster();
      } else {
        alert(res.message);
      }
    })
    .catch(err => alert('Error: ' + err.message));
}

// Delete item with confirmation
function deleteItem(id, name) {
  if (!confirm(`Are you sure you want to deactivate or remove "${name}"?\n(Deactivated items will no longer appear in new dropdowns but maintain past audit data.)`)) {
    return;
  }

  const fd = new FormData();
  fd.append('action', 'delete');
  fd.append('table', currentTable);
  fd.append('id', id);

  fetch(AJAX_URL, { method: 'POST', body: fd })
    .then(r => r.json())
    .then(res => {
      if (res.success) {
        showToast(res.message || 'Record deactivated.', 'success');
        loadActiveMaster();
      } else {
        alert(res.message);
      }
    })
    .catch(err => alert('Error: ' + err.message));
}

// Toast Alert
function showToast(msg, type = 'success') {
  const toastEl = document.getElementById('masterToast');
  const toastMsg = document.getElementById('toastMsg');
  const toastIcon = document.getElementById('toastIcon');

  toastMsg.textContent = msg;
  toastEl.className = `toast align-items-center border-0 shadow-lg text-white bg-${type === 'success' ? 'success' : 'danger'}`;
  toastIcon.className = `bi ${type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill'} fs-5`;

  const toast = new bootstrap.Toast(toastEl, { delay: 3500 });
  toast.show();
}

function escapeHtml(str) {
  return String(str || '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
}

// Initialize directory counts and load first master
document.addEventListener('DOMContentLoaded', () => {
  // Select default master
  selectMaster('lead_statuses');

  // Asynchronously fetch counts for all items in the directory
  Object.keys(ALL_MASTERS).forEach(tbl => {
    fetch(`${AJAX_URL}?action=list&table=${tbl}`)
      .then(r => r.json())
      .then(res => {
        if (res.success) {
          const el = document.getElementById('dir-count-' + tbl);
          if (el) el.textContent = res.data?.length || 0;
        }
      })
      .catch(() => {});
  });
});
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
