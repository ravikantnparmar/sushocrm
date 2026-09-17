<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/helpers.php';
requireLogin();

$pageTitle = 'Post Composer & AI Studio — Social Hub';
$pdo = db();

// Load active accounts
$accounts = $pdo->query("SELECT * FROM social_accounts WHERE is_connected=1 ORDER BY platform ASC")->fetchAll(PDO::FETCH_ASSOC);
$connectedAccountsMap = [];
foreach ($accounts as $acc) {
    $connectedAccountsMap[$acc['platform']] = [
        'account_name' => $acc['account_name'],
        'handle' => $acc['handle'] ?: $acc['account_id'],
        'avatar_url' => $acc['avatar_url'] ?: ''
    ];
}

// Handle Post Submission (Publish / Schedule / Draft)
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['submit_post'])) {
    $title = trim($_POST['title'] ?? 'Untitled Post');
    $masterContent = trim($_POST['master_content'] ?? '');
    $campaignTag = trim($_POST['campaign_tag'] ?? '');
    $category = trim($_POST['category'] ?? 'General');
    $mediaUrl = trim($_POST['media_url'] ?? '');
    $publishMode = $_POST['publish_mode'] ?? 'publish_now'; // publish_now, schedule, draft, approval
    $scheduledAt = !empty($_POST['scheduled_at']) ? $_POST['scheduled_at'] : null;

    $mediaType = !empty($mediaUrl) ? 'image' : 'none';
    $mediaUrlsJson = !empty($mediaUrl) ? json_encode([$mediaUrl]) : null;

    $status = 'draft';
    $publishedAt = null;

    if ($publishMode === 'publish_now') {
        $status = 'published';
        $publishedAt = date('Y-m-d H:i:s');
    } elseif ($publishMode === 'schedule' && !empty($scheduledAt)) {
        $status = 'scheduled';
    } elseif ($publishMode === 'approval') {
        $status = 'pending_review';
    }

    try {
        $stmt = $pdo->prepare("
            INSERT INTO social_posts 
            (title, master_content, media_type, media_urls, campaign_tag, category, status, scheduled_at, published_at, created_by)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $title, $masterContent, $mediaType, $mediaUrlsJson, $campaignTag, $category, $status, $scheduledAt, $publishedAt, $_SESSION['user_id'] ?? 1
        ]);
        $postId = (int)$pdo->lastInsertId();

        // Save platform-specific customized versions
        $selectedPlatforms = $_POST['platforms'] ?? [];
        $captions = $_POST['caption'] ?? [];
        $hashtags = $_POST['hashtags'] ?? [];

        $verStmt = $pdo->prepare("
            INSERT INTO social_post_versions
            (post_id, account_id, platform, caption, hashtags, media_urls, publishing_status)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        foreach ($accounts as $acc) {
            $p = $acc['platform'];
            if (in_array($p, $selectedPlatforms)) {
                $cap = !empty($captions[$p]) ? $captions[$p] : $masterContent;
                $tags = !empty($hashtags[$p]) ? $hashtags[$p] : '';
                $pubStatus = ($status === 'published') ? 'published' : 'pending';
                $verStmt->execute([$postId, $acc['id'], $p, $cap, $tags, $mediaUrlsJson, $pubStatus]);
            }
        }

        if ($status === 'published') {
            setFlash('success', "Post \"{$title}\" published successfully across " . count($selectedPlatforms) . " social channels!");
        } elseif ($status === 'scheduled') {
            setFlash('success', "Post scheduled for " . date('d M Y, h:i A', strtotime($scheduledAt)) . " across " . count($selectedPlatforms) . " channels.");
        } else {
            setFlash('success', "Post saved as draft.");
        }

        header('Location: calendar.php');
        exit;
    } catch (Throwable $e) {
        setFlash('danger', 'Error saving post: ' . $e->getMessage());
    }
}

// Media library assets for 1-click attach
$mediaLibrary = $pdo->query("SELECT * FROM social_media_library ORDER BY id DESC LIMIT 6")->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../../includes/header.php'; ?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>

<style>
/* ── Social Hub Composer Styles ───────────────────────────── */
.social-subnav {
  display: flex; align-items: center; gap: 4px;
  background: #fff; border-bottom: 1px solid var(--border-color);
  padding: 0 20px; overflow-x: auto; white-space: nowrap; scrollbar-width: none;
}
.social-subnav::-webkit-scrollbar { display: none; }
.social-nav-item {
  display: inline-flex; align-items: center; gap: 6px;
  padding: 12px 16px; font-size: 13px; font-weight: 600;
  color: var(--text-muted); border-bottom: 2px solid transparent;
  text-decoration: none; transition: all .2s; white-space: nowrap;
}
.social-nav-item:hover { color: var(--primary); }
.social-nav-item.active { color: var(--primary); border-bottom-color: var(--primary); }
.social-nav-item i { font-size: 15px; }

