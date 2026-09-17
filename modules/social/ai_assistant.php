<?php
// ============================================================
//  SushobhaCRM — AI Social Media Assistant Backend Endpoint
//  Handles dynamic copy generation, platform optimization,
//  hashtag categorization, text refinement, and scheduling AI.
// ============================================================
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'error' => 'Authentication required']);
    exit;
}

$action = sanitize($_POST['action'] ?? $_GET['action'] ?? '');
$topic = trim($_POST['topic'] ?? '');
$title = trim($_POST['title'] ?? '');
$industry = sanitize($_POST['industry'] ?? 'interior_design');
$tone = sanitize($_POST['tone'] ?? 'professional');
$cta = sanitize($_POST['cta'] ?? 'consultation');
$platform = sanitize($_POST['platform'] ?? 'all');
$inputText = trim($_POST['text'] ?? '');
$refineType = sanitize($_POST['refine_type'] ?? 'grammar');

// ── Industry Hashtag & Keyword Dictionaries ──────────────────────────────
$industryHashtags = [
    'interior_design' => [
        'high_reach' => ['#InteriorDesign', '#Architecture', '#LuxuryHomes', '#HomeDecor', '#ModernLiving', '#DesignInspiration'],
        'niche'      => ['#BespokeInteriors', '#ModularKitchen', '#TurnkeyInteriors', '#StatuarioMarble', '#AcousticPanels', '#CustomJoinery'],
        'community'  => ['#BangaloreHomes', '#IndianArchitects', '#BangaloreInteriors', '#SushobhaInteriors', '#VillaRenovation']
    ],
    'architecture' => [
        'high_reach' => ['#Architecture', '#ArchitecturalDesign', '#ModernArchitecture', '#BuildingDesign', '#FacadeDesign'],
        'niche'      => ['#SustainableArchitecture', '#StructuralEngineering', '#ParametricDesign', '#TurnkeyContracting'],
        'community'  => ['#IndianArchitecture', '#BangaloreArchitects', '#CommercialBuilds', '#DesignBuild']
    ],
    'real_estate' => [
        'high_reach' => ['#RealEstate', '#PropertyForSale', '#LuxuryRealEstate', '#DreamHome', '#InvestmentProperty'],
        'niche'      => ['#PenthouseLiving', '#GatedCommunity', '#UltraLuxuryHomes', '#TurnkeyProperty'],
        'community'  => ['#BangaloreProperties', '#WhitefieldHomes', '#KoramangalaRealEstate', '#IndianRealEstate']
    ],
    'corporate' => [
        'high_reach' => ['#BusinessGrowth', '#CorporateDesign', '#WorkspaceDesign', '#CommercialRealEstate', '#OfficeInteriors'],
        'niche'      => ['#ErgonomicWorkplace', '#AcousticSolutions', '#OfficeFitout', '#TurnkeyCorporate'],
        'community'  => ['#BangaloreTechParks', '#StartupOffice', '#ModernWorkplace', '#B2BContracting']
    ],
    'general' => [
        'high_reach' => ['#Innovation', '#QualityCraft', '#DesignExcellence', '#CustomerFirst', '#BrandStory'],
        'niche'      => ['#BespokeCraftsmanship', '#TurnkeyDelivery', '#PremiumService', '#CraftedWithPassion'],
        'community'  => ['#MakeInIndia', '#BangaloreBusiness', '#LocalCraft', '#SushobhaSolutions']
    ]
];

// Determine active hashtag set
$activeTags = $industryHashtags[$industry] ?? $industryHashtags['interior_design'];

