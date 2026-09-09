<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$action = $_GET['action'] ?? 'search';
$q = trim($_GET['q'] ?? '');

try {
    if ($action === 'search') {
        $term = '%' . $q . '%';

        // Search distinct companies across leads and customers
        $sql = "SELECT company_name, 
                       MAX(company_type) as company_type, 
                       MAX(industry_type) as industry_type, 
                       MAX(business_category) as business_category,
                       MAX(company_email) as company_email, 
                       MAX(company_website) as company_website, 
                       MAX(gst_number) as gst_number, 
                       MAX(tin_number) as tin_number,
                       MAX(company_status) as company_status,
                       MAX(city) as city
                FROM (
                    SELECT company_name, company_type, industry_type, business_category, company_email, company_website, gst_number, tin_number, company_status, city
                    FROM leads
                    WHERE company_name IS NOT NULL AND TRIM(company_name) != '' AND company_name LIKE ?
                    UNION ALL
                    SELECT company_name, company_type, industry_type, business_category, company_email, company_website, gst_number, tin_number, company_status, city
                    FROM customers
                    WHERE company_name IS NOT NULL AND TRIM(company_name) != '' AND company_name LIKE ?
                ) as merged_companies
                GROUP BY company_name
                ORDER BY company_name ASC
                LIMIT 20";

        $stmt = db()->prepare($sql);
        $stmt->execute([$term, $term]);
        $companies = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // For each company, compute count of saved addresses
        $results = [];
        foreach ($companies as $comp) {
            $cName = $comp['company_name'];
            $addrCountStmt = db()->prepare("
                SELECT COUNT(*) FROM (
                    SELECT la.address_line1, la.address_line2, la.area, la.city 
                    FROM lead_addresses la 
                    JOIN leads l ON la.lead_id = l.id 
                    WHERE l.company_name = ? AND (la.address_line1 IS NOT NULL OR la.city IS NOT NULL)
                    UNION
                    SELECT ca.address_line1, ca.address_line2, ca.area, ca.city 
                    FROM customer_addresses ca 
                    JOIN customers c ON ca.customer_id = c.id 
                    WHERE c.company_name = ? AND (ca.address_line1 IS NOT NULL OR ca.city IS NOT NULL)
                ) t
            ");
            $addrCountStmt->execute([$cName, $cName]);
            $addrCount = (int)$addrCountStmt->fetchColumn();

            $results[] = [
                'company_name'      => $comp['company_name'],
                'company_type'      => $comp['company_type'] ?? '',
                'industry_type'     => $comp['industry_type'] ?? '',
                'business_category' => $comp['business_category'] ?? '',
                'company_email'     => $comp['company_email'] ?? '',
                'company_website'   => $comp['company_website'] ?? '',
                'gst_number'        => $comp['gst_number'] ?? '',
                'tin_number'        => $comp['tin_number'] ?? '',
                'company_status'    => $comp['company_status'] ?: 'Active',
                'city'              => $comp['city'] ?? '',
                'address_count'     => $addrCount
            ];
        }

        echo json_encode(['status' => 'success', 'results' => $results]);
        exit;
    }

    if ($action === 'details') {
        $companyName = trim($_GET['company_name'] ?? '');
        if ($companyName === '') {
            echo json_encode(['status' => 'error', 'message' => 'Company name required']);
            exit;
        }

        // Get company master details
        $stmt = db()->prepare("
            SELECT company_name, 
                   MAX(company_type) as company_type, 
                   MAX(industry_type) as industry_type, 
                   MAX(business_category) as business_category,
                   MAX(company_email) as company_email, 
                   MAX(company_website) as company_website, 
                   MAX(gst_number) as gst_number, 
                   MAX(tin_number) as tin_number,
                   MAX(company_status) as company_status,
                   MAX(city) as city
            FROM (
                SELECT company_name, company_type, industry_type, business_category, company_email, company_website, gst_number, tin_number, company_status, city
                FROM leads WHERE company_name = ?
                UNION ALL
                SELECT company_name, company_type, industry_type, business_category, company_email, company_website, gst_number, tin_number, company_status, city
                FROM customers WHERE company_name = ?
            ) as merged
            GROUP BY company_name
            LIMIT 1
        ");
        $stmt->execute([$companyName, $companyName]);
        $company = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$company) {
            $company = [
                'company_name' => $companyName,
                'company_type' => '',
                'industry_type' => '',
                'business_category' => '',
                'company_email' => '',
                'company_website' => '',
                'gst_number' => '',
                'tin_number' => '',
                'company_status' => 'Active',
                'city' => ''
            ];
        }

        // Fetch all saved addresses for this company
        $rawAddresses = [];

        // 1. From lead_addresses
        $laStmt = db()->prepare("
            SELECT la.id, la.address_type, la.address_line1, la.address_line2, la.area, la.city, la.state, la.pincode, 
                   la.lat, la.lng, la.google_location, la.google_address, la.google_maps_link, la.is_primary, 'lead' as source
            FROM lead_addresses la
            JOIN leads l ON la.lead_id = l.id
            WHERE l.company_name = ?
            ORDER BY la.is_primary DESC, la.id DESC
        ");
        $laStmt->execute([$companyName]);
        $rawAddresses = array_merge($rawAddresses, $laStmt->fetchAll(PDO::FETCH_ASSOC));

        // 2. From customer_addresses
        $caStmt = db()->prepare("
            SELECT ca.id, ca.address_type, ca.address_line1, ca.address_line2, ca.area, ca.city, ca.state, ca.pincode, 
                   ca.lat, ca.lng, ca.google_location, ca.google_address, ca.google_maps_link, ca.is_primary, 'customer' as source
            FROM customer_addresses ca
            JOIN customers c ON ca.customer_id = c.id
            WHERE c.company_name = ?
            ORDER BY ca.is_primary DESC, ca.id DESC
        ");
        $caStmt->execute([$companyName]);
        $rawAddresses = array_merge($rawAddresses, $caStmt->fetchAll(PDO::FETCH_ASSOC));

        // 3. From leads main table address columns (if any lead didn't have lead_addresses)
        $lMainStmt = db()->prepare("
            SELECT address_line1, address_line2, area, city, state, pincode, 
                   lat, lng, google_location, google_address, google_maps_link, 1 as is_primary, 'lead_main' as source
            FROM leads
            WHERE company_name = ? AND (address_line1 IS NOT NULL OR city IS NOT NULL OR google_address IS NOT NULL)
            ORDER BY id DESC LIMIT 5
        ");
        $lMainStmt->execute([$companyName]);
        $rawAddresses = array_merge($rawAddresses, $lMainStmt->fetchAll(PDO::FETCH_ASSOC));

        // 4. From customers main table address columns
        $cMainStmt = db()->prepare("
            SELECT address_line1, address_line2, area, city, state, pincode, 
                   lat, lng, google_location, google_address, google_maps_link, 1 as is_primary, 'customer_main' as source
            FROM customers
            WHERE company_name = ? AND (address_line1 IS NOT NULL OR city IS NOT NULL OR google_address IS NOT NULL)
            ORDER BY id DESC LIMIT 5
        ");
        $cMainStmt->execute([$companyName]);
        $rawAddresses = array_merge($rawAddresses, $cMainStmt->fetchAll(PDO::FETCH_ASSOC));

        // Deduplicate addresses based on normalized string
        $deduped = [];
        $seenKeys = [];

        foreach ($rawAddresses as $addr) {
            $line1 = trim($addr['address_line1'] ?? '');
            $city  = trim($addr['city'] ?? '');
            $pin   = trim($addr['pincode'] ?? '');
            $gaddr = trim($addr['google_address'] ?? '');

            if ($line1 === '' && $city === '' && $gaddr === '') {
                continue;
            }

            $line2 = trim($addr['address_line2'] ?? '');
            $area  = trim($addr['area'] ?? '');

            // Create signature for deduplication (preserving distinct places)
            $sig = strtolower(preg_replace('/\s+/', ' ', ($line1 ? $line1 : $gaddr) . '|' . $line2 . '|' . $area . '|' . $city . '|' . $pin));
            if (isset($seenKeys[$sig])) {
                continue;
            }
            $seenKeys[$sig] = true;

            $type = $addr['address_type'] ?? 'Office Address';
            if (empty($type)) $type = 'Office Address';

            // Build human-friendly label
            $parts = array_filter([$addr['address_line1'] ?? '', $addr['area'] ?? '', $addr['city'] ?? '', $addr['state'] ?? '']);
            $shortLoc = !empty($parts) ? implode(', ', $parts) : ($addr['google_address'] ?? 'Saved Address');

            $deduped[] = [
                'id'                => $addr['id'] ?? null,
                'address_type'      => $type,
                'address_line1'     => $addr['address_line1'] ?? '',
                'address_line2'     => $addr['address_line2'] ?? '',
                'area'              => $addr['area'] ?? '',
                'city'              => $addr['city'] ?? '',
                'state'             => $addr['state'] ?? '',
                'pincode'           => $addr['pincode'] ?? '',
                'lat'               => $addr['lat'] ?? '',
                'lng'               => $addr['lng'] ?? '',
                'google_location'   => $addr['google_location'] ?? '',
                'google_address'    => $addr['google_address'] ?? '',
                'google_maps_link'  => $addr['google_maps_link'] ?? '',
                'is_primary'        => !empty($addr['is_primary']) ? 1 : 0,
                'label'             => $type . ': ' . $shortLoc,
                'short_location'    => $shortLoc
            ];
        }

        echo json_encode([
            'status'    => 'success',
            'company'   => $company,
            'addresses' => $deduped
        ]);
        exit;
    }

    echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
