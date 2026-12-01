<?php
/**
 * صفحه آرشیو یکپارچه «نمایش بیشتر» برای فراخوان‌ها، رویدادهای پیش‌رو، تقویم آموزشی و دستاوردها
 * پشتیبانی کامل از فیلتر ۴گانه (?type=call|event|calendar|achievement)، جستجوی آنی و دوزبانه (FA/EN)
 */
session_start();
require_once 'db.php';
require_once 'jwt_auth.php';
require_once __DIR__ . '/landing_notices_helper.php';

if (isset($_GET['lang'])) {
    $requestedLang = strtolower(trim((string)$_GET['lang']));
    if ($requestedLang === 'en' || $requestedLang === 'fa') {
        $_SESSION['landing_lang'] = $requestedLang;
    }
}
$lang = ($_SESSION['landing_lang'] ?? 'fa') === 'en' ? 'en' : 'fa';
$isEn = ($lang === 'en');

$validTypes = ['call', 'event', 'calendar', 'achievement'];
$activeType = strtolower(trim((string)($_GET['type'] ?? 'call')));
if (!in_array($activeType, $validTypes, true)) {
    $activeType = 'call';
}

$loggedInUser = null;
$loggedRole = null;
$jwtCheck = samad_verify_jwt($pdo, null, false);
if ($jwtCheck['valid']) {
    $loggedRole = $jwtCheck['role'];
    $loggedInUser = $jwtCheck['name'] ?: ($isEn ? 'Authenticated User' : 'کاربر احراز هویت‌شده');
}

$portalUrl = 'login.php';
$portalLabel = $isEn ? 'Student Portal' : 'پرتال دانشجویی';
if ($loggedInUser) {
    if ($loggedRole === 'manager') {
        $portalUrl = 'manager_panel.php';
        $portalLabel = $isEn ? 'Manager Panel' : 'پنل مدیر کل';
    } elseif ($loggedRole === 'supervisor') {
        $portalUrl = 'supervisor_panel.php';
        $portalLabel = $isEn ? 'Supervisor Panel' : 'پنل سرپرست';
    } else {
        $portalUrl = 'dashboard.php';
        $portalLabel = $isEn ? 'My Dashboard' : 'میزکار دانشجویی';
    }
}

$bulletinsData = samad_landing_get_bulletins($pdo);
$allItems = $bulletinsData['all'];
$byType = $bulletinsData['by_type'];

$catMaps = samad_landing_category_maps($lang);
$statusMaps = samad_landing_status_maps($lang);
$typeMaps = samad_landing_type_maps($lang);

$pageHeadings = [
    'fa' => [
        'call' => ['title' => 'آرشیو فراخوان‌ها و اطلاعیه‌ها', 'desc' => 'فهرست کامل فراخوان‌های علمی، مهارتی، فرهنگی و ورزشی واحد نیشابور'],
        'event' => ['title' => 'رویدادهای پیش‌رو و برنامه‌های پردیس', 'desc' => 'همایش‌ها، کارگاه‌های تخصصی و رویدادهای دانشجویی همراه با زمان و مکان برگزاری'],
        'calendar' => ['title' => 'تقویم آموزشی واحد نیشابور', 'desc' => 'زمان‌بندی رسمی ثبت‌نام، امتحانات، کارآموزی و رویدادهای نیم‌سال تحصیلی'],
        'achievement' => ['title' => 'دستاوردها و پروژه‌های منتخب', 'desc' => 'افتخارات ملی مهارت، طرح‌های فناورانه و پروژه‌های برگزیده دانشجویان و اساتید'],
    ],
    'en' => [
        'call' => ['title' => 'Calls & Official Notices', 'desc' => 'Complete directory of academic, skills, cultural, and sports calls'],
        'event' => ['title' => 'Upcoming Campus Events', 'desc' => 'Workshops, exhibitions, symposia, and scheduled university events'],
        'calendar' => ['title' => 'Academic Calendar', 'desc' => 'Official semester milestones, registration windows, and examination schedules'],
        'achievement' => ['title' => 'Selected Achievements & Projects', 'desc' => 'Award-winning student innovations, national skills medals, and applied research'],
    ],
];
$initialHeading = $pageHeadings[$lang][$activeType] ?? $pageHeadings[$lang]['call'];
?>
<!DOCTYPE html>
<html dir="<?= $isEn ? 'ltr' : 'rtl' ?>" lang="<?= $lang ?>" class="scroll-smooth">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($initialHeading['title'], ENT_QUOTES, 'UTF-8') ?> | <?= $isEn ? 'Samad Portal' : 'سامانه صمد نیشابور' ?></title>
<link rel="stylesheet" href="assets/fonts/fonts.css">
<link rel="stylesheet" href="assets/icons/icons.css">
<link rel="stylesheet" href="assets/tailwind/tailwind.css">
<style>
@layer base {
  html, body { margin: 0; padding: 0; font-family: 'Vazirmatn', sans-serif; }
  body { overscroll-behavior: none; }
}
</style>
</head>
<body class="bg-surface font-body-md text-on-surface antialiased min-h-screen flex flex-col">