// ── Dynamic Heuristic NLP Content Generator ──────────────────────────────
function generateAIContent(string $topic, string $title, string $tone, string $cta, string $industry): array {
    $cleanTopic = $topic ?: $title ?: 'our latest bespoke architectural and interior design project';
    $cleanTitle = $title ?: 'Exclusive Project Showcase';

    // Tone voice modulators
    $toneAdjectives = [
        'professional'  => ['meticulously engineered', 'uncompromising precision', 'seamless architectural execution', 'industry benchmark'],
        'promotional'   => ['exclusive limited-time offer', 'transform your space today', 'unmatched luxury at exceptional value', 'instant upgrade'],
        'storytelling'  => ['from visionary concept to timeless reality', 'every corner tells a unique story', 'crafted with devotion and soul', 'a sanctuary of calm'],
        'conversational'=> ['we are beyond excited to share this', 'take a closer look with us', 'what do you think of this setup', 'let’s talk design'],
        'punchy'        => ['bold elegance', 'zero compromise', 'crafted to perfection', 'delivered turn-key']
    ];
    $adj = $toneAdjectives[$tone] ?? $toneAdjectives['professional'];

    // CTA phrase mapping
    $ctaPhrases = [
        'consultation' => 'Book your complimentary 3D site consultation with our lead designers today.',
        'call'         => 'Call us or WhatsApp +91 98985 49909 for direct project inquiries.',
        'comment'      => 'Drop your thoughts in the comments below! What is your favorite element?',
        'link'         => 'Explore our full project portfolio via the link in our bio.',
        'quote'        => 'Request a customized turnkey quotation tailored to your exact floor plan.'
    ];
    $ctaText = $ctaPhrases[$cta] ?? $ctaPhrases['consultation'];

    // ── Generate 3 Creative Variations ──────────────────────────────────
    $variation1 = [
        'id' => 'v1',
        'title' => 'Variation A &bull; Storytelling & Aesthetic Craft',
        'badge' => 'Storytelling',
        'summary' => "✨ Every remarkable space begins with a distinct narrative.\n\n" .
            "With \"{$cleanTitle}\", our team embraced {$adj[0]} craftsmanship to balance functional brilliance with {$adj[1]}.\n\n" .
            "Focusing on {$cleanTopic}, every detail was tailored to elevate everyday living into an extraordinary experience.\n\n" .
            "{$ctaText}"
    ];

    $variation2 = [
        'id' => 'v2',
        'title' => 'Variation B &bull; Value & Performance Driven',
        'badge' => 'Promotional',
        'summary' => "🚀 Elevating the standard for modern bespoke turnkey execution: {$cleanTitle}.\n\n" .
            "Key Highlights:\n" .
            "✔ Engineered with {$adj[0]} standards\n" .
            "✔ Custom tailored implementation: {$cleanTopic}\n" .
            "✔ On-time, turnkey zero-defect handover\n\n" .
            "Ready to transform your vision into reality? {$ctaText}"
    ];

    $variation3 = [
        'id' => 'v3',
        'title' => 'Variation C &bull; Executive & Punchy',
        'badge' => 'Executive',
        'summary' => "{$cleanTitle}. {$adj[0]}.\n\n" .
            "Overview: {$cleanTopic}.\n" .
            "Scope: Complete turnkey design, material curation & site delivery by Sushobha.\n\n" .
            "👉 {$ctaText}"
    ];

    // ── Platform-Optimized Formats ───────────────────────────────────────
    // Facebook
    $fbCaption = "✨ {$cleanTitle}\n\n" .
        "We are proud to present {$cleanTopic}! Designed and executed with {$adj[0]}, every room was planned for harmony, functionality, and enduring beauty.\n\n" .
        "Swipe through the gallery to see the transformation.\n\n" .
        "{$ctaText}\n\n" .
        "What do you love most about modern bespoke design? Tell us in the comments! 👇";

    // Instagram
    $igCaption = "Where timeless aesthetics meet precision craft. 🏛️✨\n.\n" .
        "Project Spotlight: {$cleanTitle}\n.\n" .
        "▫️ Scope: {$cleanTopic}\n" .
        "▫️ Quality: Engineered with {$adj[0]}\n" .
        "▫️ Turnkey Delivery by @sushobha.designs\n.\n" .
        "👉 {$ctaText}\n" .
        "Drop a '✨' if this inspires your dream space!";

    // LinkedIn
    $liCaption = "Delivering high-specification turnkey projects requires seamless coordination between architectural design intent, material supply chains, and zero-defect execution.\n\n" .
        "We are pleased to announce the handover of {$cleanTitle}.\n\n" .
        "Project Scope: {$cleanTopic}.\n\n" .
        "Key Deliverables:\n" .
        "• {$adj[0]} engineering\n" .
        "• End-to-end site coordination & procurement\n" .
        "• Delivered on schedule with zero defect handover\n\n" .
        "{$ctaText}\n\n" .
        "#ProjectManagement #Architecture #TurnkeyExecution #CommercialDesign";

    // X / Twitter (strictly under 275 chars)
    $twCaption = substr("{$cleanTitle}: Crafted with {$adj[0]}. Highlighting {$cleanTopic}. Executed turnkey by @SushobhaSpaces. ✨ {$ctaText}", 0, 260) . '...';

    // Google Business Profile
    $gbCaption = "Looking for premium turnkey design and build in Bangalore? Explore {$cleanTitle} featuring {$cleanTopic}. Contact our design studio today for a site consultation and quotation.";

    return [
        'variations' => [$variation1, $variation2, $variation3],
        'platform_captions' => [
            'facebook'        => $fbCaption,
            'instagram'       => $igCaption,
            'linkedin'        => $liCaption,
            'twitter'         => $twCaption,
            'google_business' => $gbCaption
        ]
    ];
}

