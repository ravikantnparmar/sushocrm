<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

header('Content-Type: application/json');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

// Only logged in administrators / super users have access to master data
if (!isAdmin()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized access. Full access to Master Data is restricted to Super Users and Administrators.']);
    exit;
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$table  = $_GET['table']  ?? $_POST['table']  ?? '';
$pdo    = db();

// Master table registry with column metadata
$allowedMasters = [
    // CRM & Leads
    'lead_statuses'       => ['col' => 'status_name',    'label' => 'Lead Statuses',           'group' => 'CRM & Leads',         'has_color' => true,  'desc' => 'Lifecycle pipeline stages for leads and inquiries from initial contact to won/lost.'],
    'lead_priorities'     => ['col' => 'priority_name',  'label' => 'Lead Priorities',         'group' => 'CRM & Leads',         'has_color' => true,  'desc' => 'Urgency and priority classifications (Cold, Warm, Hot, Qualified, Urgent).'],
    'lead_sources'        => ['col' => 'source_name',    'label' => 'Lead Sources',            'group' => 'CRM & Leads',         'has_color' => true,  'desc' => 'Acquisition channels such as Digital Ads, Architect Referrals, Exhibitions.'],
    'lead_types'          => ['col' => 'type_name',      'label' => 'Lead Types',              'group' => 'CRM & Leads',         'has_color' => true,  'desc' => 'Inquiry origin types such as Website, Instagram, Dealer Network.'],
    'site_stages'         => ['col' => 'stage_name',     'label' => 'Site Stages',             'group' => 'CRM & Leads',         'has_color' => false, 'desc' => 'Construction and site readiness levels (Blueprint, Modular, Flooring, etc.).'],
    'project_types'       => ['col' => 'type_name',      'label' => 'Project Types',           'group' => 'CRM & Leads',         'has_color' => false, 'desc' => 'Property classifications (Residential, Commercial, Turnkey, Hospitality).'],
    'lead_product_types'  => ['col' => 'type_name',      'label' => 'Product Scopes',          'group' => 'CRM & Leads',         'has_color' => false, 'desc' => 'Scope contracts (Bespoke, Turnkey, Supply Only, Labour Only).'],
    'sales_stages'        => ['col' => 'stage_name',     'label' => 'Sales Stages',            'group' => 'CRM & Leads',         'has_color' => false, 'desc' => 'Progress milestones through sales negotiation and final contract signing.'],

    // Products & Inventory
    'interested_products' => ['col' => 'product_name',   'label' => 'Interested Products',     'group' => 'Products & Catalog',  'has_color' => false, 'desc' => 'Items of client interest (Cabinets, Mirrors, Kitchen, Wardrobes, etc.).'],
    'product_categories'  => ['col' => 'name',           'label' => 'Product Categories',      'group' => 'Products & Catalog',  'has_color' => false, 'desc' => 'Inventory classifications for catalog items and service packages.'],

    // Contacts & Companies
    'contact_types'       => ['col' => 'type_name',      'label' => 'Contact Designations',    'group' => 'Companies & Contacts','has_color' => false, 'desc' => 'Professional roles (Architect, Interior Designer, Builder, Contractor).'],
    'company_types'       => ['col' => 'type_name',      'label' => 'Company Types',           'group' => 'Companies & Contacts','has_color' => false, 'desc' => 'Legal entity forms (Pvt Ltd, LLP, Partnership, Proprietorship).'],
    'industry_types'      => ['col' => 'type_name',      'label' => 'Industry Types',          'group' => 'Companies & Contacts','has_color' => false, 'desc' => 'Business domains (Manufacturing, Construction, Hospitality, Real Estate).'],
    'business_categories' => ['col' => 'category_name',  'label' => 'Business Categories',     'group' => 'Companies & Contacts','has_color' => false, 'desc' => 'Trade models (B2B, B2C, D2C, Export, Import, B2G).'],
    'company_statuses'    => ['col' => 'status_name',    'label' => 'Company Statuses',        'group' => 'Companies & Contacts','has_color' => true,  'desc' => 'Relationship state with corporate accounts (Active, Prospect, Blacklisted).'],

    // Customer Masters
    'customer_types'      => ['col' => 'type_name',      'label' => 'Customer Types',          'group' => 'Customers & Billing', 'has_color' => false, 'desc' => 'Client relationship types (Dealer, Corporate Client, Retail, End User).'],
    'address_types'       => ['col' => 'type_name',      'label' => 'Address Types',           'group' => 'Customers & Billing', 'has_color' => false, 'desc' => 'Premises classifications (Site, Billing, Shipping, Warehouse, Office).'],

    // Meetings & Follow-ups
    'meeting_types'       => ['col' => 'type_name',      'label' => 'Meeting Types',           'group' => 'Visits & Meetings',   'has_color' => false, 'desc' => 'Interaction methods (Site Visit, Office Meeting, Virtual, Telephonic).'],
    'meeting_statuses'    => ['col' => 'status_name',    'label' => 'Meeting Statuses',        'group' => 'Visits & Meetings',   'has_color' => true,  'desc' => 'Appointment lifecycle (Scheduled, Completed, Postponed, Cancelled).'],

    // Finance & Org
    'expense_categories'  => ['col' => 'name',           'label' => 'Expense Categories',      'group' => 'Finance & Org',       'has_color' => false, 'desc' => 'Operating and administrative expense heads.'],
    'branches'            => ['col' => 'name',           'label' => 'Branch Offices',          'group' => 'Finance & Org',       'has_color' => false, 'desc' => 'Company operating locations, regional branches, and head office.', 'is_branch' => true],
];

if (!array_key_exists($table, $allowedMasters)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid master table identifier.']);
    exit;
}

$meta = $allowedMasters[$table];
$col  = $meta['col'];

// Ensure table exists and columns are verified
function ensureTableAndColumns(PDO $pdo, string $table, array $meta): array {
    try {
        $pdo->query("SELECT 1 FROM `{$table}` LIMIT 1");
    } catch (Exception $e) {
        $col = $meta['col'];
        $pdo->exec("CREATE TABLE IF NOT EXISTS `{$table}` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `{$col}` VARCHAR(191) NOT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }

    $stmt = $pdo->query("SHOW COLUMNS FROM `{$table}`");
    $dbCols = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if (!in_array('sort_order', $dbCols)) {
        try {
            $pdo->exec("ALTER TABLE `{$table}` ADD COLUMN `sort_order` INT DEFAULT 0");
            $dbCols[] = 'sort_order';
        } catch (Exception $e) {}
    }
    if (!in_array('is_active', $dbCols)) {
        try {
            $pdo->exec("ALTER TABLE `{$table}` ADD COLUMN `is_active` TINYINT(1) DEFAULT 1");
            $dbCols[] = 'is_active';
        } catch (Exception $e) {}
    }
    if (!in_array('description', $dbCols)) {
        try {
            $pdo->exec("ALTER TABLE `{$table}` ADD COLUMN `description` TEXT DEFAULT NULL");
            $dbCols[] = 'description';
        } catch (Exception $e) {}
    }
    if (!empty($meta['has_color']) && !in_array('color_code', $dbCols)) {
        try {
            $pdo->exec("ALTER TABLE `{$table}` ADD COLUMN `color_code` VARCHAR(20) DEFAULT '#64748b'");
            $dbCols[] = 'color_code';
        } catch (Exception $e) {}
    }
    if (!empty($meta['is_branch'])) {
        if (!in_array('code', $dbCols)) {
            try { $pdo->exec("ALTER TABLE `{$table}` ADD COLUMN `code` VARCHAR(50) DEFAULT NULL"); $dbCols[] = 'code'; } catch (Exception $e) {}
        }
        if (!in_array('city', $dbCols)) {
            try { $pdo->exec("ALTER TABLE `{$table}` ADD COLUMN `city` VARCHAR(100) DEFAULT NULL"); $dbCols[] = 'city'; } catch (Exception $e) {}
        }
        if (!in_array('state', $dbCols)) {
            try { $pdo->exec("ALTER TABLE `{$table}` ADD COLUMN `state` VARCHAR(100) DEFAULT NULL"); $dbCols[] = 'state'; } catch (Exception $e) {}
        }
    }

    return $dbCols;
}

$dbCols = ensureTableAndColumns($pdo, $table, $meta);

// Cascade update function when a master name is modified
function cascadeMasterRename(PDO $pdo, string $table, string $oldName, string $newName): void {
    if (empty($oldName) || empty($newName) || $oldName === $newName) {
        return;
    }

    try {
        switch ($table) {
            case 'lead_statuses':
                $pdo->prepare("UPDATE leads SET lead_status = ? WHERE lead_status = ?")->execute([$newName, $oldName]);
                try { $pdo->prepare("UPDATE lead_status_logs SET old_status = ? WHERE old_status = ?")->execute([$newName, $oldName]); } catch(Exception $e){}
                try { $pdo->prepare("UPDATE lead_status_logs SET new_status = ? WHERE new_status = ?")->execute([$newName, $oldName]); } catch(Exception $e){}
                try { $pdo->prepare("UPDATE lead_meetings SET lead_status = ? WHERE lead_status = ?")->execute([$newName, $oldName]); } catch(Exception $e){}
                try { $pdo->prepare("UPDATE prospects SET status = ? WHERE status = ?")->execute([$newName, $oldName]); } catch(Exception $e){}
                break;

            case 'lead_priorities':
                $pdo->prepare("UPDATE leads SET lead_priority = ? WHERE lead_priority = ?")->execute([$newName, $oldName]);
                try { $pdo->prepare("UPDATE prospects SET priority = ? WHERE priority = ?")->execute([$newName, $oldName]); } catch(Exception $e){}
                break;

            case 'lead_sources':
                $pdo->prepare("UPDATE leads SET lead_source = ? WHERE lead_source = ?")->execute([$newName, $oldName]);
                try { $pdo->prepare("UPDATE prospects SET source = ? WHERE source = ?")->execute([$newName, $oldName]); } catch(Exception $e){}
                break;

            case 'lead_types':
                $pdo->prepare("UPDATE leads SET lead_type = ? WHERE lead_type = ?")->execute([$newName, $oldName]);
                break;

            case 'site_stages':
                $pdo->prepare("UPDATE leads SET site_stage = ? WHERE site_stage = ?")->execute([$newName, $oldName]);
                break;

            case 'project_types':
                $pdo->prepare("UPDATE leads SET project_type = ? WHERE project_type = ?")->execute([$newName, $oldName]);
                try { $pdo->prepare("UPDATE projects SET project_type = ? WHERE project_type = ?")->execute([$newName, $oldName]); } catch(Exception $e){}
                break;

            case 'lead_product_types':
                $pdo->prepare("UPDATE leads SET product_type = ? WHERE product_type = ?")->execute([$newName, $oldName]);
                break;

            case 'contact_types':
                try { $pdo->prepare("UPDATE lead_contacts SET designation = ? WHERE designation = ?")->execute([$newName, $oldName]); } catch(Exception $e){}
                try { $pdo->prepare("UPDATE lead_contacts SET contact_type = ? WHERE contact_type = ?")->execute([$newName, $oldName]); } catch(Exception $e){}
                try { $pdo->prepare("UPDATE contacts SET designation = ? WHERE designation = ?")->execute([$newName, $oldName]); } catch(Exception $e){}
                try { $pdo->prepare("UPDATE contacts SET contact_type = ? WHERE contact_type = ?")->execute([$newName, $oldName]); } catch(Exception $e){}
                break;

            case 'company_types':
                $pdo->prepare("UPDATE leads SET company_type = ? WHERE company_type = ?")->execute([$newName, $oldName]);
                break;

            case 'industry_types':
                $pdo->prepare("UPDATE leads SET industry_type = ? WHERE industry_type = ?")->execute([$newName, $oldName]);
                try { $pdo->prepare("UPDATE customers SET industry_type = ? WHERE industry_type = ?")->execute([$newName, $oldName]); } catch(Exception $e){}
                break;

            case 'business_categories':
                try { $pdo->prepare("UPDATE customers SET business_category = ? WHERE business_category = ?")->execute([$newName, $oldName]); } catch(Exception $e){}
                try { $pdo->prepare("UPDATE leads SET business_category = ? WHERE business_category = ?")->execute([$newName, $oldName]); } catch(Exception $e){}
                break;

            case 'company_statuses':
                $pdo->prepare("UPDATE leads SET company_status = ? WHERE company_status = ?")->execute([$newName, $oldName]);
                break;

            case 'customer_types':
                try { $pdo->prepare("UPDATE customers SET customer_type = ? WHERE customer_type = ?")->execute([$newName, $oldName]); } catch(Exception $e){}
                break;

            case 'address_types':
                try { $pdo->prepare("UPDATE lead_addresses SET address_type = ? WHERE address_type = ?")->execute([$newName, $oldName]); } catch(Exception $e){}
                try { $pdo->prepare("UPDATE customer_addresses SET address_type = ? WHERE address_type = ?")->execute([$newName, $oldName]); } catch(Exception $e){}
                break;

            case 'meeting_types':
                try { $pdo->prepare("UPDATE lead_meetings SET meeting_type = ? WHERE meeting_type = ?")->execute([$newName, $oldName]); } catch(Exception $e){}
                break;

            case 'meeting_statuses':
                try { $pdo->prepare("UPDATE lead_meetings SET meeting_status = ? WHERE meeting_status = ?")->execute([$newName, $oldName]); } catch(Exception $e){}
                try { $pdo->prepare("UPDATE lead_meetings SET status = ? WHERE status = ?")->execute([$newName, $oldName]); } catch(Exception $e){}
                break;

            case 'branches':
                try { $pdo->prepare("UPDATE employees SET branch = ? WHERE branch = ?")->execute([$newName, $oldName]); } catch(Exception $e){}
                try { $pdo->prepare("UPDATE users SET primary_branch = ? WHERE primary_branch = ?")->execute([$newName, $oldName]); } catch(Exception $e){}
                break;
        }
    } catch (Exception $e) {
        // Log cascade failure silently without crashing master update
        error_log("Cascade update failed for table {$table}: " . $e->getMessage());
    }
}

try {
    switch ($action) {
        case 'list':
            $orderClause = in_array('sort_order', $dbCols) ? "ORDER BY sort_order ASC, id ASC" : "ORDER BY `{$col}` ASC, id ASC";
            $stmt = $pdo->query("SELECT * FROM `{$table}` {$orderClause}");
            $data = $stmt->fetchAll();
            echo json_encode([
                'success' => true,
                'data' => $data,
                'meta' => $meta,
                'columns' => $dbCols,
                'is_admin' => true
            ]);
            break;

        case 'save':
            $id    = !empty($_POST['id']) ? (int)$_POST['id'] : null;
            $name  = sanitize($_POST['name'] ?? '');
            if (empty($name)) {
                echo json_encode(['success' => false, 'message' => 'Name value is required.']);
                exit;
            }

            // Build payload dynamically based strictly on columns verified in database
            $fields = [$col => $name];

            if (in_array('color_code', $dbCols) && isset($_POST['color_code'])) {
                $color = sanitize($_POST['color_code']);
                $fields['color_code'] = !empty($color) ? $color : '#64748b';
            }
            if (in_array('sort_order', $dbCols)) {
                $fields['sort_order'] = (int)($_POST['sort_order'] ?? 0);
            }
            if (in_array('is_active', $dbCols)) {
                $fields['is_active'] = isset($_POST['is_active']) ? (int)$_POST['is_active'] : 1;
            }
            if (in_array('description', $dbCols)) {
                $fields['description'] = sanitize($_POST['description'] ?? '');
            }
            if (in_array('code', $dbCols) && isset($_POST['code'])) {
                $fields['code'] = sanitize($_POST['code']);
            }
            if (in_array('city', $dbCols) && isset($_POST['city'])) {
                $fields['city'] = sanitize($_POST['city']);
            }
            if (in_array('state', $dbCols) && isset($_POST['state'])) {
                $fields['state'] = sanitize($_POST['state']);
            }

            if ($id) {
                // Fetch old record to check if name changed for cascading
                $oldStmt = $pdo->prepare("SELECT * FROM `{$table}` WHERE id = ?");
                $oldStmt->execute([$id]);
                $oldRecord = $oldStmt->fetch();
                $oldName = $oldRecord[$col] ?? null;

                // Update
                $setParts = [];
                $params   = [];
                foreach ($fields as $colName => $val) {
                    $setParts[] = "`{$colName}` = ?";
                    $params[]   = $val;
                }
                $params[] = $id;
                $sql = "UPDATE `{$table}` SET " . implode(', ', $setParts) . " WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);

                // Cascade changes to foreign records if name changed
                if ($oldName && $oldName !== $name) {
                    cascadeMasterRename($pdo, $table, $oldName, $name);
                }

                logActivity('masters', 'update', "Updated {$meta['label']}: {$name}", $id);
                echo json_encode([
                    'success' => true,
                    'message' => "{$meta['label']} updated successfully.",
                    'item' => array_merge($fields, ['id' => $id])
                ]);
            } else {
                // Insert
                $colNames = array_keys($fields);
                $placeholders = array_fill(0, count($fields), '?');
                $params = array_values($fields);

                $sql = "INSERT INTO `{$table}` (`" . implode('`, `', $colNames) . "`) VALUES (" . implode(', ', $placeholders) . ")";
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                $newId = (int)$pdo->lastInsertId();

                logActivity('masters', 'create', "Added new {$meta['label']}: {$name}", $newId);
                echo json_encode([
                    'success' => true,
                    'message' => "{$meta['label']} added successfully.",
                    'id' => $newId,
                    'item' => array_merge($fields, ['id' => $newId])
                ]);
            }
            break;

        case 'toggle_status':
            $id = (int)($_POST['id'] ?? 0);
            if (!$id) {
                echo json_encode(['success' => false, 'message' => 'Invalid record ID.']);
                exit;
            }
            if (!in_array('is_active', $dbCols)) {
                echo json_encode(['success' => false, 'message' => 'Active flag is not supported for this table.']);
                exit;
            }

            $current = (int)$pdo->query("SELECT is_active FROM `{$table}` WHERE id = {$id}")->fetchColumn();
            $newStatus = ($current == 1) ? 0 : 1;

            $stmt = $pdo->prepare("UPDATE `{$table}` SET is_active = ? WHERE id = ?");
            $stmt->execute([$newStatus, $id]);

            logActivity('masters', 'toggle_status', "Toggled status on {$table} ID {$id} to " . ($newStatus ? 'active' : 'inactive'), $id);
            echo json_encode([
                'success' => true,
                'is_active' => $newStatus,
                'message' => ($newStatus ? 'Record marked Active.' : 'Record marked Inactive.')
            ]);
            break;

        case 'delete':
            $id = (int)($_POST['id'] ?? 0);
            if (!$id) {
                echo json_encode(['success' => false, 'message' => 'Invalid record ID.']);
                exit;
            }

            if (in_array('is_active', $dbCols)) {
                $stmt = $pdo->prepare("UPDATE `{$table}` SET is_active = 0 WHERE id = ?");
                $stmt->execute([$id]);
                logActivity('masters', 'deactivate', "Deactivated {$meta['label']} ID {$id}", $id);
                echo json_encode(['success' => true, 'message' => 'Record marked as Inactive.']);
            } else {
                $stmt = $pdo->prepare("DELETE FROM `{$table}` WHERE id = ?");
                $stmt->execute([$id]);
                logActivity('masters', 'delete', "Deleted {$meta['label']} ID {$id}", $id);
                echo json_encode(['success' => true, 'message' => 'Record deleted.']);
            }
            break;

        case 'delete_hard':
            $id = (int)($_POST['id'] ?? 0);
            if (!$id) {
                echo json_encode(['success' => false, 'message' => 'Invalid record ID.']);
                exit;
            }

            $stmt = $pdo->prepare("DELETE FROM `{$table}` WHERE id = ?");
            $stmt->execute([$id]);
            logActivity('masters', 'delete_hard', "Permanently deleted {$meta['label']} ID {$id}", $id);
            echo json_encode(['success' => true, 'message' => 'Record permanently deleted.']);
            break;

        case 'reorder':
            if (!in_array('sort_order', $dbCols)) {
                echo json_encode(['success' => false, 'message' => 'Sort order is not supported on this table.']);
                exit;
            }
            $ids = $_POST['ids'] ?? [];
            if (is_array($ids) && !empty($ids)) {
                $stmt = $pdo->prepare("UPDATE `{$table}` SET sort_order = ? WHERE id = ?");
                foreach ($ids as $order => $id) {
                    $stmt->execute([$order + 1, (int)$id]);
                }
                echo json_encode(['success' => true, 'message' => 'Order updated successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid reorder array.']);
            }
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action parameter: ' . htmlspecialchars($action)]);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database operation error: ' . $e->getMessage()]);
}