<header class="sticky top-0 z-40 bg-surface-container-lowest/95 backdrop-blur-md border-b border-surface-variant/40">
  <div class="max-w-7xl mx-auto px-6 lg:px-12 h-16 flex items-center justify-between gap-8">
    <a href="index.php" class="font-headline-sm text-headline-sm text-primary whitespace-nowrap shrink-0 hover:text-secondary transition-colors">
      <?= $isEn ? 'NUS Neyshabur' : 'دانشگاه ملی مهارت نیشابور' ?>
    </a>

    <nav class="hidden md:flex items-center gap-6 text-body-sm font-medium text-on-surface-variant">
      <a href="index.php" class="hover:text-primary transition-colors whitespace-nowrap shrink-0"><?= $isEn ? 'Home' : 'صفحه اصلی' ?></a>
      <a href="index.php#news-events" class="hover:text-primary transition-colors whitespace-nowrap shrink-0"><?= $isEn ? 'Notices' : 'تابلو اعلانات' ?></a>
      <a href="index.php#academic-calendar" class="hover:text-primary transition-colors whitespace-nowrap shrink-0"><?= $isEn ? 'Events & Calendar' : 'رویداد و تقویم' ?></a>
      <a href="index.php#research-innovation" class="hover:text-primary transition-colors whitespace-nowrap shrink-0"><?= $isEn ? 'Achievements' : 'دستاوردها' ?></a>
    </nav>

    <div class="flex items-center gap-3 shrink-0">
      <a href="?type=<?= htmlspecialchars($activeType, ENT_QUOTES, 'UTF-8') ?>&amp;lang=<?= $isEn ? 'fa' : 'en' ?>" class="px-3 py-1.5 rounded bg-surface-container text-primary text-label-sm font-bold hover:bg-surface-variant transition-colors whitespace-nowrap shrink-0">
        <?= $isEn ? 'فا' : 'EN' ?>
      </a>
      <a href="<?= htmlspecialchars($portalUrl, ENT_QUOTES, 'UTF-8') ?>" class="px-4 py-2 rounded bg-primary text-on-primary text-label-md font-semibold hover:bg-primary-container transition-colors whitespace-nowrap shrink-0">
        <?= htmlspecialchars($portalLabel, ENT_QUOTES, 'UTF-8') ?>
      </a>
    </div>
  </div>
</header>