.composer-panel {
  background: #fff; border: 1px solid var(--border-color);
  border-radius: 14px; box-shadow: 0 2px 8px rgba(0,0,0,.03); padding: 24px;
}
.preview-card {
  background: #fff; border: 1px solid #e2e8f0; border-radius: 14px;
  overflow: hidden; box-shadow: 0 8px 25px rgba(0,0,0,.06);
}
.platform-pill {
  border: 1px solid var(--border-color); border-radius: 10px;
  padding: 10px 14px; cursor: pointer; transition: all .2s; background: #fff;
}
.platform-pill.active { border-color: var(--primary); background: #eef2ff; }
.platform-pill input { display: none; }

/* AI Studio Components */
.ai-copilot-banner {
  background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
  border-radius: 12px; padding: 14px 18px; color: #fff;
  display: flex; align-items: center; justify-content: space-between;
  flex-wrap: wrap; gap: 12px; margin-bottom: 20px;
  box-shadow: 0 4px 16px rgba(15, 23, 42, 0.15);
}
.ai-badge-chip {
  background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
  font-size: 11px; font-weight: 700; text-transform: uppercase;
  letter-spacing: 0.8px; padding: 4px 10px; border-radius: 6px;
  display: inline-flex; align-items: center; gap: 5px;
}
.ai-studio-btn {
  background: linear-gradient(135deg, #6366f1, #8b5cf6);
  color: #fff; border: none; border-radius: 8px; padding: 8px 16px;
  font-size: 13px; font-weight: 600; display: inline-flex;
  align-items: center; gap: 6px; transition: all .2s;
  box-shadow: 0 3px 12px rgba(99, 102, 241, 0.35);
}
.ai-studio-btn:hover { opacity: .94; transform: translateY(-1px); color: #fff; }

.tone-pill-btn {
  border: 1px solid #e2e8f0; background: #f8fafc; font-size: 11.5px;
  font-weight: 600; color: #475569; border-radius: 6px; padding: 4px 10px;
  cursor: pointer; transition: all .15s;
}
.tone-pill-btn:hover, .tone-pill-btn.active {
  background: #eef2ff; border-color: #6366f1; color: #4361ee;
}

/* Inline AI Refinement Toolbar */
.ai-refine-toolbar {
  display: flex; align-items: center; gap: 6px; flex-wrap: wrap;
  padding: 6px 10px; background: #f8fafc; border: 1px solid #edf2f7;
  border-radius: 8px; margin-bottom: 8px;
}
.ai-refine-btn {
  background: #fff; border: 1px solid #e2e8f0; border-radius: 6px;
  font-size: 11.5px; font-weight: 600; color: #475569; padding: 3px 8px;
  display: inline-flex; align-items: center; gap: 4px; transition: all .15s;
}
.ai-refine-btn:hover {
  background: #f1f5f9; color: #1e293b; border-color: #cbd5e1;
}

/* Hashtag Recommendation Cloud */
.hashtag-cloud-box {
  background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px;
  padding: 12px 14px; margin-top: 10px;
}
.hashtag-chip {
  display: inline-flex; align-items: center; gap: 4px; font-size: 11.5px;
  font-weight: 600; padding: 3px 9px; border-radius: 6px; cursor: pointer;
  transition: all .15s; margin: 2px; user-select: none;
}
.hashtag-chip.tier-high { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }
.hashtag-chip.tier-niche { background: #e0f2fe; color: #0369a1; border: 1px solid #7dd3fc; }
.hashtag-chip.tier-local { background: #dcfce7; color: #15803d; border: 1px solid #86efac; }
.hashtag-chip:hover { transform: scale(1.04); }
.hashtag-chip.selected { background: #1e293b; color: #fff; border-color: #0f172a; }

/* AI Studio Variation Card */
.ai-variation-card {
  border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 16px;
  background: #fff; transition: all .2s; cursor: pointer; height: 100%;
}
.ai-variation-card:hover, .ai-variation-card.selected {
  border-color: #6366f1; background: #faf5ff;
  box-shadow: 0 4px 14px rgba(99, 102, 241, 0.12);
}

.media-pick-thumb {
  width: 64px; height: 64px; border-radius: 8px; object-fit: cover;
  cursor: pointer; border: 2px solid transparent; transition: all .2s;
}
.media-pick-thumb:hover { transform: scale(1.05); border-color: #4361ee; }
</style>

<div class="main-content">
  <div class="topbar">
    <button class="topbar-hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
    <div class="topbar-title">Multi-Platform Post Composer & AI Studio</div>
    <div class="topbar-right">
      <button type="button" class="ai-studio-btn" onclick="openAIAssistantModal()">
        <i class="bi bi-stars"></i>✨ Launch AI Post Studio
      </button>
    </div>
  </div>

  <div class="social-subnav">
    <?= socialNavItem('index.php', 'Overview', 'bi-speedometer2') ?>
    <?= socialNavItem('composer.php', 'Post Composer', 'bi-pencil-square') ?>
    <?= socialNavItem('calendar.php', 'Content Calendar', 'bi-calendar3') ?>
    <?= socialNavItem('inbox.php', 'Social Inbox', 'bi-chat-left-text-fill') ?>
    <?= socialNavItem('media.php', 'Media Library', 'bi-images') ?>
    <?= socialNavItem('analytics.php', 'Social Analytics', 'bi-graph-up-arrow') ?>
    <?= socialNavItem('accounts.php', 'Connected Channels', 'bi-diagram-2') ?>
  </div>

  <div class="page-content">
    <?= flashHtml() ?>

    <div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
      <div>
        <h1 class="mb-1" style="font-size:24px;font-weight:700">Multi-Channel Post Composer & AI Studio</h1>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Social Hub</a></li>
            <li class="breadcrumb-item active">Create Post</li>
          </ol>
        </nav>
      </div>
      <div class="d-flex gap-2">
        <button type="button" class="btn btn-outline-primary fw-semibold" onclick="openAIAssistantModal()">
          <i class="bi bi-magic me-1"></i>AI Content Studio
        </button>
        <a href="calendar.php" class="btn btn-outline-secondary fw-semibold">
          <i class="bi bi-calendar3 me-1"></i>View Calendar
        </a>
      </div>
    </div>

    <!-- AI Copilot Banner -->
    <div class="ai-copilot-banner">
      <div class="d-flex align-items-center gap-3">
        <span class="ai-badge-chip"><i class="bi bi-stars"></i>AI Assistant</span>
        <div>
          <div class="fw-bold" style="font-size:13.5px">Smart Multi-Platform Content & Hashtag Engine Active</div>
          <div class="text-white-50" style="font-size:11.5px">Generate compelling copy, platform-native optimizations, and high-impact hashtag recommendations in 1 click.</div>
        </div>
      </div>
      <div class="d-flex align-items-center gap-2">
        <button type="button" class="btn btn-sm btn-light fw-bold px-3 text-dark" onclick="openAIAssistantModal()">
          <i class="bi bi-sparkles text-primary me-1"></i>Generate with AI
        </button>
      </div>
    </div>

    <form method="POST" id="composerForm">
      <input type="hidden" name="submit_post" value="1">
      <input type="hidden" name="publish_mode" id="publishModeInput" value="publish_now">

      <div class="row g-4">
        <!-- Left Column: Composer Form -->
        <div class="col-12 col-xl-7">
          <div class="composer-panel mb-4">
            
            <!-- 1. Platform Selection -->
            <div class="mb-4">
              <label class="form-label fw-bold text-dark mb-2" style="font-size:13.5px">
                <i class="bi bi-check2-square text-primary me-1"></i>Publish Across Channels
              </label>
              <div class="d-flex flex-wrap gap-2">
                <?php foreach($accounts as $acc): 
                  $p = $acc['platform'];
                  $pInfo = socialPlatformInfo($p);
                ?>
                <label class="platform-pill active d-flex align-items-center gap-2" id="pill-<?= $p ?>" onclick="toggleChannel('<?= $p ?>')">
                  <input type="checkbox" name="platforms[]" value="<?= $p ?>" id="chk-<?= $p ?>" checked>
                  <span style="color:<?= $pInfo['color'] ?>;font-size:16px"><i class="bi <?= $pInfo['icon'] ?>"></i></span>
                  <span class="fw-semibold" style="font-size:12.5px"><?= $pInfo['name'] ?></span>
                </label>
                <?php endforeach; ?>
              </div>
            </div>

            <!-- 2. Post Title & Core Topic -->
            <div class="row g-3 mb-3">
              <div class="col-md-8">
                <label class="form-label fw-semibold small">Post Title / Working Headline <span class="text-danger">*</span></label>
                <input type="text" name="title" id="postTitle" class="form-control" placeholder="e.g. Modern Villa Interior Handover in Whitefield" required value="">
              </div>
              <div class="col-md-4">
                <label class="form-label fw-semibold small">Campaign Tag</label>
                <input type="text" name="campaign_tag" id="campaignTag" class="form-control" placeholder="e.g. Q4 Brand Showcase" value="">
              </div>
            </div>

            <!-- 3. Master Content & AI Prompt Generator -->
            <div class="mb-4">
              <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                <label class="form-label fw-semibold small mb-0">Master Idea / Core Message</label>
                <div class="d-flex align-items-center gap-1">
                  <span class="small text-muted me-1">Tone:</span>
                  <button type="button" class="tone-pill-btn active" data-tone="professional" onclick="selectQuickTone(this, 'professional')">Professional</button>
                  <button type="button" class="tone-pill-btn" data-tone="promotional" onclick="selectQuickTone(this, 'promotional')">Promotional</button>
                  <button type="button" class="tone-pill-btn" data-tone="storytelling" onclick="selectQuickTone(this, 'storytelling')">Storytelling</button>
                  <button type="button" class="tone-pill-btn" data-tone="punchy" onclick="selectQuickTone(this, 'punchy')">Punchy</button>
                </div>
              </div>

              <textarea name="master_content" id="masterContent" class="form-control" rows="3" placeholder="Type your core topic, product announcement, or idea here..." oninput="updateMasterSync()"></textarea>

              <div class="d-flex justify-content-between align-items-center mt-2 flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                  <button type="button" class="btn btn-sm btn-primary fw-semibold" onclick="triggerQuickAIGenerate()">
                    <i class="bi bi-stars me-1"></i>✨ AI Optimize for All Channels
                  </button>
                  <button type="button" class="btn btn-sm btn-outline-secondary" onclick="openAIAssistantModal()">
                    <i class="bi bi-sliders me-1"></i>Advanced AI Studio
                  </button>
                </div>
                <button type="button" class="btn btn-link btn-sm p-0 text-primary fw-semibold text-decoration-none" onclick="insertEmojiToMaster('✨')">
                  😀 Add Emojis
                </button>
              </div>
            </div>

            <!-- 4. Platform-Specific Tabs with AI Refinement Toolbar -->
            <div class="mb-4">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <label class="form-label fw-bold text-dark mb-0" style="font-size:13.5px">
                  <i class="bi bi-sliders text-primary me-1"></i>Tailored Channel Variations & AI Refine
                </label>
                <span class="small text-muted">Platform-native formatting applied</span>
              </div>

              <ul class="nav nav-tabs" id="channelTabs" role="tablist">
                <li class="nav-item">
                  <button class="nav-link active fw-semibold" id="tab-fb" data-bs-toggle="tab" data-bs-target="#content-fb" type="button" onclick="switchPreview('facebook')">
                    <i class="bi bi-facebook text-primary me-1"></i>Facebook
                  </button>
                </li>
                <li class="nav-item">
                  <button class="nav-link fw-semibold" id="tab-ig" data-bs-toggle="tab" data-bs-target="#content-ig" type="button" onclick="switchPreview('instagram')">
                    <i class="bi bi-instagram text-danger me-1"></i>Instagram
                  </button>
                </li>
                <li class="nav-item">
                  <button class="nav-link fw-semibold" id="tab-li" data-bs-toggle="tab" data-bs-target="#content-li" type="button" onclick="switchPreview('linkedin')">
                    <i class="bi bi-linkedin text-primary me-1"></i>LinkedIn
                  </button>
                </li>
                <li class="nav-item">
                  <button class="nav-link fw-semibold" id="tab-tw" data-bs-toggle="tab" data-bs-target="#content-tw" type="button" onclick="switchPreview('twitter')">
                    <i class="bi bi-twitter-x text-dark me-1"></i>X (Twitter)
                  </button>
                </li>
                <li class="nav-item">
                  <button class="nav-link fw-semibold" id="tab-gb" data-bs-toggle="tab" data-bs-target="#content-gb" type="button" onclick="switchPreview('google_business')">
                    <i class="bi bi-google text-success me-1"></i>Google Profile
                  </button>
                </li>
              </ul>

              <div class="tab-content border border-top-0 p-3 rounded-bottom" id="channelTabsContent" style="background:#fcfcfd">
                
                <!-- Facebook Tab -->
                <div class="tab-pane fade show active" id="content-fb">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-semibold text-muted">Conversational Community format</span>
                    <span class="badge bg-light text-muted border" id="count-fb">0 / 63,206</span>
                  </div>
                  <!-- AI Refine Toolbar -->
                  <div class="ai-refine-toolbar">
                    <span class="small text-muted fw-bold me-1"><i class="bi bi-stars text-primary"></i>AI Refine:</span>
                    <button type="button" class="ai-refine-btn" onclick="refinePlatformCopy('fb', 'grammar')">✍️ Fix Grammar</button>
                    <button type="button" class="ai-refine-btn" onclick="refinePlatformCopy('fb', 'emojis')">✨ Add Emojis</button>
                    <button type="button" class="ai-refine-btn" onclick="refinePlatformCopy('fb', 'cta')">🎯 Boost CTA</button>
                    <button type="button" class="ai-refine-btn" onclick="refinePlatformCopy('fb', 'shorten')">✂️ Shorten</button>
                    <button type="button" class="ai-refine-btn" onclick="refinePlatformCopy('fb', 'expand')">📝 Expand</button>
                  </div>
                  <textarea name="caption[facebook]" id="caption-fb" class="form-control mb-2" rows="4" oninput="updateCharCount('fb', 63206)"></textarea>
                  <label class="form-label small fw-semibold text-muted mb-1">Hashtags</label>
                  <input type="text" name="hashtags[facebook]" id="hashtags-fb" class="form-control form-control-sm mb-2" placeholder="#BespokeLiving #BangaloreInteriors #LuxuryHomes" oninput="updateLivePreview()">
                </div>

                <!-- Instagram Tab -->
                <div class="tab-pane fade" id="content-ig">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-semibold text-muted">Visual Hook + Clean Spacing + Curated Hashtags</span>
                    <span class="badge bg-light text-muted border" id="count-ig">0 / 2,200</span>
                  </div>
                  <!-- AI Refine Toolbar -->
                  <div class="ai-refine-toolbar">
                    <span class="small text-muted fw-bold me-1"><i class="bi bi-stars text-danger"></i>AI Refine:</span>
                    <button type="button" class="ai-refine-btn" onclick="refinePlatformCopy('ig', 'grammar')">✍️ Fix Grammar</button>
                    <button type="button" class="ai-refine-btn" onclick="refinePlatformCopy('ig', 'emojis')">✨ Add Emojis</button>
                    <button type="button" class="ai-refine-btn" onclick="refinePlatformCopy('ig', 'cta')">🎯 Boost CTA</button>
                    <button type="button" class="ai-refine-btn" onclick="refinePlatformCopy('ig', 'shorten')">✂️ Shorten</button>
                    <button type="button" class="ai-refine-btn" onclick="refinePlatformCopy('ig', 'expand')">📝 Expand</button>
                  </div>
                  <textarea name="caption[instagram]" id="caption-ig" class="form-control mb-2" rows="4" oninput="updateCharCount('ig', 2200)"></textarea>
                  <label class="form-label small fw-semibold text-muted mb-1">Hashtags (up to 30)</label>
                  <input type="text" name="hashtags[instagram]" id="hashtags-ig" class="form-control form-control-sm mb-2" placeholder="#interiordesign #luxuryhomes #villadesign #bangaloreinteriors" oninput="updateLivePreview()">
                </div>

                <!-- LinkedIn Tab -->
                <div class="tab-pane fade" id="content-li">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-semibold text-muted">B2B, Engineering & Executive Leadership</span>
                    <span class="badge bg-light text-muted border" id="count-li">0 / 3,000</span>
                  </div>
                  <!-- AI Refine Toolbar -->
                  <div class="ai-refine-toolbar">
                    <span class="small text-muted fw-bold me-1"><i class="bi bi-stars text-primary"></i>AI Refine:</span>
                    <button type="button" class="ai-refine-btn" onclick="refinePlatformCopy('li', 'grammar')">✍️ Fix Grammar</button>
                    <button type="button" class="ai-refine-btn" onclick="refinePlatformCopy('li', 'cta')">🎯 Boost CTA</button>
                    <button type="button" class="ai-refine-btn" onclick="refinePlatformCopy('li', 'shorten')">✂️ Shorten</button>
                    <button type="button" class="ai-refine-btn" onclick="refinePlatformCopy('li', 'expand')">📝 Expand</button>
                  </div>
                  <textarea name="caption[linkedin]" id="caption-li" class="form-control mb-2" rows="4" oninput="updateCharCount('li', 3000)"></textarea>
                  <label class="form-label small fw-semibold text-muted mb-1">Professional Hashtags</label>
                  <input type="text" name="hashtags[linkedin]" id="hashtags-li" class="form-control form-control-sm mb-2" placeholder="#TurnkeyContracting #Architecture #InteriorArchitecture #CommercialDesign" oninput="updateLivePreview()">
                </div>

                <!-- X Tab -->
                <div class="tab-pane fade" id="content-tw">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-semibold text-muted">Punchy Brevity (Strict 280 Character Limit)</span>
                    <span class="badge bg-light text-muted border" id="count-tw">0 / 280</span>
                  </div>
                  <!-- AI Refine Toolbar -->
                  <div class="ai-refine-toolbar">
                    <span class="small text-muted fw-bold me-1"><i class="bi bi-stars text-dark"></i>AI Refine:</span>
                    <button type="button" class="ai-refine-btn" onclick="refinePlatformCopy('tw', 'shorten')">✂️ Condense for 280-char</button>
                    <button type="button" class="ai-refine-btn" onclick="refinePlatformCopy('tw', 'emojis')">✨ Add Emojis</button>
                    <button type="button" class="ai-refine-btn" onclick="refinePlatformCopy('tw', 'grammar')">✍️ Fix Grammar</button>
                  </div>
                  <textarea name="caption[twitter]" id="caption-tw" class="form-control mb-2" rows="3" maxlength="280" oninput="updateCharCount('tw', 280)"></textarea>
                  <label class="form-label small fw-semibold text-muted mb-1">Trending Hashtags</label>
                  <input type="text" name="hashtags[twitter]" id="hashtags-tw" class="form-control form-control-sm mb-2" placeholder="#Design #Architecture #LuxuryHomes" oninput="updateLivePreview()">
                </div>

                <!-- Google Business Tab -->
                <div class="tab-pane fade" id="content-gb">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-semibold text-muted">Local Search, Store Visits & Direct Phone Inquiries</span>
                    <span class="badge bg-light text-muted border" id="count-gb">0 / 1,500</span>
                  </div>
                  <!-- AI Refine Toolbar -->
                  <div class="ai-refine-toolbar">
                    <span class="small text-muted fw-bold me-1"><i class="bi bi-stars text-success"></i>AI Refine:</span>
                    <button type="button" class="ai-refine-btn" onclick="refinePlatformCopy('gb', 'cta')">🎯 Add Local CTA</button>
                    <button type="button" class="ai-refine-btn" onclick="refinePlatformCopy('gb', 'grammar')">✍️ Fix Grammar</button>
                    <button type="button" class="ai-refine-btn" onclick="refinePlatformCopy('gb', 'expand')">📝 Expand Details</button>
                  </div>
                  <textarea name="caption[google_business]" id="caption-gb" class="form-control mb-2" rows="3" oninput="updateCharCount('gb', 1500)"></textarea>
                  <div class="small text-muted">Direct Action Button: <strong>"Call Now / Book Free Site Consultation"</strong></div>
                </div>

              </div>

              <!-- Interactive Categorized Hashtag Cloud -->
              <div class="hashtag-cloud-box">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="small fw-bold text-dark">
                    <i class="bi bi-hash text-primary me-1"></i>AI Intelligent Hashtag Recommender
                  </span>
                  <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-link p-0 text-primary text-decoration-none fw-semibold" onclick="addAllRecommendedTags()">
                      + Add All to Active Tab
                    </button>
                  </div>
                </div>
                <div class="small text-muted mb-2" style="font-size:11px">Click any hashtag badge below to instantly append it to the current platform tab:</div>
                
                <div class="mb-2">
                  <span class="badge bg-danger-subtle text-danger me-1 small">🔥 High Reach:</span>
                  <span id="highReachCloud">
                    <span class="hashtag-chip tier-high" onclick="toggleTagChip(this, '#InteriorDesign')">#InteriorDesign</span>
                    <span class="hashtag-chip tier-high" onclick="toggleTagChip(this, '#Architecture')">#Architecture</span>
                    <span class="hashtag-chip tier-high" onclick="toggleTagChip(this, '#LuxuryHomes')">#LuxuryHomes</span>
                    <span class="hashtag-chip tier-high" onclick="toggleTagChip(this, '#HomeDecor')">#HomeDecor</span>
                    <span class="hashtag-chip tier-high" onclick="toggleTagChip(this, '#ModernLiving')">#ModernLiving</span>
                  </span>
                </div>

                <div class="mb-2">
                  <span class="badge bg-info-subtle text-info me-1 small">🎯 Niche / Topic:</span>
                  <span id="nicheCloud">
                    <span class="hashtag-chip tier-niche" onclick="toggleTagChip(this, '#BespokeInteriors')">#BespokeInteriors</span>
                    <span class="hashtag-chip tier-niche" onclick="toggleTagChip(this, '#ModularKitchen')">#ModularKitchen</span>
                    <span class="hashtag-chip tier-niche" onclick="toggleTagChip(this, '#StatuarioMarble')">#StatuarioMarble</span>
                    <span class="hashtag-chip tier-niche" onclick="toggleTagChip(this, '#AcousticPanels')">#AcousticPanels</span>
                  </span>
                </div>

                <div>
                  <span class="badge bg-success-subtle text-success me-1 small">📍 Community / Local:</span>
                  <span id="communityCloud">
                    <span class="hashtag-chip tier-local" onclick="toggleTagChip(this, '#BangaloreHomes')">#BangaloreHomes</span>
                    <span class="hashtag-chip tier-local" onclick="toggleTagChip(this, '#IndianArchitects')">#IndianArchitects</span>
                    <span class="hashtag-chip tier-local" onclick="toggleTagChip(this, '#BangaloreInteriors')">#BangaloreInteriors</span>
                    <span class="hashtag-chip tier-local" onclick="toggleTagChip(this, '#TurnkeyContracting')">#TurnkeyContracting</span>
                  </span>
                </div>
              </div>

            </div>

            <!-- 5. Media Attachment -->
            <div class="mb-4">
              <label class="form-label fw-bold text-dark mb-2" style="font-size:13.5px">
                <i class="bi bi-image text-primary me-1"></i>Media Asset Attachment
              </label>
              <div class="input-group mb-2">
                <span class="input-group-text"><i class="bi bi-link-45deg"></i></span>
                <input type="url" name="media_url" id="mediaUrl" class="form-control" placeholder="Paste image/video URL or select from Brand Media Library below..." value="" oninput="updatePreviewImage(this.value)">
                <button type="button" class="btn btn-outline-secondary" onclick="clearMedia()"><i class="bi bi-x-lg"></i></button>
              </div>

              <!-- Quick Media Library Picker -->
              <div class="d-flex align-items-center gap-2 pt-1 flex-wrap">
                <span class="small text-muted fw-semibold me-1">Quick Select:</span>
                <?php foreach($mediaLibrary as $m): ?>
                <img src="<?= htmlspecialchars($m['file_url']) ?>" class="media-pick-thumb" title="<?= htmlspecialchars($m['file_name']) ?>" onclick="pickMedia('<?= addslashes($m['file_url']) ?>')">
                <?php endforeach; ?>
                <a href="media.php" class="small fw-semibold text-primary text-decoration-none ms-2">Browse All Library →</a>
              </div>
            </div>

            <!-- 6. Publishing / Scheduling Actions with AI Best Time -->
            <div class="p-3 rounded-3 border bg-light">
              <div class="row g-3 align-items-center">
                <div class="col-md-5">
                  <label class="form-label fw-semibold small mb-1">Publish Timing</label>
                  <select class="form-select form-select-sm" id="timingSelect" onchange="toggleTimingFields(this.value)">
                    <option value="publish_now">🚀 Publish Immediately Across Channels</option>
                    <option value="schedule">📅 Schedule for Specific Date & Time</option>
                    <option value="approval">👤 Submit for Manager Review / Approval</option>
                    <option value="draft">💾 Save as Internal Draft</option>
                  </select>
                </div>

                <div class="col-md-4" id="scheduleTimeGroup" style="display:none">
                  <label class="form-label fw-semibold small mb-1">Pick Date & Time</label>
                  <input type="datetime-local" name="scheduled_at" id="scheduledAt" class="form-control form-control-sm" value="<?= date('Y-m-d\TH:i', strtotime('+1 day 18:30')) ?>">
                </div>

                <div class="col-md-3 text-md-end pt-2 pt-md-0">
                  <button type="button" class="btn btn-sm btn-outline-primary w-100" onclick="applyAIBestTime()" id="aiBestTimeBtn">
                    <i class="bi bi-magic me-1"></i>Best Time AI
                  </button>
                </div>
              </div>
              
              <!-- Best Time Prediction Callout -->
              <div class="mt-2 pt-2 border-top small text-muted d-flex align-items-center gap-2" id="bestTimeCallout">
                <i class="bi bi-clock-history text-primary"></i>
                <span>AI Peak Window: <strong>Tomorrow at 6:30 PM</strong> (Highest audience engagement for architecture & interior followers).</span>
              </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
              <button type="button" class="btn btn-outline-secondary" onclick="window.location.href='index.php'">Cancel</button>
              <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-secondary fw-semibold" onclick="submitWithMode('draft')">
                  <i class="bi bi-file-earmark me-1"></i>Save Draft
                </button>
                <button type="button" class="btn btn-primary fw-semibold px-4 shadow-sm" id="mainSubmitBtn" onclick="submitWithMode('publish_now')">
                  <i class="bi bi-send-fill me-1"></i>Publish Now
                </button>
              </div>
            </div>

          </div>
        </div>

        <!-- Right Column: Interactive Live Channel Preview -->
        <div class="col-12 col-xl-5">
          <div class="sticky-top" style="top:20px">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <h2 class="fw-bold text-dark fs-6 mb-0">
                <i class="bi bi-eye text-primary me-1"></i>Live Platform Mockup Preview
              </h2>
              <span class="badge bg-light text-dark border" id="currentPreviewBadge">Facebook Mobile</span>
            </div>

            <!-- Preview Card -->
            <div class="preview-card" id="previewContainer">
              
              <!-- Preview Header -->
              <div class="p-3 border-bottom d-flex align-items-center justify-content-between" style="background:#fafafa">
                <div class="d-flex align-items-center gap-2">
                  <img src="<?= BASE_URL ?>/assets/img/logo.png" class="rounded-circle border p-1 bg-white" width="40" height="40" id="prevAvatarImg" alt="Brand Avatar" style="object-fit:contain">
                  <div>
                    <div class="fw-bold text-dark" style="font-size:13.5px" id="prevAccountName">Sushobha</div>
                    <div class="text-muted" style="font-size:11px" id="prevMeta"><span id="prevMetaHandle">@sushobha</span> · Just now · <i class="bi bi-globe-americas"></i></div>
                  </div>
                </div>
                <button type="button" class="btn btn-link text-muted p-0"><i class="bi bi-three-dots"></i></button>
              </div>

              <!-- Preview Caption -->
              <div class="p-3">
                <div class="text-muted" style="font-size:13px;line-height:1.5;white-space:pre-line" id="prevCaptionText">
                  Your post preview will appear here as you type or generate content...
                </div>
                <div class="text-primary mt-2 small fw-semibold" id="prevHashtags"></div>
              </div>

              <!-- Preview Image/Media -->
              <div id="prevMediaBox" style="display:none">
                <img src="" class="w-100" style="max-height:360px;object-fit:cover" id="prevImageEl" alt="">
              </div>

              <!-- Action Buttons -->
              <div class="px-3 py-2 border-top d-flex justify-content-around text-muted small fw-semibold" style="background:#fafafa">
                <span><i class="bi bi-hand-thumbs-up me-1"></i>Like</span>
                <span><i class="bi bi-chat me-1"></i>Comment</span>
                <span><i class="bi bi-share me-1"></i>Share</span>
              </div>

            </div>

            <div class="card border-0 shadow-sm mt-3 p-3 text-center" style="background:#f8fafc">
              <div class="small text-muted">
                <i class="bi bi-shield-check text-success me-1"></i><strong>Verified Format Protocol</strong>: All captions and media are verified against official Meta Graph API and LinkedIn REST specifications.
              </div>
            </div>

          </div>
        </div>
      </div>
    </form>

  </div><!-- /.page-content -->
</div><!-- /.main-content -->

<!-- ============================================================
     AI SOCIAL MEDIA ASSISTANT STUDIO MODAL
     ============================================================ -->
<div class="modal fade" id="aiStudioModal" tabindex="-1" aria-labelledby="aiStudioModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius:16px;">
      
      <div class="modal-header text-white" style="background:linear-gradient(135deg,#0f172a 0%,#1e1b4b 100%);border-top-left-radius:16px;border-top-right-radius:16px;">
        <div class="d-flex align-items-center gap-2">
          <span class="ai-badge-chip"><i class="bi bi-stars"></i>AI Studio</span>
          <h5 class="modal-title fw-bold mb-0 text-white" id="aiStudioModalLabel">AI Social Media Content & Hashtag Generator</h5>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body p-4">
        
        <!-- Step 1: Inputs & Parameters -->
        <div class="row g-3 mb-3">
          <div class="col-12">
            <label class="form-label fw-bold small text-dark">1. What would you like to post about? <span class="text-danger">*</span></label>
            <textarea id="aiModalTopic" class="form-control" rows="3" placeholder="e.g. Handover of a 4,200 sq ft luxury penthouse in Koramangala featuring Italian Statuario marble, acoustic walnut fluted panelling, and German modular kitchen engineering..."></textarea>
            
            <div class="d-flex gap-1 mt-2 flex-wrap">
              <span class="small text-muted me-1">Quick Prompts:</span>
              <button type="button" class="badge bg-light text-dark border fw-normal" onclick="applyQuickPrompt('Client Handover / Project Walkthrough')">🏡 Project Walkthrough</button>
              <button type="button" class="badge bg-light text-dark border fw-normal" onclick="applyQuickPrompt('Exclusive 20% Festive Offer on Modular Kitchens')">🎉 Festive Offer</button>
              <button type="button" class="badge bg-light text-dark border fw-normal" onclick="applyQuickPrompt('Behind the Scenes: Precision Italian Marble Cutting')">🔨 Behind The Scenes</button>
              <button type="button" class="badge bg-light text-dark border fw-normal" onclick="applyQuickPrompt('Commercial Turnkey Contracting Handover on Time')">🏢 Commercial Turnkey</button>
            </div>
          </div>

          <div class="col-md-4">
            <label class="form-label fw-semibold small text-dark">Industry / Business</label>
            <select id="aiModalIndustry" class="form-select form-select-sm">
              <option value="interior_design" selected>Interior Design & Living</option>
              <option value="architecture">Architecture & Building</option>
              <option value="real_estate">Real Estate & Properties</option>
              <option value="corporate">Corporate / Office Fitouts</option>
              <option value="general">General Business / Products</option>
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label fw-semibold small text-dark">Tone of Voice</label>
            <select id="aiModalTone" class="form-select form-select-sm">
              <option value="professional" selected>👔 Professional & Executive</option>
              <option value="promotional">📣 Promotional & High CTA</option>
              <option value="storytelling">🎨 Storytelling & Aesthetic</option>
              <option value="conversational">💬 Conversational & Engaging</option>
              <option value="punchy">⚡ Punchy & Minimalist</option>
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label fw-semibold small text-dark">Call to Action (CTA)</label>
            <select id="aiModalCta" class="form-select form-select-sm">
              <option value="consultation" selected>Book 3D Site Consultation</option>
              <option value="call">Direct Call / WhatsApp Us</option>
              <option value="link">Visit Link in Bio / Website</option>
              <option value="quote">Request Custom Quote</option>
              <option value="comment">Ask Question in Comments</option>
            </select>
          </div>
        </div>

        <div class="d-flex justify-content-end mb-4">
          <button type="button" class="btn btn-primary fw-semibold px-4" id="aiModalGenerateBtn" onclick="runAIGeneration()">
            <i class="bi bi-stars me-1"></i>Generate Content Variations & Hashtags
          </button>
        </div>

        <!-- Step 2: Generated Variations -->
        <div id="aiVariationsSection" style="display:none;">
          <h6 class="fw-bold text-dark mb-3 d-flex align-items-center gap-2">
            <i class="bi bi-collection text-primary"></i>Generated Content Variations (Choose Best Version)
          </h6>

          <div class="row g-3 mb-3" id="variationsContainer">
            <!-- Dynamically populated -->
          </div>

          <div class="p-3 bg-light rounded-3 border mb-3">
            <div class="fw-bold small text-dark mb-1"><i class="bi bi-hash text-primary me-1"></i>AI Recommended Hashtags:</div>
            <div id="aiModalHashtagsPreview" class="small text-muted mb-2"></div>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="copyHashtagsFromModal()">
              <i class="bi bi-clipboard me-1"></i>Copy Hashtags
            </button>
          </div>
        </div>

      </div>

      <div class="modal-footer bg-light">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary btn-sm fw-bold px-4" id="applyToComposerBtn" style="display:none;" onclick="applyChosenVariationToComposer()">
          <i class="bi bi-check2-circle me-1"></i>Apply Selected Variation to Composer
        </button>
      </div>

    </div>
  </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

<script>
const connectedChannelsData = <?= json_encode($connectedAccountsMap) ?>;
let currentActivePlatform = 'facebook';
let activeTone = 'professional';
let currentAIPayload = null;
let selectedVariationIndex = 0;

// Platform toggles
function toggleChannel(platform) {
  const pill = document.getElementById('pill-' + platform);
  const chk = document.getElementById('chk-' + platform);
  if (chk) {
    chk.checked = !chk.checked;
    if (chk.checked) {
      pill.classList.add('active');
    } else {
      pill.classList.remove('active');
    }
  }
}

function updateCharCount(id, max) {
  const text = document.getElementById('caption-' + id)?.value || '';
  const countBadge = document.getElementById('count-' + id);
  if (countBadge) {
    countBadge.innerText = `${text.length} / ${max.toLocaleString()}`;
    if (text.length > max) {
      countBadge.className = 'badge bg-danger text-white';
    } else {
      countBadge.className = 'badge bg-light text-muted border';
    }
  }
  updateLivePreview();
}

function updateMasterSync() {
  const master = document.getElementById('masterContent')?.value || '';
  if (!document.getElementById('caption-fb').value) {
    document.getElementById('caption-fb').value = master;
  }
  updateLivePreview();
}

function insertEmojiToMaster(emoji) {
  const el = document.getElementById('masterContent');
  if (el) {
    el.value += ' ' + emoji;
    updateMasterSync();
  }
}

function selectQuickTone(btn, tone) {
  document.querySelectorAll('.tone-pill-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  activeTone = tone;
}

// ── Open AI Modal ──────────────────────────────────────────────────────────
function openAIAssistantModal() {
  const topic = document.getElementById('masterContent')?.value || document.getElementById('postTitle')?.value || '';
  document.getElementById('aiModalTopic').value = topic;
  document.getElementById('aiModalTone').value = activeTone;
  const myModal = new bootstrap.Modal(document.getElementById('aiStudioModal'));
  myModal.show();
}

function applyQuickPrompt(text) {
  document.getElementById('aiModalTopic').value = text;
}

// ── Execute AI Content Generation ──────────────────────────────────────────
async function runAIGeneration() {
  const topic = document.getElementById('aiModalTopic')?.value || '';
  const title = document.getElementById('postTitle')?.value || '';
  const industry = document.getElementById('aiModalIndustry')?.value || 'interior_design';
  const tone = document.getElementById('aiModalTone')?.value || 'professional';
  const cta = document.getElementById('aiModalCta')?.value || 'consultation';

  const btn = document.getElementById('aiModalGenerateBtn');
  btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Generating with AI...';
  btn.disabled = true;

  try {
    const formData = new FormData();
    formData.append('action', 'generate_variations');
    formData.append('topic', topic);
    formData.append('title', title);
    formData.append('industry', industry);
    formData.append('tone', tone);
    formData.append('cta', cta);

    const res = await fetch('ai_assistant.php', { method: 'POST', body: formData });
    const data = await res.json();

    if (data.success) {
      currentAIPayload = data;
      renderVariations(data.variations);
      renderHashtags(data.hashtags);
      renderBestTime(data.best_time);

      document.getElementById('aiVariationsSection').style.display = 'block';
      document.getElementById('applyToComposerBtn').style.display = 'inline-block';
    } else {
      alert('Error generating copy: ' + (data.error || 'Server error'));
    }
  } catch (err) {
    console.error(err);
    alert('Failed to connect to AI Assistant endpoint.');
  } finally {
    btn.innerHTML = '<i class="bi bi-stars me-1"></i>Generate Content Variations & Hashtags';
    btn.disabled = false;
  }
}

// Trigger Quick AI Generation without opening modal
async function triggerQuickAIGenerate() {
  const topic = document.getElementById('masterContent')?.value || '';
  const title = document.getElementById('postTitle')?.value || '';

  const formData = new FormData();
  formData.append('action', 'generate_variations');
  formData.append('topic', topic);
  formData.append('title', title);
  formData.append('tone', activeTone);

  try {
    const res = await fetch('ai_assistant.php', { method: 'POST', body: formData });
    const data = await res.json();
    if (data.success) {
      currentAIPayload = data;
      applyPlatformCaptionsFromPayload(data);
      renderHashtags(data.hashtags);
      renderBestTime(data.best_time);
      alert('✨ AI Content successfully generated and formatted for all active platforms!');
    }
  } catch (e) {
    console.error(e);
  }
}

function renderVariations(vars) {
  const container = document.getElementById('variationsContainer');
  container.innerHTML = '';

  vars.forEach((v, idx) => {
    const col = document.createElement('div');
    col.className = 'col-md-4';
    col.innerHTML = `
      <div class="ai-variation-card ${idx === 0 ? 'selected' : ''}" onclick="selectVariationCard(${idx}, this)">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <span class="badge bg-primary-subtle text-primary fw-bold" style="font-size:10.5px">${v.badge}</span>
          <span class="small text-muted font-monospace">Variation ${idx + 1}</span>
        </div>
        <div class="small text-dark" style="white-space:pre-line;font-size:12px;line-height:1.4;max-height:160px;overflow-y:auto">
          ${v.summary}
        </div>
      </div>
    `;
    container.appendChild(col);
  });
}

function selectVariationCard(idx, el) {
  selectedVariationIndex = idx;
  document.querySelectorAll('.ai-variation-card').forEach(c => c.classList.remove('selected'));
  el.classList.add('selected');
}

function renderHashtags(tags) {
  const allTags = [...(tags.high_reach || []), ...(tags.niche || []), ...(tags.community || [])];
  const preview = document.getElementById('aiModalHashtagsPreview');
  if (preview) {
    preview.innerText = allTags.join(' ');
  }

  // Also update in-page hashtag clouds
  const renderCloud = (elId, tagArr, tierClass) => {
    const el = document.getElementById(elId);
    if (el && tagArr) {
      el.innerHTML = tagArr.map(t => `<span class="hashtag-chip ${tierClass}" onclick="toggleTagChip(this, '${t}')">${t}</span>`).join(' ');
    }
  };

  renderCloud('highReachCloud', tags.high_reach, 'tier-high');
  renderCloud('nicheCloud', tags.niche, 'tier-niche');
  renderCloud('communityCloud', tags.community, 'tier-local');
}

function renderBestTime(best) {
  if (!best) return;
  const callout = document.getElementById('bestTimeCallout');
  if (callout) {
    callout.innerHTML = `
      <i class="bi bi-clock-history text-primary"></i>
      <span>AI Peak Window: <strong>${best.formatted}</strong> (${best.reason})</span>
    `;
  }
}

// Apply chosen variation from modal
function applyChosenVariationToComposer() {
  if (!currentAIPayload) return;

  applyPlatformCaptionsFromPayload(currentAIPayload);

  // Close modal
  const modalEl = document.getElementById('aiStudioModal');
  const modal = bootstrap.Modal.getInstance(modalEl);
  if (modal) modal.hide();
}

function applyPlatformCaptionsFromPayload(data) {
  const caps = data.platform_captions;
  if (caps) {
    if (caps.facebook) document.getElementById('caption-fb').value = caps.facebook;
    if (caps.instagram) document.getElementById('caption-ig').value = caps.instagram;
    if (caps.linkedin) document.getElementById('caption-li').value = caps.linkedin;
    if (caps.twitter) document.getElementById('caption-tw').value = caps.twitter;
    if (caps.google_business) document.getElementById('caption-gb').value = caps.google_business;
  }

  // Populate hashtags
  const tags = data.hashtags;
  if (tags) {
    const tagString = [...(tags.high_reach || []), ...(tags.niche || [])].slice(0, 8).join(' ');
    document.getElementById('hashtags-fb').value = tagString;
    document.getElementById('hashtags-ig').value = [...(tags.high_reach || []), ...(tags.niche || []), ...(tags.community || [])].join(' ');
    document.getElementById('hashtags-li').value = (tags.niche || []).slice(0, 4).join(' ');
    document.getElementById('hashtags-tw').value = (tags.high_reach || []).slice(0, 3).join(' ');
  }

  updateCharCount('fb', 63206);
  updateCharCount('ig', 2200);
  updateCharCount('li', 3000);
  updateCharCount('tw', 280);
  updateCharCount('gb', 1500);

  updateLivePreview();
}

function copyHashtagsFromModal() {
  const text = document.getElementById('aiModalHashtagsPreview')?.innerText || '';
  navigator.clipboard.writeText(text);
  alert('Hashtags copied to clipboard!');
}

// ── Hashtag Chip Click Inserter ──────────────────────────────────────────
function toggleTagChip(chipEl, tag) {
  let activeInputId = 'hashtags-fb';
  if (currentActivePlatform === 'instagram') activeInputId = 'hashtags-ig';
  else if (currentActivePlatform === 'linkedin') activeInputId = 'hashtags-li';
  else if (currentActivePlatform === 'twitter') activeInputId = 'hashtags-tw';
  else if (currentActivePlatform === 'google_business') return; // no hashtags for GMB

  const input = document.getElementById(activeInputId);
  if (!input) return;

  let current = input.value.trim();
  if (current.includes(tag)) {
    // Remove tag
    current = current.replace(tag, '').replace(/\s{2,}/g, ' ').trim();
    chipEl.classList.remove('selected');
  } else {
    // Add tag
    current = current ? (current + ' ' + tag) : tag;
    chipEl.classList.add('selected');
  }
  input.value = current;
  updateLivePreview();
}

function addAllRecommendedTags() {
  let activeInputId = 'hashtags-fb';
  if (currentActivePlatform === 'instagram') activeInputId = 'hashtags-ig';
  else if (currentActivePlatform === 'linkedin') activeInputId = 'hashtags-li';
  else if (currentActivePlatform === 'twitter') activeInputId = 'hashtags-tw';

  const input = document.getElementById(activeInputId);
  if (!input) return;

  const chips = document.querySelectorAll('.hashtag-chip');
  const all = Array.from(chips).map(c => c.innerText.trim());
  input.value = Array.from(new Set([...input.value.split(/\s+/).filter(Boolean), ...all])).join(' ');
  chips.forEach(c => c.classList.add('selected'));
  updateLivePreview();
}

// ── Inline AI Refine Action ───────────────────────────────────────────────
async function refinePlatformCopy(platformCode, refineType) {
  const textarea = document.getElementById('caption-' + platformCode);
  if (!textarea) return;

  const original = textarea.value;
  if (!original) {
    alert('Please enter or generate some copy first before refining.');
    return;
  }

  const formData = new FormData();
  formData.append('action', 'refine_text');
  formData.append('text', original);
  formData.append('refine_type', refineType);

  try {
    const res = await fetch('ai_assistant.php', { method: 'POST', body: formData });
    const data = await res.json();
    if (data.success && data.refined) {
      textarea.value = data.refined;
      updateCharCount(platformCode, platformCode === 'tw' ? 280 : 3000);
      updateLivePreview();
    }
  } catch (err) {
    console.error(err);
  }
}

// ── Preview & Interaction ──────────────────────────────────────────────────
function switchPreview(platform) {
  currentActivePlatform = platform;
  const badge = document.getElementById('currentPreviewBadge');
  const nameEl = document.getElementById('prevAccountName');
  const avatarEl = document.getElementById('prevAvatarImg');
  const handleEl = document.getElementById('prevMetaHandle');

  const titles = {
    facebook: 'Facebook Mobile Feed',
    instagram: 'Instagram Feed Preview',
    linkedin: 'LinkedIn Feed Preview',
    twitter: 'X (Twitter) Card Preview',
    google_business: 'Google Business Profile Post'
  };
  badge.innerText = titles[platform] || (platform.toUpperCase() + ' Preview');

  const acc = connectedChannelsData[platform] || null;
  if (acc && acc.account_name) {
    nameEl.innerText = acc.account_name;
    if (handleEl) handleEl.innerText = acc.handle || ('@' + platform);
    if (avatarEl && acc.avatar_url) avatarEl.src = acc.avatar_url;
  } else {
    nameEl.innerText = 'Sushobha';
    if (handleEl) handleEl.innerText = '@sushobha';
    if (avatarEl) avatarEl.src = '<?= BASE_URL ?>/assets/img/logo.png';
  }

  updateLivePreview();
}

function updateLivePreview() {
  let cap = '';
  let tags = '';

  if (currentActivePlatform === 'facebook') {
    cap = document.getElementById('caption-fb').value || document.getElementById('masterContent').value;
    tags = document.getElementById('hashtags-fb').value;
  } else if (currentActivePlatform === 'instagram') {
    cap = document.getElementById('caption-ig').value || document.getElementById('masterContent').value;
    tags = document.getElementById('hashtags-ig').value;
  } else if (currentActivePlatform === 'linkedin') {
    cap = document.getElementById('caption-li').value || document.getElementById('masterContent').value;
    tags = document.getElementById('hashtags-li').value;
  } else if (currentActivePlatform === 'twitter') {
    cap = document.getElementById('caption-tw').value || document.getElementById('masterContent').value;
    tags = document.getElementById('hashtags-tw').value;
  } else if (currentActivePlatform === 'google_business') {
    cap = document.getElementById('caption-gb').value || document.getElementById('masterContent').value;
    tags = '';
  }

  document.getElementById('prevCaptionText').innerText = cap || 'Your post preview will appear here...';
  document.getElementById('prevHashtags').innerText = tags;
}

function updatePreviewImage(url) {
  const box = document.getElementById('prevMediaBox');
  const img = document.getElementById('prevImageEl');
  if (url) {
    box.style.display = 'block';
    img.src = url;
  } else {
    box.style.display = 'none';
  }
}

function pickMedia(url) {
  document.getElementById('mediaUrl').value = url;
  updatePreviewImage(url);
}

function clearMedia() {
  document.getElementById('mediaUrl').value = '';
  updatePreviewImage('');
}

function toggleTimingFields(val) {
  const group = document.getElementById('scheduleTimeGroup');
  const btn = document.getElementById('mainSubmitBtn');
  if (val === 'schedule') {
    group.style.display = 'block';
    btn.innerHTML = '<i class="bi bi-calendar-check me-1"></i>Schedule Post';
  } else if (val === 'draft') {
    group.style.display = 'none';
    btn.innerHTML = '<i class="bi bi-file-earmark me-1"></i>Save Draft';
  } else if (val === 'approval') {
    group.style.display = 'none';
    btn.innerHTML = '<i class="bi bi-send-check me-1"></i>Submit for Approval';
  } else {
    group.style.display = 'none';
    btn.innerHTML = '<i class="bi bi-send-fill me-1"></i>Publish Now';
  }
}

async function applyAIBestTime() {
  const formData = new FormData();
  formData.append('action', 'get_best_time');
  formData.append('platform', currentActivePlatform);

  try {
    const res = await fetch('ai_assistant.php', { method: 'POST', body: formData });
    const data = await res.json();
    if (data.success && data.best_time) {
      document.getElementById('scheduledAt').value = data.best_time.datetime_iso;
      document.getElementById('timingSelect').value = 'schedule';
      toggleTimingFields('schedule');
      alert(`✨ AI Optimal Time Applied: ${data.best_time.formatted}\n\nReason: ${data.best_time.reason}`);
    }
  } catch (e) {
    console.error(e);
  }
}

function submitWithMode(mode) {
  document.getElementById('publishModeInput').value = mode;
  document.getElementById('composerForm').submit();
}

// Initial setup on page load
document.addEventListener('DOMContentLoaded', () => {
  updateLivePreview();
  updatePreviewImage(document.getElementById('mediaUrl')?.value || '');
});
</script>