// ── Best Posting Time Recommendation Engine ──────────────────────────────
function getOptimalPostingWindow(string $platform, string $industry): array {
    $now = time();
    
    // Optimal platform time slots (Kolkata Asia/IST)
    $slotMap = [
        'linkedin' => [
            'target_hour' => 9, 'target_min' => 0, 'day_offset' => 1,
            'reason' => 'Peak B2B executive scrolling window (Tue/Thu morning 8:30 AM - 10:00 AM).'
        ],
        'instagram' => [
            'target_hour' => 18, 'target_min' => 30, 'day_offset' => 1,
            'reason' => 'Peak visual discovery & evening commute engagement (Wed/Fri 6:30 PM - 8:30 PM).'
        ],
        'facebook' => [
            'target_hour' => 14, 'target_min' => 0, 'day_offset' => 1,
            'reason' => 'Afternoon leisure browsing window with highest shares and link clicks (1:00 PM - 3:00 PM).'
        ],
        'twitter' => [
            'target_hour' => 10, 'target_min' => 30, 'day_offset' => 1,
            'reason' => 'Morning news cycle & industry discussion peak (10:00 AM - 11:30 AM).'
        ],
        'google_business' => [
            'target_hour' => 11, 'target_min' => 0, 'day_offset' => 1,
            'reason' => 'Local business search discovery window before lunchtime walk-ins & calls.'
        ]
    ];

    $slot = $slotMap[$platform] ?? $slotMap['instagram'];
    $targetTime = strtotime("+{$slot['day_offset']} day");
    $targetDate = date('Y-m-d', $targetTime);
    $timeStr = sprintf('%02d:%02d', $slot['target_hour'], $slot['target_min']);
    $iso = "{$targetDate}T{$timeStr}";
    $formatted = date('D, d M Y \a\t h:i A', strtotime($iso));

    return [
        'datetime_iso' => $iso,
        'formatted'    => $formatted,
        'reason'       => $slot['reason']
    ];
}

// ── Text Refinement Toolkit ───────────────────────────────────────────────
function refineContent(string $text, string $type, string $cta): string {
    if (empty($text)) return $text;

    switch ($type) {
        case 'grammar':
            // Correct spacing, double periods, capitalized sentence starts
            $t = preg_replace('/(\s{2,}|\t+)/', ' ', $text);
            $t = preg_replace('/([.?!]\s*)([a-z])/', '$1$2', $t);
            $t = trim($t);
            return $t;

        case 'emojis':
            $emojiMap = [
                'design' => 'design 🎨',
                'luxury' => 'luxury ✨',
                'home'   => 'home 🏡',
                'space'  => 'space 🏛️',
                'quality'=> 'quality 💎',
                'project'=> 'project 📐',
                'call'   => 'call 📞',
                'team'   => 'team 🤝'
            ];
            $t = $text;
            foreach ($emojiMap as $word => $rep) {
                $t = preg_replace("/\b" . preg_quote($word, '/') . "\b/i", $rep, $t, 1);
            }
            return $t;

        case 'cta':
            return rtrim($text) . "\n\n👉 Contact us today to schedule your complimentary project consultation and site survey!";

        case 'shorten':
            $lines = explode("\n", $text);
            $trimmed = array_slice(array_filter(array_map('trim', $lines)), 0, 3);
            return implode("\n\n", $trimmed);

        case 'expand':
            return rtrim($text) . "\n\nOur in-house design and engineering teams oversee every stage from initial 3D visualization and material sourcing to turnkey installation with comprehensive warranty.";

        default:
            return $text;
    }
}

// ── Route Actions ─────────────────────────────────────────────────────────
if ($action === 'generate_variations') {
    $result = generateAIContent($topic, $title, $tone, $cta, $industry);
    
    // Dynamic Hashtag sets
    $tagsResult = [
        'high_reach' => $activeTags['high_reach'],
        'niche'      => $activeTags['niche'],
        'community'  => $activeTags['community']
    ];

    // Recommended time
    $bestTime = getOptimalPostingWindow($platform === 'all' ? 'instagram' : $platform, $industry);

    echo json_encode([
        'success'           => true,
        'variations'        => $result['variations'],
        'platform_captions' => $result['platform_captions'],
        'hashtags'          => $tagsResult,
        'best_time'         => $bestTime
    ]);
    exit;
}

if ($action === 'refine_text') {
    $refined = refineContent($inputText, $refineType, $cta);
    echo json_encode([
        'success' => true,
        'refined' => $refined
    ]);
    exit;
}

if ($action === 'get_best_time') {
    $bestTime = getOptimalPostingWindow($platform, $industry);
    echo json_encode([
        'success'   => true,
        'best_time' => $bestTime
    ]);
    exit;
}

echo json_encode(['success' => false, 'error' => 'Unknown action']);
exit;