<main class="flex-1 w-full py-12">
  <div class="max-w-7xl mx-auto px-6 lg:px-12 space-y-8">
    <!-- سرصفحه و بازگشت -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 border-b border-surface-variant/50 pb-6">
      <div class="space-y-2 max-w-2xl">
        <a href="index.php" class="inline-flex items-center gap-1.5 text-label-md font-semibold text-secondary hover:text-primary transition-colors">
          <span class="material-symbols-outlined text-[16px] <?= $isEn ? 'rotate-180' : '' ?>">arrow_forward</span>
          <span><?= $isEn ? 'Back to Landing Page' : 'بازگشت به صفحه اصلی دانشگاه' ?></span>
        </a>
        <h1 id="archiveMainTitle" class="font-headline-lg text-headline-lg text-primary">
          <?= htmlspecialchars($initialHeading['title'], ENT_QUOTES, 'UTF-8') ?>
        </h1>
        <p id="archiveMainDesc" class="font-body-md text-body-md text-on-surface-variant">
          <?= htmlspecialchars($initialHeading['desc'], ENT_QUOTES, 'UTF-8') ?>
        </p>
      </div>
      <div class="text-label-md font-semibold text-on-surface-variant tabular-nums">
        <span id="visibleItemsCounter"><?= count($byType[$activeType] ?? []) ?></span>
        <span><?= $isEn ? 'items shown' : 'مورد نمایش داده شده' ?></span>
      </div>
    </div>

    <!-- نوار ۴ تب و فیلتر جستجو -->
    <div class="bg-surface-container-lowest p-4 rounded-xl shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
      <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="<?= $isEn ? 'Content type filter' : 'فیلتر نوع محتوا' ?>">
        <?php foreach ($validTypes as $tKey):
          $tMeta = $typeMaps[$tKey];
          $isTabActive = ($tKey === $activeType);
          $tCount = count($byType[$tKey] ?? []);
        ?>
          <button
            type="button"
            role="tab"
            aria-selected="<?= $isTabActive ? 'true' : 'false' ?>"
            data-type-tab="<?= htmlspecialchars($tKey, ENT_QUOTES, 'UTF-8') ?>"
            onclick="switchArchiveType('<?= htmlspecialchars($tKey, ENT_QUOTES, 'UTF-8') ?>')"
            class="archive-type-tab px-4 py-2 rounded-lg text-label-md font-semibold transition-colors cursor-pointer inline-flex items-center gap-2 whitespace-nowrap shrink-0 <?= $isTabActive ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container text-on-surface hover:bg-surface-variant' ?>"
          >
            <span class="material-symbols-outlined text-[18px]"><?= htmlspecialchars($tMeta['icon'], ENT_QUOTES, 'UTF-8') ?></span>
            <span><?= htmlspecialchars($tMeta['singular'], ENT_QUOTES, 'UTF-8') ?></span>
            <span class="tabular-nums opacity-80">(<?= $tCount ?>)</span>
          </button>
        <?php endforeach; ?>
      </div>

      <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full lg:w-auto">
        <select id="archiveCategoryFilter" onchange="applyArchiveFilters()" class="px-3 py-2 rounded-lg bg-surface-container text-on-surface text-body-sm focus:outline-none">
          <option value="all"><?= $isEn ? 'All Categories' : 'همه دسته‌بندی‌ها' ?></option>
          <?php
          $seenCatKeys = [];
          foreach ($catMaps as $ck => $cv):
            if ($ck === 'general' || isset($seenCatKeys[$ck])) continue;
            $seenCatKeys[$ck] = true;
          ?>
            <option value="<?= htmlspecialchars($ck, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($cv['label'], ENT_QUOTES, 'UTF-8') ?></option>
          <?php endforeach; ?>
        </select>

        <div class="relative flex-1 sm:w-64">
          <span class="material-symbols-outlined absolute <?= $isEn ? 'left-3' : 'right-3' ?> top-2.5 text-outline text-[18px]">search</span>
          <input
            id="archiveSearchInput"
            type="text"
            oninput="applyArchiveFilters()"
            placeholder="<?= $isEn ? 'Search title, content, domain...' : 'جستجو در عنوان، متن، حوزه...' ?>"
            class="w-full <?= $isEn ? 'pl-9 pr-3' : 'pr-9 pl-3' ?> py-2 rounded-lg bg-surface-container text-on-surface text-body-sm placeholder:text-outline focus:outline-none"
          >
        </div>
      </div>
    </div>

    <!-- شبکه کارت‌های آرشیو -->
    <div id="archiveCardsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php
      $orderedForArchive = array_merge(
          $byType['call'],
          $byType['event'],
          $byType['calendar'],
          $byType['achievement']
      );
      foreach ($orderedForArchive as $item):
        $itemType = $item['_entry_type'];
        $catKey = (string)($item['_category'] ?? 'all');
        $catInfo = $catMaps[$catKey] ?? $catMaps['all'];
        $statusKey = (string)($item['_status'] ?? 'active');
        $statusInfo = $statusMaps[$statusKey] ?? $statusMaps['active'];
        $typeInfo = $typeMaps[$itemType] ?? $typeMaps['call'];
        $isPinned = !empty($item['_is_pinned']);
        $teamName = trim((string)($item['target_sports_team'] ?? ''));
        $skillName = trim((string)($item['target_skill'] ?? ''));
        $evLocation = trim((string)($item['_event_location'] ?? ''));
        $itemTitle = trim((string)($item['title'] ?? ''));
        $itemBody = trim((string)($item['_content'] ?? ''));
        $itemStart = trim((string)($item['_start_date'] ?? ''));
        $itemDeadline = trim((string)($item['_deadline_date'] ?? ''));
        $itemIssuer = trim((string)($item['_issued_by'] ?? ''));
        $dateLabel = samad_landing_format_calendar_range($itemStart, $itemDeadline, $lang);

        $modalTags = [
            ['label' => $typeInfo['singular'], 'cls' => 'bg-surface-container text-primary'],
            ['label' => $catInfo['label'], 'cls' => $catInfo['cls']],
        ];
        if ($isPinned) {
            $modalTags[] = ['label' => $isEn ? 'Pinned' : 'پین‌شده', 'cls' => 'bg-amber-100 text-amber-800'];
        }
        if ($teamName !== '') {
            $modalTags[] = ['label' => ($isEn ? 'Team: ' : 'تیم ') . $teamName, 'cls' => 'bg-secondary-fixed text-on-secondary-fixed'];
        }
        if ($skillName !== '') {
            $modalTags[] = ['label' => ($itemType === 'achievement' ? ($isEn ? 'Domain: ' : 'حوزه: ') : ($isEn ? 'Skill: ' : 'مهارت: ')) . $skillName, 'cls' => 'bg-indigo-100 text-indigo-800'];
        }
        if ($itemType === 'call' || $itemType === 'event') {
            $modalTags[] = ['label' => $statusInfo['label'], 'cls' => $statusInfo['cls']];
        }

        $modalPayload = [
            'title' => $itemTitle,
            'content' => $itemBody,
            'start_date' => $itemStart,
            'deadline_date' => $itemDeadline,
            'issued_by' => $itemIssuer,
            'event_location' => $evLocation,
            'domain' => $itemType === 'achievement' ? $skillName : '',
            'tags' => $modalTags,
        ];
        $searchHaystack = trim($itemTitle . ' ' . $itemBody . ' ' . $catInfo['label'] . ' ' . $teamName . ' ' . $skillName . ' ' . $evLocation . ' ' . $itemIssuer . ' ' . $dateLabel);
        $isHiddenInitially = ($itemType !== $activeType);
      ?>
        <article
          class="archive-card bg-surface-container-lowest rounded-xl shadow-sm hover:shadow-md transition-all p-6 flex flex-col justify-between cursor-pointer <?= $isHiddenInitially ? 'hidden' : '' ?> <?= ($statusKey === 'expired' && ($itemType === 'call' || $itemType === 'event')) ? 'opacity-80' : '' ?>"
          data-type="<?= htmlspecialchars($itemType, ENT_QUOTES, 'UTF-8') ?>"
          data-category="<?= htmlspecialchars($catKey, ENT_QUOTES, 'UTF-8') ?>"
          data-search="<?= htmlspecialchars($searchHaystack, ENT_QUOTES, 'UTF-8') ?>"
          data-call="<?= htmlspecialchars(json_encode($modalPayload, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8') ?>"
          onclick="openNoticeCallModal(this)"
        >
          <div class="space-y-3">
            <!-- ردیف متادیتا و پین -->
            <div class="flex flex-wrap items-center justify-between gap-2 text-label-sm font-label-sm text-on-surface-variant">
              <div class="flex flex-wrap items-center gap-1.5">
                <span class="font-semibold text-primary"><?= htmlspecialchars($catInfo['label'], ENT_QUOTES, 'UTF-8') ?></span>
                <?php if ($dateLabel !== ''): ?>
                  <span aria-hidden="true">·</span>
                  <span class="tabular-nums"><?= htmlspecialchars($dateLabel, ENT_QUOTES, 'UTF-8') ?></span>
                <?php endif; ?>
                <?php if ($itemType === 'call' || $itemType === 'event'): ?>
                  <span aria-hidden="true">·</span>
                  <span><?= htmlspecialchars($statusInfo['label'], ENT_QUOTES, 'UTF-8') ?></span>
                <?php endif; ?>
              </div>
              <?php if ($isPinned): ?>
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-amber-100 text-amber-800 font-semibold">
                  <span>📌</span>
                  <span><?= $isEn ? 'Pinned' : 'پین‌شده' ?></span>
                </span>
              <?php endif; ?>
            </div>

            <h2 class="font-title-lg text-title-lg text-primary leading-snug">
              <?= htmlspecialchars($itemTitle, ENT_QUOTES, 'UTF-8') ?>
            </h2>

            <?php if ($evLocation !== ''): ?>
              <div class="flex items-center gap-1.5 text-label-sm font-label-sm text-secondary font-medium">
                <span class="material-symbols-outlined text-[15px]">schedule</span>
                <span><?= htmlspecialchars($evLocation, ENT_QUOTES, 'UTF-8') ?></span>
              </div>
            <?php endif; ?>

            <?php if ($itemBody !== ''): ?>
              <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed line-clamp-2">
                <?= htmlspecialchars($itemBody, ENT_QUOTES, 'UTF-8') ?>
              </p>
            <?php endif; ?>
          </div>

          <div class="mt-4 pt-3 border-t border-surface-variant/40 flex items-center justify-between gap-2 text-label-sm font-label-sm text-outline">
            <span class="truncate">
              <?php if ($itemType === 'achievement' && $skillName !== ''): ?>
                <?= ($isEn ? 'Domain: ' : 'حوزه: ') . htmlspecialchars($skillName, ENT_QUOTES, 'UTF-8') ?>
              <?php elseif ($teamName !== ''): ?>
                <?= ($isEn ? 'Team: ' : 'تیم: ') . htmlspecialchars($teamName, ENT_QUOTES, 'UTF-8') ?>
              <?php elseif ($skillName !== ''): ?>
                <?= ($isEn ? 'Skill: ' : 'مهارت: ') . htmlspecialchars($skillName, ENT_QUOTES, 'UTF-8') ?>
              <?php elseif ($itemIssuer !== ''): ?>
                <?= htmlspecialchars($itemIssuer, ENT_QUOTES, 'UTF-8') ?>
              <?php else: ?>
                <?= htmlspecialchars($typeInfo['singular'], ENT_QUOTES, 'UTF-8') ?>
              <?php endif; ?>
            </span>
            <span class="text-primary font-semibold whitespace-nowrap shrink-0">
              <?= $isEn ? 'Read details' : 'جزئیات کامل' ?>
            </span>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <!-- پیام وضعیت خالی -->
    <div id="archiveEmptyState" class="<?= empty($byType[$activeType]) ? '' : 'hidden' ?> bg-surface-container-lowest rounded-xl p-12 text-center shadow-sm space-y-3">
      <span class="material-symbols-outlined text-outline text-[40px]">inbox</span>
      <h3 class="font-title-lg text-title-lg text-primary">
        <?= $isEn ? 'No items found in this section' : 'موردی در این بخش یافت نشد' ?>
      </h3>
      <p class="font-body-sm text-body-sm text-on-surface-variant max-w-md mx-auto">
        <?= $isEn ? 'Try selecting another category tab or adjusting your search query.' : 'می‌توانید تب دیگری را انتخاب کنید یا عبارت جستجو را تغییر دهید.' ?>
      </p>
    </div>
  </div>
</main>

<footer class="bg-surface-container-low border-t border-surface-variant/40 py-6 mt-12">
  <div class="max-w-7xl mx-auto px-6 lg:px-12 flex flex-col sm:flex-row items-center justify-between gap-4 text-label-md text-on-surface-variant">
    <span><?= $isEn ? 'National University of Skills — Neyshabur Branch' : 'دانشگاه ملی مهارت — واحد نیشابور (سامانه صمد)' ?></span>
    <a href="index.php" class="text-primary font-semibold hover:text-secondary transition-colors">
      <?= $isEn ? 'Return to Main Portal' : 'بازگشت به صفحه اصلی' ?>
    </a>
  </div>
</footer>

<!-- مودال نمایش جزئیات -->
<div id="noticeCallModal" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4" onclick="if (event.target === this) closeNoticeCallModal();">
  <div class="bg-surface-container-lowest rounded-2xl shadow-2xl max-w-lg w-full p-6 space-y-4">
    <div class="flex items-start justify-between gap-3 border-b border-surface-variant/50 pb-3">
      <div class="space-y-2">
        <div id="noticeModalTags" class="flex flex-wrap items-center gap-1.5"></div>
        <h3 id="noticeModalTitle" class="font-title-lg text-title-lg text-primary font-bold leading-snug"></h3>
      </div>
      <button type="button" onclick="closeNoticeCallModal()" aria-label="<?= $isEn ? 'Close' : 'بستن' ?>" class="w-8 h-8 rounded-full bg-surface-container text-on-surface-variant hover:text-primary flex items-center justify-center cursor-pointer shrink-0">
        <span class="material-symbols-outlined text-[18px]">close</span>
      </button>
    </div>
    <p id="noticeModalBody" class="font-body-sm text-body-sm text-on-surface leading-relaxed whitespace-pre-line max-h-60 overflow-y-auto"></p>
    <div id="noticeModalMeta" class="pt-3 border-t border-surface-variant/50 flex flex-wrap items-center justify-between gap-2 text-label-sm font-label-sm text-on-surface-variant"></div>
    <div class="flex items-center justify-end gap-2 pt-2">
      <button type="button" onclick="closeNoticeCallModal()" class="px-4 py-2 rounded bg-surface-container text-on-surface text-label-md font-semibold cursor-pointer hover:bg-surface-variant transition-colors">
        <?= $isEn ? 'Close' : 'بستن' ?>
      </button>
      <a href="<?= htmlspecialchars($portalUrl, ENT_QUOTES, 'UTF-8') ?>" class="px-4 py-2 rounded bg-primary text-on-primary text-label-md font-semibold hover:bg-primary-container transition-colors">
        <?= $isEn ? 'Open Portal' : 'ورود به پرتال' ?>
      </a>
    </div>
  </div>
</div>

<script>
const ARCHIVE_HEADINGS = <?= json_encode($pageHeadings[$lang], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
let currentArchiveType = <?= json_encode($activeType) ?>;

function switchArchiveType(typeKey) {
  currentArchiveType = typeKey;
  document.querySelectorAll('.archive-type-tab').forEach(btn => {
    const isActive = btn.getAttribute('data-type-tab') === typeKey;
    btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
    btn.classList.toggle('bg-primary', isActive);
    btn.classList.toggle('text-on-primary', isActive);
    btn.classList.toggle('shadow-sm', isActive);
    btn.classList.toggle('bg-surface-container', !isActive);
    btn.classList.toggle('text-on-surface', !isActive);
    btn.classList.toggle('hover:bg-surface-variant', !isActive);
  });

  const info = ARCHIVE_HEADINGS[typeKey];
  if (info) {
    const tEl = document.getElementById('archiveMainTitle');
    const dEl = document.getElementById('archiveMainDesc');
    if (tEl) tEl.textContent = info.title;
    if (dEl) dEl.textContent = info.desc;
  }

  try {
    const url = new URL(window.location.href);
    url.searchParams.set('type', typeKey);
    window.history.replaceState({}, '', url.toString());
  } catch (e) {}

  applyArchiveFilters();
}

function applyArchiveFilters() {
  const q = ((document.getElementById('archiveSearchInput') || {}).value || '').toLowerCase().trim();
  const cat = ((document.getElementById('archiveCategoryFilter') || {}).value || 'all').trim();
  let visibleCount = 0;

  document.querySelectorAll('.archive-card').forEach(card => {
    const itemType = card.getAttribute('data-type') || 'call';
    const itemCat = card.getAttribute('data-category') || 'all';
    const hay = (card.getAttribute('data-search') || '').toLowerCase();

    const matchesType = itemType === currentArchiveType;
    const matchesCat = (cat === 'all') || (itemCat === cat);
    const matchesQuery = !q || hay.includes(q);
    const show = matchesType && matchesCat && matchesQuery;

    card.classList.toggle('hidden', !show);
    if (show) visibleCount++;
  });

  const counterEl = document.getElementById('visibleItemsCounter');
  if (counterEl) counterEl.textContent = String(visibleCount);

  const emptyEl = document.getElementById('archiveEmptyState');
  if (emptyEl) emptyEl.classList.toggle('hidden', visibleCount > 0);
}

function openNoticeCallModal(el) {
  if (!el) return;
  let data = null;
  try {
    data = JSON.parse(el.getAttribute('data-call') || '{}');
  } catch (e) {
    return;
  }
  const modal = document.getElementById('noticeCallModal');
  const tagsBox = document.getElementById('noticeModalTags');
  const titleEl = document.getElementById('noticeModalTitle');
  const bodyEl = document.getElementById('noticeModalBody');
  const metaEl = document.getElementById('noticeModalMeta');
  if (!modal || !tagsBox || !titleEl || !bodyEl || !metaEl) return;

  tagsBox.innerHTML = '';
  (Array.isArray(data.tags) ? data.tags : []).forEach(tag => {
    const span = document.createElement('span');
    span.className = 'inline-block px-2 py-0.5 rounded font-label-sm text-label-sm font-semibold ' + (tag.cls || 'bg-primary-fixed text-on-primary-fixed');
    span.textContent = tag.label || '';
    tagsBox.appendChild(span);
  });

  titleEl.textContent = data.title || '';
  bodyEl.textContent = data.content || <?= json_encode($isEn ? 'No additional description provided.' : 'توضیحات تکمیلی برای این مورد ثبت نشده است.', JSON_UNESCAPED_UNICODE) ?>;

  const metaParts = [];
  if (data.event_location) metaParts.push((<?= json_encode($isEn ? 'Schedule & Venue: ' : 'زمان و مکان: ') ?>) + data.event_location);
  if (data.domain) metaParts.push((<?= json_encode($isEn ? 'Domain: ' : 'حوزه: ') ?>) + data.domain);
  if (data.start_date && data.deadline_date && data.start_date === data.deadline_date) {
    metaParts.push((<?= json_encode($isEn ? 'Date: ' : 'تاریخ ثبت: ') ?>) + data.start_date);
  } else {
    if (data.start_date) metaParts.push((<?= json_encode($isEn ? 'Starts: ' : 'شروع: ') ?>) + data.start_date);
    if (data.deadline_date) metaParts.push((<?= json_encode($isEn ? 'Date / Deadline: ' : 'تاریخ / مهلت: ') ?>) + data.deadline_date);
  }
  if (data.issued_by) metaParts.push((<?= json_encode($isEn ? 'Issued by: ' : 'صادرکننده: ') ?>) + data.issued_by);
  metaEl.textContent = metaParts.join('  •  ');

  modal.classList.remove('hidden');
}

function closeNoticeCallModal() {
  const modal = document.getElementById('noticeCallModal');
  if (modal) modal.classList.add('hidden');
}
</script>
</body>
</html>
