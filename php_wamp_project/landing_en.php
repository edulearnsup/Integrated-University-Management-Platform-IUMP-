<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<meta content="web_standard" name="shell-type"/>
<title>Aethelgard Institute of Technology &amp; Science</title>
<link rel="stylesheet" href="assets/fonts/fonts.css"/>
<link rel="stylesheet" href="assets/icons/icons.css"/>
<link rel="stylesheet" href="assets/tailwind/tailwind.css"/>
<style>
@layer base {
  html, body { margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
  body { overscroll-behavior: none; }
  main > :first-child { margin-top: 0 !important; }
  main > :last-child { margin-bottom: 0 !important; }
}
::-webkit-scrollbar { display: none; }
</style>
</head>
<body class="bg-surface font-body-md text-on-surface antialiased">
<header class="fixed top-0 left-0 w-full z-50 bg-surface-container-lowest/95 backdrop-blur-md shadow-[0_1px_8px_rgba(0,0,0,0.04)]">
  <div class="h-28 max-w-7xl mx-auto px-6 lg:px-12 flex flex-col justify-between py-2">
    <div class="flex items-center justify-between border-b border-surface-variant/40 pb-1.5">
      <div class="flex items-center gap-6">
        <div class="relative flex items-center">
          <span class="material-symbols-outlined absolute left-2 text-on-surface-variant text-[16px]">search</span>
          <input id="landingSearchInput" oninput="filterLandingPrograms(this.value)" class="pl-7 pr-3 py-1 text-label-sm font-label-sm bg-surface-container-low text-on-surface rounded placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest w-52 lg:w-64 transition-all" placeholder="Search research, directory, programs..." type="text"/>
        </div>
        <div class="hidden md:flex items-center gap-2">
          <span class="material-symbols-outlined text-outline text-[16px]">language</span>
          <div class="flex items-center gap-1.5 text-label-sm font-label-sm text-on-surface-variant">
            <a href="?lang=en" class="text-primary font-semibold hover:text-on-surface">EN</a>
            <span class="text-outline-variant">/</span>
            <a href="?lang=fa" class="hover:text-primary font-medium">فا / FA</a>
          </div>
        </div>
      </div>
      <div class="flex items-center gap-3 lg:gap-5">
        <div class="hidden sm:flex items-center gap-4 text-label-sm font-label-sm text-on-surface-variant">
          <a class="hover:text-primary transition-colors" href="#academic-programs">Directory</a>
          <a class="hover:text-primary transition-colors" href="#research-innovation">Library</a>
          <a class="hover:text-primary transition-colors" href="#campus-life">Campus</a>
          <a class="hover:text-primary transition-colors" href="login.php">Portal</a>
        </div>
        <?php if ($loggedInUser): ?>
          <a class="inline-flex items-center gap-1.5 bg-primary-container text-secondary-fixed px-3 py-1 rounded-full text-label-sm font-label-sm hover:bg-primary hover:text-on-primary transition-colors" href="<?= htmlspecialchars($portalUrl) ?>">
            <span class="material-symbols-outlined text-[14px]">school</span>
            <span><?= htmlspecialchars($portalLabelEn) ?> (<?= htmlspecialchars($loggedInUser) ?>)</span>
          </a>
          <a href="logout.php" title="Sign out" class="w-8 h-8 rounded-full bg-surface-container text-primary hover:bg-error-container hover:text-error flex items-center justify-center transition-colors">
            <span class="material-symbols-outlined text-[18px]">logout</span>
          </a>
        <?php else: ?>
          <a class="inline-flex items-center gap-1.5 bg-primary-container text-secondary-fixed px-3 py-1 rounded-full text-label-sm font-label-sm hover:bg-primary hover:text-on-primary transition-colors" href="login.php">
            <span class="material-symbols-outlined text-[14px]">school</span>
            <span>Student Portal</span>
          </a>
          <a href="login.php" title="Sign in" class="w-8 h-8 rounded-full bg-primary flex items-center justify-center hover:bg-primary-container transition-colors">
            <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
          </a>
        <?php endif; ?>
      </div>
    </div>
    <div class="flex items-center justify-between pt-1">
      <a href="#top" class="flex items-center gap-3">
        <img alt="Aethelgard University Emblem" class="h-8 w-auto object-contain" src="assets/images/university-emblem.png"/>
        <div class="flex flex-col">
          <span class="font-headline-sm text-headline-sm tracking-tight text-primary leading-none">AETHELGARD</span>
          <span class="font-label-sm text-label-sm tracking-widest text-on-surface-variant uppercase">University • Est. 1894</span>
        </div>
      </a>
      <nav class="hidden xl:flex items-center gap-5 text-body-sm font-body-sm" data-active-classes="text-primary font-semibold border-b-2 border-secondary">
        <a aria-current="page" class="transition-colors pb-1 text-primary font-semibold border-b-2 border-secondary" href="#top">Home</a>
        <a class="text-on-surface-variant hover:text-on-surface transition-colors pb-1" href="#about-university">About</a>
        <a class="text-on-surface-variant hover:text-on-surface transition-colors pb-1" href="#academic-programs">Departments</a>
        <a class="text-on-surface-variant hover:text-on-surface transition-colors pb-1" href="#university-stats">Metrics</a>
        <a class="text-on-surface-variant hover:text-on-surface transition-colors pb-1" href="#admissions-gateway">Admissions</a>
        <a class="text-on-surface-variant hover:text-on-surface transition-colors pb-1" href="#research-innovation">Research</a>
        <a class="text-on-surface-variant hover:text-on-surface transition-colors pb-1" href="<?= htmlspecialchars($portalUrl) ?>">Students</a>
        <a class="text-on-surface-variant hover:text-on-surface transition-colors pb-1" href="#news-events">News &amp; Events</a>
        <a class="text-on-surface-variant hover:text-on-surface transition-colors pb-1" href="#campus-life">Campus Life</a>
        <a class="text-on-surface-variant hover:text-on-surface transition-colors pb-1" href="#site-footer">Contact</a>
      </nav>
      <div class="flex items-center gap-2 xl:hidden">
        <a href="?lang=fa" class="px-2 py-1 rounded bg-surface-container text-label-sm font-bold text-primary">فا</a>
        <button onclick="toggleMobileDrawer()" aria-label="Toggle Navigation" class="p-1.5 text-on-surface-variant hover:text-on-surface rounded hover:bg-surface-container" type="button">
          <span class="material-symbols-outlined text-[24px]">menu</span>
        </button>
      </div>
    </div>
  </div>
  <!-- Mobile Navigation Drawer -->
  <div id="mobileNavDrawer" class="hidden xl:hidden bg-surface-container-lowest border-t border-surface-variant/40 px-6 py-4 shadow-lg">
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-body-sm font-medium mb-4">
      <a href="#top" onclick="toggleMobileDrawer()" class="py-1.5 text-primary font-semibold">Home</a>
      <a href="#about-university" onclick="toggleMobileDrawer()" class="py-1.5 text-on-surface-variant hover:text-primary">About</a>
      <a href="#academic-programs" onclick="toggleMobileDrawer()" class="py-1.5 text-on-surface-variant hover:text-primary">Departments</a>
      <a href="#news-events" onclick="toggleMobileDrawer()" class="py-1.5 text-on-surface-variant hover:text-primary">News &amp; Events</a>
      <a href="#research-innovation" onclick="toggleMobileDrawer()" class="py-1.5 text-on-surface-variant hover:text-primary">Research</a>
      <a href="#admissions-gateway" onclick="toggleMobileDrawer()" class="py-1.5 text-on-surface-variant hover:text-primary">Admissions</a>
    </div>
    <div class="flex flex-wrap gap-2 pt-3 border-t border-surface-variant/40">
      <a href="<?= htmlspecialchars($portalUrl) ?>" class="px-4 py-2 rounded bg-primary text-on-primary text-label-md font-semibold"><?= htmlspecialchars($portalLabelEn) ?></a>
      <a href="register.php" class="px-4 py-2 rounded bg-secondary text-on-secondary text-label-md font-semibold">Apply Online</a>
    </div>
  </div>
</header>

<main id="top" class="w-full pt-28 bg-surface min-h-[calc(100vh-28rem)]">
<div class="flex flex-col w-full">
<!-- 1. HERO SECTION -->
<section class="relative w-full overflow-hidden bg-primary-container text-on-primary">
  <div class="absolute inset-0 z-0">
    <img alt="Aethelgard University Historic and Modern Campus Quadrangle" class="w-full h-full object-cover object-center filter brightness-[0.72] contrast-[1.08] scale-[1.01] transform transition-transform duration-1000 ease-out hover:scale-105" src="assets/images/hero-campus.jpg"/>
    <div class="absolute inset-0 bg-gradient-to-t from-primary-container via-primary-container/60 to-primary-container/30 mix-blend-multiply"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-primary-container/90 via-primary-container/40 to-transparent"></div>
  </div>
  <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-12 pt-24 pb-20 md:pt-32 md:pb-28 flex flex-col justify-end min-h-[740px]">
    <div class="max-w-3xl">
      <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-secondary/20 backdrop-blur-md text-secondary-fixed text-label-md font-label-md tracking-wider uppercase mb-6 shadow-sm">
        <span class="w-2 h-2 rounded-full bg-secondary-fixed animate-pulse"></span>
        <span>Admissions Open • Academic Year 2025–2026</span>
      </div>
      <h1 class="font-display-hero text-display-hero text-on-primary tracking-tight leading-tight mb-6">
        Where Intellectual Curiosity Shapes Tomorrow’s World
      </h1>
      <p class="font-body-lg text-body-lg text-surface-variant font-normal leading-relaxed mb-8 max-w-2xl">
        Ranked #12 globally in Engineering and Interdisciplinary Sciences. Aethelgard University unites distinguished faculty, groundbreaking research labs, and a diverse community of scholars committed to global impact.
      </p>
      <div class="flex flex-wrap items-center gap-4 pt-2">
        <a class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded bg-primary text-on-primary hover:bg-on-surface font-title-lg text-body-md transition-all shadow-md group" href="#academic-programs">
          <span>Explore Academic Programs</span>
          <span class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
        </a>
        <a class="inline-flex items-center gap-2 px-6 py-3.5 rounded bg-surface-container-lowest/15 hover:bg-surface-container-lowest/25 backdrop-blur-md text-on-primary font-title-lg text-body-md transition-all shadow-sm" href="register.php">
          <span>Apply for Fall 2025</span>
          <span class="material-symbols-outlined text-[18px]">open_in_new</span>
        </a>
      </div>
    </div>
    <!-- Trust Ribbon / Stat Badges -->
    <div class="mt-14 pt-8 bg-surface-container-lowest/10 backdrop-blur-md rounded-xl p-6 shadow-xl">
      <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-on-primary">
        <div class="flex items-center gap-3.5">
          <span class="material-symbols-outlined text-secondary-fixed text-[32px]">workspace_premium</span>
          <div class="flex flex-col">
            <span class="font-headline-sm text-headline-sm font-semibold tracking-tight text-on-primary">98%</span>
            <span class="font-label-sm text-label-sm text-surface-variant uppercase tracking-wider">Graduate Placement</span>
          </div>
        </div>
        <div class="flex items-center gap-3.5">
          <span class="material-symbols-outlined text-secondary-fixed text-[32px]">military_tech</span>
          <div class="flex flex-col">
            <span class="font-headline-sm text-headline-sm font-semibold tracking-tight text-on-primary">14</span>
            <span class="font-label-sm text-label-sm text-surface-variant uppercase tracking-wider">Nobel Laureates</span>
          </div>
        </div>
        <div class="flex items-center gap-3.5">
          <span class="material-symbols-outlined text-secondary-fixed text-[32px]">public</span>
          <div class="flex flex-col">
            <span class="font-headline-sm text-headline-sm font-semibold tracking-tight text-on-primary">110+</span>
            <span class="font-label-sm text-label-sm text-surface-variant uppercase tracking-wider">Nations Represented</span>
          </div>
        </div>
        <div class="flex items-center gap-3.5">
          <span class="material-symbols-outlined text-secondary-fixed text-[32px]">biotech</span>
          <div class="flex flex-col">
            <span class="font-headline-sm text-headline-sm font-semibold tracking-tight text-on-primary">R1 Doctoral</span>
            <span class="font-label-sm text-label-sm text-surface-variant uppercase tracking-wider">Tier-1 Research Hub</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 2. QUICK ACCESS SHORTCUT SECTION -->
<section class="max-w-7xl mx-auto px-6 lg:px-12 py-16 w-full -mt-6 z-20">
  <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-5">
    <a class="group p-6 rounded-lg bg-surface-container-lowest shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col justify-between" href="<?= htmlspecialchars($portalUrl) ?>">
      <div class="flex items-center justify-between mb-4">
        <div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors">
          <span class="material-symbols-outlined text-[24px]">account_circle</span>
        </div>
        <span class="material-symbols-outlined text-outline group-hover:text-secondary group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-all text-[20px]">north_east</span>
      </div>
      <div>
        <h3 class="font-title-lg text-title-lg text-primary mb-1">Student Portal</h3>
        <p class="font-body-sm text-body-sm text-on-surface-variant">SSO credentials, grades, course portals, and tuition ledgers.</p>
      </div>
    </a>
    <a class="group p-6 rounded-lg bg-surface-container-lowest shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col justify-between" href="register.php">
      <div class="flex items-center justify-between mb-4">
        <div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors">
          <span class="material-symbols-outlined text-[24px]">app_registration</span>
        </div>
        <span class="material-symbols-outlined text-outline group-hover:text-secondary group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-all text-[20px]">north_east</span>
      </div>
      <div>
        <h3 class="font-title-lg text-title-lg text-primary mb-1">Online Registration</h3>
        <p class="font-body-sm text-body-sm text-on-surface-variant">Course enrollment waitlists and add/drop period scheduling.</p>
      </div>
    </a>
    <a class="group p-6 rounded-lg bg-surface-container-lowest shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col justify-between" href="#academic-programs">
      <div class="flex items-center justify-between mb-4">
        <div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors">
          <span class="material-symbols-outlined text-[24px]">view_timeline</span>
        </div>
        <span class="material-symbols-outlined text-outline group-hover:text-secondary group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-all text-[20px]">north_east</span>
      </div>
      <div>
        <h3 class="font-title-lg text-title-lg text-primary mb-1">Course Schedule</h3>
        <p class="font-body-sm text-body-sm text-on-surface-variant">Interactive directories of lectures, recitations, and lab sections.</p>
      </div>
    </a>
    <a class="group p-6 rounded-lg bg-surface-container-lowest shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col justify-between" href="#academic-calendar">
      <div class="flex items-center justify-between mb-4">
        <div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors">
          <span class="material-symbols-outlined text-[24px]">calendar_month</span>
        </div>
        <span class="material-symbols-outlined text-outline group-hover:text-secondary group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-all text-[20px]">north_east</span>
      </div>
      <div>
        <h3 class="font-title-lg text-title-lg text-primary mb-1">Academic Calendar</h3>
        <p class="font-body-sm text-body-sm text-on-surface-variant">Official semester deadlines, reading periods, and examinations.</p>
      </div>
    </a>
    <a class="group p-6 rounded-lg bg-surface-container-lowest shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col justify-between" href="#research-innovation">
      <div class="flex items-center justify-between mb-4">
        <div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors">
          <span class="material-symbols-outlined text-[24px]">local_library</span>
        </div>
        <span class="material-symbols-outlined text-outline group-hover:text-secondary group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-all text-[20px]">north_east</span>
      </div>
      <div>
        <h3 class="font-title-lg text-title-lg text-primary mb-1">University Library</h3>
        <p class="font-body-sm text-body-sm text-on-surface-variant">Search 4.2M cataloged volumes, rare manuscripts, and JSTOR access.</p>
      </div>
    </a>
    <a class="group p-6 rounded-lg bg-surface-container-lowest shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col justify-between" href="<?= htmlspecialchars($portalUrl) ?>">
      <div class="flex items-center justify-between mb-4">
        <div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors">
          <span class="material-symbols-outlined text-[24px]">devices</span>
        </div>
        <span class="material-symbols-outlined text-outline group-hover:text-secondary group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-all text-[20px]">north_east</span>
      </div>
      <div>
        <h3 class="font-title-lg text-title-lg text-primary mb-1">E-Learning Canvas</h3>
        <p class="font-body-sm text-body-sm text-on-surface-variant">Course modules, digital submissions, and video recitation streams.</p>
      </div>
    </a>
    <a class="group p-6 rounded-lg bg-surface-container-lowest shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col justify-between" href="#research-innovation">
      <div class="flex items-center justify-between mb-4">
        <div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors">
          <span class="material-symbols-outlined text-[24px]">science</span>
        </div>
        <span class="material-symbols-outlined text-outline group-hover:text-secondary group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-all text-[20px]">north_east</span>
      </div>
      <div>
        <h3 class="font-title-lg text-title-lg text-primary mb-1">Research Portal</h3>
        <p class="font-body-sm text-body-sm text-on-surface-variant">Sponsored research opportunities, grants, and high-impact papers.</p>
      </div>
    </a>
    <a class="group p-6 rounded-lg bg-surface-container-lowest shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col justify-between" href="<?= htmlspecialchars($loggedRole === 'student' ? 'dashboard.php?tab=dorm' : $portalUrl) ?>">
      <div class="flex items-center justify-between mb-4">
        <div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors">
          <span class="material-symbols-outlined text-[24px]">support_agent</span>
        </div>
        <span class="material-symbols-outlined text-outline group-hover:text-secondary group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-all text-[20px]">north_east</span>
      </div>
      <div>
        <h3 class="font-title-lg text-title-lg text-primary mb-1">Student Services &amp; Housing</h3>
        <p class="font-body-sm text-body-sm text-on-surface-variant">Housing accommodation, visa advising, bursar, and health wellness.</p>
      </div>
    </a>
  </div>
</section>

<!-- 3. ABOUT THE UNIVERSITY -->
<section id="about-university" class="max-w-7xl mx-auto px-6 lg:px-12 py-20 w-full">
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
    <div class="lg:col-span-7 flex flex-col">
      <div class="inline-flex items-center gap-2 mb-3">
        <span class="w-8 h-[2px] bg-secondary"></span>
        <span class="font-label-md text-label-md text-secondary tracking-widest uppercase font-semibold">Established 1894 • Over a Century of Scholarship</span>
      </div>
      <h2 class="font-headline-lg text-headline-lg text-primary mb-6">
        Advancing Knowledge, Cultivating Integrity, Inspiring Discovery
      </h2>
      <p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed mb-8">
        Chartered in 1894 as an independent institute for technological arts and civic thought, Aethelgard University has evolved into one of the globe's foremost crucibles of innovation. We unite classical inquiry with avant-garde scientific instrumentation, preparing scholars who dissect systemic enigmas and forge equitable futures.
      </p>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
        <div class="bg-surface-container-low p-6 rounded-lg shadow-sm">
          <div class="flex items-center gap-2 mb-2 text-primary font-title-lg text-title-lg">
            <span class="material-symbols-outlined text-secondary text-[22px]">explore</span>
            <h4>Our Mission</h4>
          </div>
          <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
            To ignite transformative discoveries through unapologetic intellectual rigor, ethical technological stewardship, and interdisciplinary partnership.
          </p>
        </div>
        <div class="bg-surface-container-low p-6 rounded-lg shadow-sm">
          <div class="flex items-center gap-2 mb-2 text-primary font-title-lg text-title-lg">
            <span class="material-symbols-outlined text-secondary text-[22px]">visibility</span>
            <h4>Our Vision</h4>
          </div>
          <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
            To serve as the global paragon of human-centric science, fostering leaders capable of addressing climate resilience, ethical AI, and planetary health.
          </p>
        </div>
      </div>
      <div class="bg-surface-container p-6 rounded-lg mb-8">
        <div class="flex items-start gap-4">
          <div class="p-3 bg-primary text-on-primary rounded">
            <span class="material-symbols-outlined text-[24px]">history_edu</span>
          </div>
          <div>
            <span class="font-label-sm text-label-sm text-secondary font-semibold uppercase tracking-wider">Milestone Chronology</span>
            <p class="font-body-sm text-body-sm text-on-surface mt-1 leading-relaxed">
              From an initial founding class of 40 scholars in a solitary sandstone hall to an expansive network spanning 12 faculties, 42 research centers, and over 168,000 alumni shaping enterprise, diplomacy, and science across 140 countries.
            </p>
          </div>
        </div>
      </div>
      <a class="inline-flex items-center gap-3 font-title-lg text-body-md text-primary hover:text-secondary group transition-colors" href="#university-stats">
        <span>Learn More About Our Heritage &amp; Archives</span>
        <span class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
      </a>
    </div>
    <div class="lg:col-span-5 flex flex-col gap-6">
      <div class="relative rounded-2xl overflow-hidden shadow-xl bg-surface-container-highest">
        <img alt="University Chancellor in Academic Robes" class="w-full h-80 object-cover object-center" src="assets/images/chancellor-portrait.jpg"/>
        <div class="p-8 bg-surface-container-lowest">
          <span class="material-symbols-outlined text-secondary text-[40px] opacity-40 mb-3 block">format_quote</span>
          <blockquote class="font-headline-sm text-headline-sm text-primary italic leading-snug mb-6">
            “We do not merely teach students to understand the world as it is—we empower them to architect what it must become.”
          </blockquote>
          <div class="flex items-center justify-between pt-4">
            <div>
              <p class="font-title-lg text-title-lg text-primary">Dr. Eleanor Vance, Ph.D.</p>
              <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Chancellor &amp; Professor of Applied Physics</p>
            </div>
            <div class="w-12 h-12 rounded-full bg-surface-container flex items-center justify-center text-secondary">
              <span class="material-symbols-outlined text-[28px]">verified</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 4. ACADEMIC PROGRAMS -->
<section class="bg-surface-container-low py-20 w-full" id="academic-programs">
  <div class="max-w-7xl mx-auto px-6 lg:px-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
      <div>
        <div class="inline-flex items-center gap-2 mb-2">
          <span class="w-8 h-[2px] bg-secondary"></span>
          <span class="font-label-md text-label-md text-secondary tracking-widest uppercase font-semibold">Undergraduate &amp; Graduate Excellence</span>
        </div>
        <h2 class="font-headline-lg text-headline-lg text-primary">World-Class Academic Programs &amp; Departments</h2>
      </div>
      <p class="font-body-md text-body-md text-on-surface-variant max-w-md">
        Explore specialized disciplines rigorous enough to produce world-renowned innovators and thinkers across scientific frontiers.
      </p>
    </div>
    <!-- Filter Tabs -->
    <div class="flex flex-wrap items-center gap-2 mb-10 pb-2" id="programFilterTabs">
      <button type="button" onclick="filterProgramsByCategory('all', this)" class="program-tab px-5 py-2 rounded-full bg-primary text-on-primary font-body-sm text-body-sm font-medium shadow-sm cursor-pointer">All Faculties</button>
      <button type="button" onclick="filterProgramsByCategory('engineering', this)" class="program-tab px-5 py-2 rounded-full bg-surface-container-lowest text-on-surface hover:bg-surface-container font-body-sm text-body-sm font-medium transition-colors cursor-pointer">Engineering &amp; Computing</button>
      <button type="button" onclick="filterProgramsByCategory('sciences', this)" class="program-tab px-5 py-2 rounded-full bg-surface-container-lowest text-on-surface hover:bg-surface-container font-body-sm text-body-sm font-medium transition-colors cursor-pointer">Applied Sciences</button>
      <button type="button" onclick="filterProgramsByCategory('business', this)" class="program-tab px-5 py-2 rounded-full bg-surface-container-lowest text-on-surface hover:bg-surface-container font-body-sm text-body-sm font-medium transition-colors cursor-pointer">Business &amp; Economics</button>
      <button type="button" onclick="filterProgramsByCategory('humanities', this)" class="program-tab px-5 py-2 rounded-full bg-surface-container-lowest text-on-surface hover:bg-surface-container font-body-sm text-body-sm font-medium transition-colors cursor-pointer">Urban &amp; Infrastructure</button>
    </div>
    <!-- Programs Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="programsGrid">
      <div class="program-card p-8 rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col justify-between" data-category="engineering" data-search="computer engineering neuromorphic quantum robotics">
        <div>
          <div class="flex items-center justify-between mb-4">
            <span class="px-2.5 py-1 rounded bg-secondary-fixed/50 text-on-secondary-fixed font-label-sm text-label-sm font-bold uppercase tracking-wider">ABET Accredited</span>
            <span class="font-label-sm text-label-sm text-outline">B.S. • M.S. • Ph.D.</span>
          </div>
          <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Computer Engineering</h3>
          <p class="font-body-sm text-body-sm text-on-surface-variant mb-6 leading-relaxed">
            Specialized research pathways in neuromorphic hardware, distributed systems, quantum computing, and collaborative autonomous robotics.
          </p>
          <div class="space-y-2 mb-6">
            <div class="flex items-center gap-2 text-body-sm font-body-sm text-on-surface">
              <span class="material-symbols-outlined text-[16px] text-secondary">check_circle</span>
              <span>Neural Accelerator Lab Access</span>
            </div>
            <div class="flex items-center gap-2 text-body-sm font-body-sm text-on-surface">
              <span class="material-symbols-outlined text-[16px] text-secondary">check_circle</span>
              <span>Silicon Prototyping Cleanrooms</span>
            </div>
          </div>
        </div>
        <div class="pt-4 flex items-center justify-between">
          <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">48 Faculty Fellows</span>
          <a class="font-title-lg text-body-sm text-primary font-semibold hover:text-secondary inline-flex items-center gap-1 group" href="register.php">
            <span>Apply &amp; Curriculum</span>
            <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
          </a>
        </div>
      </div>
      <div class="program-card p-8 rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col justify-between" data-category="engineering" data-search="software engineering cloud cryptography compiler cyber">
        <div>
          <div class="flex items-center justify-between mb-4">
            <span class="px-2.5 py-1 rounded bg-surface-variant text-on-surface-variant font-label-sm text-label-sm font-bold uppercase tracking-wider">ABET Accredited</span>
            <span class="font-label-sm text-label-sm text-outline">B.S. • M.S. • Ph.D.</span>
          </div>
          <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Software Engineering</h3>
          <p class="font-body-sm text-body-sm text-on-surface-variant mb-6 leading-relaxed">
            Core immersion into enterprise cloud resilience, verified cryptographic protocols, compiler construction, and human-computer interactions.
          </p>
          <div class="space-y-2 mb-6">
            <div class="flex items-center gap-2 text-body-sm font-body-sm text-on-surface">
              <span class="material-symbols-outlined text-[16px] text-secondary">check_circle</span>
              <span>High-Throughput Distributed Clusters</span>
            </div>
            <div class="flex items-center gap-2 text-body-sm font-body-sm text-on-surface">
              <span class="material-symbols-outlined text-[16px] text-secondary">check_circle</span>
              <span>Cyber Defense War Gaming Sandbox</span>
            </div>
          </div>
        </div>
        <div class="pt-4 flex items-center justify-between">
          <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">36 Faculty Fellows</span>
          <a class="font-title-lg text-body-sm text-primary font-semibold hover:text-secondary inline-flex items-center gap-1 group" href="register.php">
            <span>Apply &amp; Curriculum</span>
            <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
          </a>
        </div>
      </div>
      <div class="program-card p-8 rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col justify-between" data-category="engineering sciences" data-search="electrical engineering photonics lasers microgrid satellite">
        <div>
          <div class="flex items-center justify-between mb-4">
            <span class="px-2.5 py-1 rounded bg-secondary-fixed/50 text-on-secondary-fixed font-label-sm text-label-sm font-bold uppercase tracking-wider">IEEE Partner</span>
            <span class="font-label-sm text-label-sm text-outline">B.S. • M.S. • Ph.D.</span>
          </div>
          <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Electrical Engineering</h3>
          <p class="font-body-sm text-body-sm text-on-surface-variant mb-6 leading-relaxed">
            Investigation of sub-nanometer optoelectronics, smart renewable transmission grids, quantum optics, and RF satellite telecommunications.
          </p>
          <div class="space-y-2 mb-6">
            <div class="flex items-center gap-2 text-body-sm font-body-sm text-on-surface">
              <span class="material-symbols-outlined text-[16px] text-secondary">check_circle</span>
              <span>Photonics &amp; Lasers Cleanroom</span>
            </div>
            <div class="flex items-center gap-2 text-body-sm font-body-sm text-on-surface">
              <span class="material-symbols-outlined text-[16px] text-secondary">check_circle</span>
              <span>Microgrid Test Simulation Facility</span>
            </div>
          </div>
        </div>
        <div class="pt-4 flex items-center justify-between">
          <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">42 Faculty Fellows</span>
          <a class="font-title-lg text-body-sm text-primary font-semibold hover:text-secondary inline-flex items-center gap-1 group" href="register.php">
            <span>Apply &amp; Curriculum</span>
            <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
          </a>
        </div>
      </div>
      <div class="program-card p-8 rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col justify-between" data-category="sciences engineering" data-search="mechanical engineering aerospace robotics fluid titanium">
        <div>
          <div class="flex items-center justify-between mb-4">
            <span class="px-2.5 py-1 rounded bg-surface-variant text-on-surface-variant font-label-sm text-label-sm font-bold uppercase tracking-wider">ABET Accredited</span>
            <span class="font-label-sm text-label-sm text-outline">B.S. • M.S. • Ph.D.</span>
          </div>
          <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Mechanical Engineering</h3>
          <p class="font-body-sm text-body-sm text-on-surface-variant mb-6 leading-relaxed">
            Advancing supersonic aerospace dynamics, robotic prosthesis biomechanics, continuum fluid dynamics, and additive titanium manufacturing.
          </p>
          <div class="space-y-2 mb-6">
            <div class="flex items-center gap-2 text-body-sm font-body-sm text-on-surface">
              <span class="material-symbols-outlined text-[16px] text-secondary">check_circle</span>
              <span>Mach 4 Subsonic Wind Tunnel</span>
            </div>
            <div class="flex items-center gap-2 text-body-sm font-body-sm text-on-surface">
              <span class="material-symbols-outlined text-[16px] text-secondary">check_circle</span>
              <span>Rapid Prototyping Foundry</span>
            </div>
          </div>
        </div>
        <div class="pt-4 flex items-center justify-between">
          <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">51 Faculty Fellows</span>
          <a class="font-title-lg text-body-sm text-primary font-semibold hover:text-secondary inline-flex items-center gap-1 group" href="register.php">
            <span>Apply &amp; Curriculum</span>
            <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
          </a>
        </div>
      </div>
      <div class="program-card p-8 rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col justify-between" data-category="humanities sciences" data-search="civil urban engineering seismic structures hydrology">
        <div>
          <div class="flex items-center justify-between mb-4">
            <span class="px-2.5 py-1 rounded bg-secondary-fixed/50 text-on-secondary-fixed font-label-sm text-label-sm font-bold uppercase tracking-wider">ASCE Partner</span>
            <span class="font-label-sm text-label-sm text-outline">B.S. • M.S. • Ph.D.</span>
          </div>
          <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Civil &amp; Urban Engineering</h3>
          <p class="font-body-sm text-body-sm text-on-surface-variant mb-6 leading-relaxed">
            Engineering seismic resilient structures, carbon-negative cementitious polymers, and closed-loop watershed purification networks.
          </p>
          <div class="space-y-2 mb-6">
            <div class="flex items-center gap-2 text-body-sm font-body-sm text-on-surface">
              <span class="material-symbols-outlined text-[16px] text-secondary">check_circle</span>
              <span>Multi-Axis Seismic Shake Table</span>
            </div>
            <div class="flex items-center gap-2 text-body-sm font-body-sm text-on-surface">
              <span class="material-symbols-outlined text-[16px] text-secondary">check_circle</span>
              <span>Hydrology Environmental Flumes</span>
            </div>
          </div>
        </div>
        <div class="pt-4 flex items-center justify-between">
          <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">34 Faculty Fellows</span>
          <a class="font-title-lg text-body-sm text-primary font-semibold hover:text-secondary inline-flex items-center gap-1 group" href="register.php">
            <span>Apply &amp; Curriculum</span>
            <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
          </a>
        </div>
      </div>
      <div class="program-card p-8 rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col justify-between" data-category="business humanities" data-search="business administration economics fintech logistics venture">
        <div>
          <div class="flex items-center justify-between mb-4">
            <span class="px-2.5 py-1 rounded bg-secondary-fixed/50 text-on-secondary-fixed font-label-sm text-label-sm font-bold uppercase tracking-wider">AACSB Accredited</span>
            <span class="font-label-sm text-label-sm text-outline">B.B.A. • M.B.A. • Ph.D.</span>
          </div>
          <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Business Administration</h3>
          <p class="font-body-sm text-body-sm text-on-surface-variant mb-6 leading-relaxed">
            Equipping quantitative executives in fintech algorithms, decarbonized global logistics, behavioral microeconomics, and ethical leadership.
          </p>
          <div class="space-y-2 mb-6">
            <div class="flex items-center gap-2 text-body-sm font-body-sm text-on-surface">
              <span class="material-symbols-outlined text-[16px] text-secondary">check_circle</span>
              <span>Bloomberg Financial Trading Suite</span>
            </div>
            <div class="flex items-center gap-2 text-body-sm font-body-sm text-on-surface">
              <span class="material-symbols-outlined text-[16px] text-secondary">check_circle</span>
              <span>Venture Incubation Studio</span>
            </div>
          </div>
        </div>
        <div class="pt-4 flex items-center justify-between">
          <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">58 Faculty Fellows</span>
          <a class="font-title-lg text-body-sm text-primary font-semibold hover:text-secondary inline-flex items-center gap-1 group" href="register.php">
            <span>Apply &amp; Curriculum</span>
            <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
          </a>
        </div>
      </div>
    </div>
    <!-- Action Card -->
    <div class="mt-8 p-6 rounded-xl bg-primary text-on-primary flex flex-col sm:flex-row items-center justify-between gap-4 shadow-md">
      <div class="flex items-center gap-4">
        <span class="material-symbols-outlined text-secondary-fixed text-[36px]">menu_book</span>
        <div>
          <h4 class="font-title-lg text-title-lg font-semibold">Interested in other disciplines?</h4>
          <p class="font-body-sm text-body-sm text-surface-variant">We offer 48 undergraduate majors and 72 advanced graduate degree tracks.</p>
        </div>
      </div>
      <a class="px-6 py-2.5 rounded bg-surface-container-lowest text-primary font-title-lg text-body-sm hover:bg-surface-container transition-colors whitespace-nowrap" href="register.php">
        View All 48 Departments
      </a>
    </div>
  </div>
</section>

<!-- 5. UNIVERSITY STATISTICS -->
<section id="university-stats" class="w-full bg-primary text-on-primary py-20">
  <div class="max-w-7xl mx-auto px-6 lg:px-12">
    <div class="grid grid-cols-2 md:grid-cols-5 gap-8 lg:gap-12 text-center md:text-left">
      <div class="flex flex-col">
        <span class="font-display-hero text-headline-lg lg:text-display-hero text-secondary-fixed tracking-tight font-semibold">24,800+</span>
        <span class="font-title-lg text-title-lg text-on-primary mt-1 font-medium">Enrolled Scholars</span>
        <span class="font-body-sm text-body-sm text-surface-variant mt-1">Undergraduate &amp; postgraduate (<?= number_format($stats['students_count']) ?> active in portal)</span>
      </div>
      <div class="flex flex-col">
        <span class="font-display-hero text-headline-lg lg:text-display-hero text-secondary-fixed tracking-tight font-semibold">1,420</span>
        <span class="font-title-lg text-title-lg text-on-primary mt-1 font-medium">Distinguished Faculty</span>
        <span class="font-body-sm text-body-sm text-surface-variant mt-1">Full-time professors, investigators, and fellows</span>
      </div>
      <div class="flex flex-col">
        <span class="font-display-hero text-headline-lg lg:text-display-hero text-secondary-fixed tracking-tight font-semibold">12</span>
        <span class="font-title-lg text-title-lg text-on-primary mt-1 font-medium">Colleges &amp; Institutes</span>
        <span class="font-body-sm text-body-sm text-surface-variant mt-1"><?= number_format($stats['rooms_count']) ?> dormitory rooms managed live</span>
      </div>
      <div class="flex flex-col">
        <span class="font-display-hero text-headline-lg lg:text-display-hero text-secondary-fixed tracking-tight font-semibold">168,000+</span>
        <span class="font-title-lg text-title-lg text-on-primary mt-1 font-medium">Global Alumni</span>
        <span class="font-body-sm text-body-sm text-surface-variant mt-1">Active networks spanning 140 countries globally</span>
      </div>
      <div class="flex flex-col col-span-2 md:col-span-1">
        <span class="font-display-hero text-headline-lg lg:text-display-hero text-secondary-fixed tracking-tight font-semibold">$420M</span>
        <span class="font-title-lg text-title-lg text-on-primary mt-1 font-medium">Annual Research</span>
        <span class="font-body-sm text-body-sm text-surface-variant mt-1">Sponsored grant expenditures and public awards</span>
      </div>
    </div>
  </div>
</section>

<!-- 6. LATEST NEWS & ANNOUNCEMENTS -->
<section id="news-events" class="max-w-7xl mx-auto px-6 lg:px-12 py-20 w-full">
  <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
    <div>
      <div class="inline-flex items-center gap-2 mb-2">
        <span class="w-8 h-[2px] bg-secondary"></span>
        <span class="font-label-md text-label-md text-secondary tracking-widest uppercase font-semibold">Campus Dispatches</span>
      </div>
      <h2 class="font-headline-lg text-headline-lg text-primary">Latest News &amp; Breakthroughs</h2>
    </div>
    <a class="font-title-lg text-body-md text-primary font-semibold hover:text-secondary inline-flex items-center gap-1 group" href="<?= htmlspecialchars($portalUrl) ?>">
      <span>University Press Room</span>
      <span class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
    </a>
  </div>
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    <div class="lg:col-span-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <article class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow flex flex-col">
        <div class="h-44 overflow-hidden relative">
          <img alt="Bioengineering Laboratory" class="w-full h-full object-cover" src="assets/images/news-bioengineering.jpg"/>
          <span class="absolute top-3 left-3 px-2 py-1 rounded bg-primary text-on-primary text-label-sm font-label-sm uppercase tracking-wider font-semibold">Research</span>
        </div>
        <div class="p-6 flex flex-col justify-between flex-1">
          <div>
            <div class="flex items-center gap-2 text-label-sm font-label-sm text-outline mb-2">
              <span>March 28, 2025</span>
              <span>•</span>
              <span>4 min read</span>
            </div>
            <h3 class="font-title-lg text-title-lg text-primary hover:text-secondary cursor-pointer leading-snug mb-3">
              Bioengineering Lab Discovers Targeted Enzyme Therapy for Neurodegenerative Conditions
            </h3>
          </div>
          <a class="inline-flex items-center gap-1 text-label-md font-label-md font-semibold text-primary hover:text-secondary mt-4 group" href="#research-innovation">
            <span>Read Full Paper</span>
            <span class="material-symbols-outlined text-[14px] group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
          </a>
        </div>
      </article>
      <article class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow flex flex-col">
        <div class="h-44 overflow-hidden relative">
          <img alt="Quantum Computing Center" class="w-full h-full object-cover" src="assets/images/news-quantum-center.jpg"/>
          <span class="absolute top-3 left-3 px-2 py-1 rounded bg-secondary text-on-secondary text-label-sm font-label-sm uppercase tracking-wider font-semibold">Campus</span>
        </div>
        <div class="p-6 flex flex-col justify-between flex-1">
          <div>
            <div class="flex items-center gap-2 text-label-sm font-label-sm text-outline mb-2">
              <span>March 24, 2025</span>
              <span>•</span>
              <span>3 min read</span>
            </div>
            <h3 class="font-title-lg text-title-lg text-primary hover:text-secondary cursor-pointer leading-snug mb-3">
              New $85M Quantum Computing Center Breaks Ground on North Quadrangle
            </h3>
          </div>
          <a class="inline-flex items-center gap-1 text-label-md font-label-md font-semibold text-primary hover:text-secondary mt-4 group" href="#research-innovation">
            <span>Read Announcement</span>
            <span class="material-symbols-outlined text-[14px] group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
          </a>
        </div>
      </article>
      <article class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow flex flex-col">
        <div class="h-44 overflow-hidden relative">
          <img alt="National Academy of Engineering Faculty" class="w-full h-full object-cover" src="assets/images/news-faculty-award.jpg"/>
          <span class="absolute top-3 left-3 px-2 py-1 rounded bg-inverse-surface text-on-primary text-label-sm font-label-sm uppercase tracking-wider font-semibold">Accolade</span>
        </div>
        <div class="p-6 flex flex-col justify-between flex-1">
          <div>
            <div class="flex items-center gap-2 text-label-sm font-label-sm text-outline mb-2">
              <span>March 19, 2025</span>
              <span>•</span>
              <span>2 min read</span>
            </div>
            <h3 class="font-title-lg text-title-lg text-primary hover:text-secondary cursor-pointer leading-snug mb-3">
              Faculty Trio Named to Prestigious National Academy of Engineering
            </h3>
          </div>
          <a class="inline-flex items-center gap-1 text-label-md font-label-md font-semibold text-primary hover:text-secondary mt-4 group" href="#about-university">
            <span>View Faculty Profiles</span>
            <span class="material-symbols-outlined text-[14px] group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
          </a>
        </div>
      </article>
    </div>
    <div class="lg:col-span-4 bg-surface-container p-6 rounded-xl shadow-sm flex flex-col justify-between">
      <div>
        <?php
        $enNoticeCalls = is_array($landingFestivalCalls ?? null) ? $landingFestivalCalls : [];
        $enCatTagMap = [
            'all'        => ['label' => 'General Notice', 'cls' => 'bg-primary-fixed text-on-primary-fixed'],
            'general'    => ['label' => 'General Notice', 'cls' => 'bg-primary-fixed text-on-primary-fixed'],
            'sports'     => ['label' => 'Sports', 'cls' => 'bg-emerald-100 text-emerald-800'],
            'technical'  => ['label' => 'Technical & Inventions', 'cls' => 'bg-blue-100 text-blue-800'],
            'robotics'   => ['label' => 'Robotics & AI', 'cls' => 'bg-cyan-100 text-cyan-800'],
            'cultural'   => ['label' => 'Cultural & Arts', 'cls' => 'bg-rose-100 text-rose-800'],
            'religious'  => ['label' => 'Religious & Quranic', 'cls' => 'bg-amber-100 text-amber-800'],
            'skillBased' => ['label' => 'Skill-Based', 'cls' => 'bg-indigo-100 text-indigo-800'],
        ];
        $enStatusTagMap = [
            'active'   => ['label' => 'Active', 'cls' => 'bg-emerald-100 text-emerald-800'],
            'upcoming' => ['label' => 'Upcoming', 'cls' => 'bg-amber-100 text-amber-800'],
            'expired'  => ['label' => 'Closed', 'cls' => 'bg-slate-100 text-slate-600'],
        ];
        ?>
        <div class="flex items-center justify-between gap-2 mb-4 text-primary">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-secondary text-[24px]">campaign</span>
            <h3 class="font-title-lg text-title-lg font-semibold">Campus Notices &amp; Bulletin</h3>
          </div>
          <?php if (!empty($enNoticeCalls)): ?>
            <span class="px-2 py-0.5 rounded bg-surface-container-lowest text-primary font-label-sm text-label-sm font-semibold">
              <?= count($enNoticeCalls) ?> Calls
            </span>
          <?php endif; ?>
        </div>

        <?php if (empty($enNoticeCalls)): ?>
          <div class="p-6 bg-surface-container-lowest rounded-lg shadow-sm text-center">
            <span class="material-symbols-outlined text-outline text-[32px] mb-2">notifications_none</span>
            <p class="font-body-sm text-body-sm text-on-surface-variant">
              No active calls or announcements are currently published.
            </p>
          </div>
        <?php else: ?>
          <div class="space-y-3 max-h-96 overflow-y-auto pr-0.5" id="landingNoticeBoardList">
            <?php foreach ($enNoticeCalls as $call):
              $catKey = (string)($call['_category'] ?? $call['target_category'] ?? 'all');
              $catInfo = $enCatTagMap[$catKey] ?? $enCatTagMap['all'];
              $statusKey = (string)($call['_status'] ?? 'active');
              $statusInfo = $enStatusTagMap[$statusKey] ?? $enStatusTagMap['active'];
              $teamName = trim((string)($call['target_sports_team'] ?? ''));
              $skillName = trim((string)($call['target_skill'] ?? ''));
              $callTitle = trim((string)($call['title'] ?? ''));
              $callBody = trim((string)($call['_content'] ?? $call['content'] ?? $call['description'] ?? ''));
              $callStart = trim((string)($call['_start_date'] ?? $call['start_date'] ?? ''));
              $callDeadline = trim((string)($call['_deadline_date'] ?? $call['deadline_date'] ?? ''));
              $callIssuer = trim((string)($call['_issued_by'] ?? $call['issued_by'] ?? ''));
              $tagsForModal = [
                  ['label' => $catInfo['label'], 'cls' => $catInfo['cls']],
              ];
              if ($teamName !== '') {
                  $tagsForModal[] = ['label' => 'Team: ' . $teamName, 'cls' => 'bg-secondary-fixed text-on-secondary-fixed'];
              }
              if ($skillName !== '') {
                  $tagsForModal[] = ['label' => 'Skill: ' . $skillName, 'cls' => 'bg-indigo-100 text-indigo-800'];
              }
              $tagsForModal[] = ['label' => $statusInfo['label'], 'cls' => $statusInfo['cls']];
              $modalPayload = [
                  'title' => $callTitle,
                  'content' => $callBody,
                  'start_date' => $callStart,
                  'deadline_date' => $callDeadline,
                  'issued_by' => $callIssuer,
                  'tags' => $tagsForModal,
              ];
              $searchText = trim($callTitle . ' ' . $callBody . ' ' . $catInfo['label'] . ' ' . $teamName . ' ' . $skillName . ' ' . $statusInfo['label']);
            ?>
              <div
                class="notice-call-card p-4 bg-surface-container-lowest rounded-lg shadow-sm hover:shadow-md transition-all cursor-pointer <?= $statusKey === 'expired' ? 'opacity-75' : '' ?>"
                data-search="<?= htmlspecialchars($searchText, ENT_QUOTES, 'UTF-8') ?>"
                data-call="<?= htmlspecialchars(json_encode($modalPayload, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8') ?>"
                onclick="openNoticeCallModal(this)"
              >
                <div class="flex flex-wrap items-center gap-1.5 mb-2">
                  <span class="inline-block px-2 py-0.5 rounded font-label-sm text-label-sm font-semibold <?= $catInfo['cls'] ?>">
                    <?= htmlspecialchars($catInfo['label'], ENT_QUOTES, 'UTF-8') ?>
                  </span>
                  <?php if ($teamName !== ''): ?>
                    <span class="inline-block px-2 py-0.5 rounded bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-semibold">
                      Team: <?= htmlspecialchars($teamName, ENT_QUOTES, 'UTF-8') ?>
                    </span>
                  <?php endif; ?>
                  <?php if ($skillName !== ''): ?>
                    <span class="inline-block px-2 py-0.5 rounded bg-indigo-100 text-indigo-800 font-label-sm text-label-sm font-semibold">
                      Skill: <?= htmlspecialchars($skillName, ENT_QUOTES, 'UTF-8') ?>
                    </span>
                  <?php endif; ?>
                  <span class="inline-block px-2 py-0.5 rounded font-label-sm text-label-sm font-semibold <?= $statusInfo['cls'] ?>">
                    <?= htmlspecialchars($statusInfo['label'], ENT_QUOTES, 'UTF-8') ?>
                  </span>
                </div>
                <h4 class="font-title-lg text-body-md font-semibold text-primary leading-snug">
                  <?= htmlspecialchars($callTitle, ENT_QUOTES, 'UTF-8') ?>
                </h4>
                <?php if ($callBody !== ''): ?>
                  <p class="font-body-sm text-body-sm text-on-surface-variant mt-1 line-clamp-2">
                    <?= htmlspecialchars($callBody, ENT_QUOTES, 'UTF-8') ?>
                  </p>
                <?php endif; ?>
                <div class="mt-2.5 pt-2 border-t border-surface-variant/40 flex items-center justify-between gap-2 text-label-sm font-label-sm text-outline">
                  <span>
                    <?php if ($statusKey === 'upcoming' && $callStart !== ''): ?>
                      Starts: <?= htmlspecialchars($callStart, ENT_QUOTES, 'UTF-8') ?>
                    <?php elseif ($callDeadline !== ''): ?>
                      Deadline: <?= htmlspecialchars($callDeadline, ENT_QUOTES, 'UTF-8') ?>
                    <?php elseif ($callIssuer !== ''): ?>
                      <?= htmlspecialchars($callIssuer, ENT_QUOTES, 'UTF-8') ?>
                    <?php endif; ?>
                  </span>
                  <span class="text-primary font-semibold">Details</span>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
          <p id="landingNoticeSearchEmpty" class="hidden p-4 bg-surface-container-lowest rounded-lg text-center font-body-sm text-body-sm text-on-surface-variant">
            No matching calls found for your search.
          </p>
        <?php endif; ?>
      </div>
      <a class="inline-flex items-center justify-between text-body-sm font-body-sm font-semibold text-primary hover:text-secondary mt-6 pt-4 border-t border-surface-variant/50" href="bulletins.php?type=call">
        <span>Show More Official Calls</span>
        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
      </a>
    </div>
  </div>
</section>

<!-- 7. RESEARCH & INNOVATION -->
<section id="research-innovation" class="bg-surface-container-low py-20 w-full">
  <div class="max-w-7xl mx-auto px-6 lg:px-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
      <div>
        <div class="inline-flex items-center gap-2 mb-2">
          <span class="w-8 h-[2px] bg-secondary"></span>
          <span class="font-label-md text-label-md text-secondary tracking-widest uppercase font-semibold">Transformative Inquiry</span>
        </div>
        <h2 class="font-headline-lg text-headline-lg text-primary">Pioneering Research &amp; Ventures</h2>
      </div>
      <p class="font-body-md text-body-md text-on-surface-variant max-w-md">
        Bridging speculative fundamental physics with venture-scale commercialization to solve global challenges.
      </p>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
      <div class="lg:col-span-7 space-y-6">
        <div class="p-8 rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-all flex flex-col md:flex-row gap-6 items-center">
          <div class="w-full md:w-48 h-36 rounded-lg overflow-hidden flex-shrink-0 bg-surface-container">
            <img alt="Autonomous Systems and Robotics Lab" class="w-full h-full object-cover" src="assets/images/lab-robotics.jpg"/>
          </div>
          <div>
            <div class="inline-block px-2.5 py-0.5 rounded bg-surface-container text-on-surface-variant text-label-sm font-label-sm uppercase font-semibold mb-2">Institute Lab</div>
            <h3 class="font-title-lg text-title-lg text-primary mb-2">Autonomous Systems &amp; Robotics Laboratory (ASRL)</h3>
            <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed mb-4">
              Pioneering multi-agent subterranean mapping drones, bio-inspired robotic exoskeletons, and neuromorphic real-time SLAM algorithms.
            </p>
            <a class="font-title-lg text-body-sm text-primary font-semibold hover:text-secondary inline-flex items-center gap-1 group" href="<?= htmlspecialchars($portalUrl) ?>">
              <span>Explore Lab Projects</span>
              <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
            </a>
          </div>
        </div>
        <div class="p-8 rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-all flex flex-col md:flex-row gap-6 items-center">
          <div class="w-full md:w-48 h-36 rounded-lg overflow-hidden flex-shrink-0 bg-surface-container">
            <img alt="Center for Sustainable Energy and Carbon Capture" class="w-full h-full object-cover" src="assets/images/lab-clean-energy.jpg"/>
          </div>
          <div>
            <div class="inline-block px-2.5 py-0.5 rounded bg-surface-container text-on-surface-variant text-label-sm font-label-sm uppercase font-semibold mb-2">Clean Energy</div>
            <h3 class="font-title-lg text-title-lg text-primary mb-2">Center for Sustainable Energy &amp; Carbon Capture</h3>
            <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed mb-4">
              Deploying solid-sorbent direct air capture pilot plants and metal-organic frameworks for modular clean hydrogen storage.
            </p>
            <a class="font-title-lg text-body-sm text-primary font-semibold hover:text-secondary inline-flex items-center gap-1 group" href="<?= htmlspecialchars($portalUrl) ?>">
              <span>Explore Research Facility</span>
              <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
            </a>
          </div>
        </div>
        <div class="p-8 rounded-xl bg-primary text-on-primary shadow-md flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
          <div>
            <span class="px-2.5 py-1 rounded bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm uppercase font-bold tracking-wider">Student Incubator</span>
            <h3 class="font-headline-sm text-headline-sm text-on-primary mt-2 mb-2">The Foundry Startup Accelerator</h3>
            <p class="font-body-sm text-body-sm text-surface-variant max-w-lg">
              42 student-founded venture startups backed in 2024 with over $65M in subsequent Series A venture financing.
            </p>
          </div>
          <a class="px-5 py-3 rounded bg-secondary text-on-secondary font-title-lg text-body-sm hover:bg-secondary-container hover:text-on-secondary-container transition-colors whitespace-nowrap shadow-sm" href="register.php">
            Apply to Cohort
          </a>
        </div>
      </div>
      <div class="lg:col-span-5 bg-surface-container-lowest p-8 rounded-xl shadow-sm flex flex-col justify-between">
        <?php
        $enAchievements = array_slice(is_array($landingAchievements ?? null) ? $landingAchievements : [], 0, 3);
        $enAchCatMap = function_exists('samad_landing_category_maps') ? samad_landing_category_maps('en') : [];
        ?>
        <div>
          <div class="flex items-center justify-between pb-6 mb-6 border-b border-surface-variant/40">
            <div class="flex items-center gap-3">
              <span class="material-symbols-outlined text-secondary text-[26px]">library_books</span>
              <h3 class="font-headline-sm text-headline-sm text-primary">Selected Achievements</h3>
            </div>
            <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Campus Highlights</span>
          </div>

          <?php if (empty($enAchievements)): ?>
            <div class="py-10 px-4 text-center rounded-lg bg-surface-container-low">
              <span class="material-symbols-outlined text-outline text-[32px] mb-2">workspace_premium</span>
              <p class="font-body-sm text-body-sm text-on-surface-variant">
                No achievements have been published yet.
              </p>
            </div>
          <?php else: ?>
            <div class="space-y-6">
              <?php foreach ($enAchievements as $idx => $ach):
                $achCatKey = (string)($ach['_category'] ?? $ach['target_category'] ?? 'all');
                $achCatInfo = $enAchCatMap[$achCatKey] ?? ['label' => 'Achievement', 'cls' => 'bg-surface-container text-primary'];
                $achDateLabel = function_exists('samad_landing_format_calendar_range')
                    ? samad_landing_format_calendar_range($ach['_start_date'] ?? '', $ach['_deadline_date'] ?? '', 'en')
                    : (string)($ach['_deadline_date'] ?? '');
                $achTitle = trim((string)($ach['title'] ?? ''));
                $achBody = trim((string)($ach['_content'] ?? ''));
                $achDomain = trim((string)($ach['target_skill'] ?? ''));
                $achIssuer = trim((string)($ach['_issued_by'] ?? ''));
                $achPinned = !empty($ach['_is_pinned']);
                $achTags = [['label' => $achCatInfo['label'], 'cls' => $achCatInfo['cls']]];
                if ($achPinned) {
                    $achTags[] = ['label' => 'Pinned', 'cls' => 'bg-amber-100 text-amber-800'];
                }
                if ($achDomain !== '') {
                    $achTags[] = ['label' => 'Domain: ' . $achDomain, 'cls' => 'bg-indigo-100 text-indigo-800'];
                }
                $achPayload = [
                    'title' => $achTitle,
                    'content' => $achBody,
                    'start_date' => $ach['_start_date'] ?? '',
                    'deadline_date' => $ach['_deadline_date'] ?? '',
                    'issued_by' => $achIssuer,
                    'domain' => $achDomain,
                    'tags' => $achTags,
                ];
                $isLastAch = ($idx === count($enAchievements) - 1);
              ?>
                <div class="<?= $isLastAch ? '' : 'pb-6 border-b border-surface-variant/40' ?> cursor-pointer" data-call="<?= htmlspecialchars(json_encode($achPayload, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8') ?>" onclick="openNoticeCallModal(this)">
                  <div class="flex flex-wrap items-center gap-2 mb-1.5 text-label-sm font-label-sm">
                    <span class="px-2 py-0.5 rounded font-semibold <?= $achCatInfo['cls'] ?>">
                      <?= htmlspecialchars($achCatInfo['label'], ENT_QUOTES, 'UTF-8') ?>
                    </span>
                    <?php if ($achPinned): ?>
                      <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-amber-100 text-amber-800 font-semibold">
                        <span>📌</span>
                        <span>Pinned</span>
                      </span>
                    <?php endif; ?>
                    <?php if ($achDateLabel !== ''): ?>
                      <span class="text-outline"><?= htmlspecialchars($achDateLabel, ENT_QUOTES, 'UTF-8') ?></span>
                    <?php endif; ?>
                  </div>
                  <h4 class="font-title-lg text-body-md font-semibold text-primary hover:text-secondary leading-snug">
                    <?= htmlspecialchars($achTitle, ENT_QUOTES, 'UTF-8') ?>
                  </h4>
                  <?php if ($achBody !== ''): ?>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-1.5 line-clamp-2">
                      <?= htmlspecialchars($achBody, ENT_QUOTES, 'UTF-8') ?>
                    </p>
                  <?php endif; ?>
                  <?php if ($achDomain !== ''): ?>
                    <div class="mt-2 text-label-sm font-label-sm text-secondary font-medium">
                      Domain: <?= htmlspecialchars($achDomain, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                  <?php endif; ?>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
        <a class="mt-6 pt-4 border-t border-surface-variant/40 inline-flex items-center justify-between font-title-lg text-body-sm text-primary font-semibold hover:text-secondary" href="bulletins.php?type=achievement">
          <span>Show More Achievements</span>
          <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- 8. CAMPUS LIFE -->
<section id="campus-life" class="max-w-7xl mx-auto px-6 lg:px-12 py-20 w-full">
  <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
    <div>
      <div class="inline-flex items-center gap-2 mb-2">
        <span class="w-8 h-[2px] bg-secondary"></span>
        <span class="font-label-md text-label-md text-secondary tracking-widest uppercase font-semibold">Community &amp; Experience</span>
      </div>
      <h2 class="font-headline-lg text-headline-lg text-primary">Vibrant Collegiate Life</h2>
    </div>
    <p class="font-body-md text-body-md text-on-surface-variant max-w-md">
      Beyond classroom mastery, discover an active collegiate ecosystem where intellect, athletics, and cultural expression flourish.
    </p>
  </div>
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div class="group relative rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 bg-surface-container-lowest flex flex-col justify-between p-8">
      <div>
        <div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors mb-6">
          <span class="material-symbols-outlined text-[24px]">apartment</span>
        </div>
        <h3 class="font-headline-sm text-headline-sm text-primary mb-3">Modern Campus Facilities</h3>
        <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed mb-6">
          24/7 Innovation Commons, Olympic Aquatics Complex, 4 sustainable farm-to-table dining halls, and expansive study lawns.
        </p>
      </div>
      <span class="font-label-md text-label-md text-secondary font-semibold uppercase tracking-wider">350 Acres Campus</span>
    </div>
    <div class="group relative rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 bg-surface-container-lowest flex flex-col justify-between p-8">
      <div>
        <div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors mb-6">
          <span class="material-symbols-outlined text-[24px]">groups</span>
        </div>
        <h3 class="font-headline-sm text-headline-sm text-primary mb-3">180+ Student Clubs &amp; Societies</h3>
        <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed mb-6">
          From the collegiate Solar Car Team and Parliamentary Debate Union to Model UN and Aethelgard Chamber Philharmonic.
        </p>
      </div>
      <span class="font-label-md text-label-md text-secondary font-semibold uppercase tracking-wider">Infinite Opportunities</span>
    </div>
    <div class="group relative rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 bg-surface-container-lowest flex flex-col justify-between p-8">
      <div>
        <div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors mb-6">
          <span class="material-symbols-outlined text-[24px]">fitness_center</span>
        </div>
        <h3 class="font-headline-sm text-headline-sm text-primary mb-3">NCAA Division I Athletics</h3>
        <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed mb-6">
          18 Varsity programs, nationally acclaimed rowing boathouse on the river, intramural soccer leagues, and climbing facilities.
        </p>
      </div>
      <span class="font-label-md text-label-md text-secondary font-semibold uppercase tracking-wider">Home of the Hawks</span>
    </div>
    <div class="group relative rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 bg-surface-container-lowest flex flex-col justify-between p-8">
      <div>
        <div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors mb-6">
          <span class="material-symbols-outlined text-[24px]">precision_manufacturing</span>
        </div>
        <h3 class="font-headline-sm text-headline-sm text-primary mb-3">Advanced Maker Spaces</h3>
        <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed mb-6">
          Multi-axis CNC mills, waterjet cutters, automated electronics soldering suites, and rapid laser cutting bays free for student use.
        </p>
      </div>
      <span class="font-label-md text-label-md text-secondary font-semibold uppercase tracking-wider">Open 24 Hours</span>
    </div>
    <div class="group relative rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 bg-surface-container-lowest flex flex-col justify-between p-8">
      <div>
        <div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors mb-6">
          <span class="material-symbols-outlined text-[24px]">bed</span>
        </div>
        <h3 class="font-headline-sm text-headline-sm text-primary mb-3">Residential Colleges</h3>
        <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed mb-6">
          10 tight-knit on-campus residential houses with resident faculty masters, common rooms, libraries, and evening colloquia.
        </p>
      </div>
      <a href="<?= htmlspecialchars($portalUrl) ?>" class="font-label-md text-label-md text-secondary font-semibold uppercase tracking-wider hover:underline">Guaranteed 4-Year Housing →</a>
    </div>
    <div class="group relative rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 bg-surface-container-lowest flex flex-col justify-between p-8">
      <div>
        <div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors mb-6">
          <span class="material-symbols-outlined text-[24px]">how_to_vote</span>
        </div>
        <h3 class="font-headline-sm text-headline-sm text-primary mb-3">Advocacy &amp; Governance</h3>
        <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed mb-6">
          Empowered Student Council with direct voting seats on the University Board of Trustees, managing $3.2M in annual student funds.
        </p>
      </div>
      <span class="font-label-md text-label-md text-secondary font-semibold uppercase tracking-wider">Democratic Voice</span>
    </div>
  </div>
</section>

<!-- 9. EVENTS & ACADEMIC CALENDAR -->
<section id="academic-calendar" class="bg-surface-container-low py-20 w-full">
  <div class="max-w-7xl mx-auto px-6 lg:px-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
      <div class="lg:col-span-7">
        <?php
        $enUpcomingEvents = array_slice(is_array($landingUpcomingEvents ?? null) ? $landingUpcomingEvents : [], 0, 3);
        $enCalendarItems = array_slice(is_array($landingCalendarItems ?? null) ? $landingCalendarItems : [], 0, 4);
        $enEventCatMap = function_exists('samad_landing_category_maps') ? samad_landing_category_maps('en') : [];
        ?>
        <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
          <div>
            <div class="inline-flex items-center gap-2 mb-2">
              <span class="w-8 h-[2px] bg-secondary"></span>
              <span class="font-label-md text-label-md text-secondary tracking-widest uppercase font-semibold">Public Colloquia &amp; Culture</span>
            </div>
            <h2 class="font-headline-lg text-headline-lg text-primary">Upcoming Events</h2>
          </div>
          <a class="font-title-lg text-body-sm text-primary font-semibold hover:text-secondary inline-flex items-center gap-1" href="bulletins.php?type=event">
            <span>Show More Events</span>
            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
          </a>
        </div>

        <?php if (empty($enUpcomingEvents)): ?>
          <div class="p-8 rounded-xl bg-surface-container-lowest shadow-sm text-center">
            <span class="material-symbols-outlined text-outline text-[36px] mb-2">event_busy</span>
            <p class="font-body-md text-body-md text-on-surface-variant">
              No upcoming events have been scheduled yet.
            </p>
          </div>
        <?php else: ?>
          <div class="space-y-4">
            <?php foreach ($enUpcomingEvents as $ev):
              $evParts = $ev['_start_parts'] ?? [];
              $evMonth = ($evParts['month_en'] ?? '') !== '' ? $evParts['month_en'] : 'EVT';
              $evDay = ($evParts['day_str'] ?? '') !== '' ? $evParts['day_str'] : '--';
              $evLoc = trim((string)($ev['_event_location'] ?? ''));
              $evTitle = trim((string)($ev['title'] ?? ''));
              $evBody = trim((string)($ev['_content'] ?? ''));
              $evPinned = !empty($ev['_is_pinned']);
              $evCatKey = (string)($ev['_category'] ?? 'all');
              $evCatInfo = $enEventCatMap[$evCatKey] ?? ['label' => 'Campus Event', 'cls' => 'bg-primary-fixed text-on-primary-fixed'];
              $evTags = [['label' => $evCatInfo['label'], 'cls' => $evCatInfo['cls']]];
              if ($evPinned) {
                  $evTags[] = ['label' => 'Pinned', 'cls' => 'bg-amber-100 text-amber-800'];
              }
              $evPayload = [
                  'title' => $evTitle,
                  'content' => $evBody,
                  'start_date' => $ev['_start_date'] ?? '',
                  'deadline_date' => $ev['_deadline_date'] ?? '',
                  'issued_by' => $ev['_issued_by'] ?? '',
                  'event_location' => $evLoc,
                  'tags' => $evTags,
              ];
            ?>
              <div class="p-6 rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-all flex items-start gap-6 cursor-pointer" data-call="<?= htmlspecialchars(json_encode($evPayload, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8') ?>" onclick="openNoticeCallModal(this)">
                <div class="flex flex-col items-center justify-center w-16 h-18 bg-surface-container rounded-lg p-2 flex-shrink-0 text-center">
                  <span class="font-label-sm text-label-sm text-secondary font-bold uppercase tracking-wider"><?= htmlspecialchars($evMonth, ENT_QUOTES, 'UTF-8') ?></span>
                  <span class="font-headline-md text-headline-md font-semibold text-primary leading-none mt-1"><?= htmlspecialchars($evDay, ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div class="flex-1">
                  <div class="flex flex-wrap items-center gap-2 text-label-sm font-label-sm text-outline mb-1">
                    <?php if ($evPinned): ?>
                      <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-amber-100 text-amber-800 font-semibold">
                        <span>📌</span>
                        <span>Pinned</span>
                      </span>
                    <?php endif; ?>
                    <?php if ($evLoc !== ''): ?>
                      <span class="inline-flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">schedule</span>
                        <span><?= htmlspecialchars($evLoc, ENT_QUOTES, 'UTF-8') ?></span>
                      </span>
                    <?php elseif (!empty($ev['_start_date'])): ?>
                      <span class="inline-flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">calendar_today</span>
                        <span><?= htmlspecialchars($ev['_start_date'], ENT_QUOTES, 'UTF-8') ?></span>
                      </span>
                    <?php endif; ?>
                  </div>
                  <h3 class="font-title-lg text-title-lg text-primary hover:text-secondary leading-snug">
                    <?= htmlspecialchars($evTitle, ENT_QUOTES, 'UTF-8') ?>
                  </h3>
                  <?php if ($evBody !== ''): ?>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed line-clamp-2">
                      <?= htmlspecialchars($evBody, ENT_QUOTES, 'UTF-8') ?>
                    </p>
                  <?php endif; ?>
                  <div class="mt-3 flex items-center gap-4">
                    <span class="font-title-lg text-body-sm text-primary font-semibold hover:text-secondary inline-flex items-center gap-1">
                      <span>Event Details</span>
                      <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </span>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
      <div class="lg:col-span-5 bg-surface-container-lowest p-8 rounded-xl shadow-sm flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between pb-6 mb-6 border-b border-surface-variant/40">
            <div class="flex items-center gap-3">
              <span class="material-symbols-outlined text-secondary text-[26px]">event_note</span>
              <h3 class="font-headline-sm text-headline-sm text-primary">Academic Calendar</h3>
            </div>
            <span class="font-label-sm text-label-sm text-secondary font-bold uppercase">Official Dates</span>
          </div>
          <?php if (empty($enCalendarItems)): ?>
            <div class="py-10 px-4 text-center rounded-lg bg-surface-container-low">
              <span class="material-symbols-outlined text-outline text-[32px] mb-2">calendar_month</span>
              <p class="font-body-sm text-body-sm text-on-surface-variant">
                No academic calendar entries have been published yet.
              </p>
            </div>
          <?php else: ?>
            <div class="space-y-6">
              <?php foreach ($enCalendarItems as $cal):
                $calDateChip = function_exists('samad_landing_format_calendar_range')
                    ? samad_landing_format_calendar_range($cal['_start_date'] ?? '', $cal['_deadline_date'] ?? '', 'en')
                    : (string)($cal['_deadline_date'] ?? '');
                $calTitle = trim((string)($cal['title'] ?? ''));
                $calBody = trim((string)($cal['_content'] ?? ''));
                $calPayload = [
                    'title' => $calTitle,
                    'content' => $calBody,
                    'start_date' => $cal['_start_date'] ?? '',
                    'deadline_date' => $cal['_deadline_date'] ?? '',
                    'issued_by' => $cal['_issued_by'] ?? '',
                    'tags' => [['label' => 'Academic Calendar', 'cls' => 'bg-primary-fixed text-on-primary-fixed']],
                ];
              ?>
                <div class="flex items-start gap-4 cursor-pointer" data-call="<?= htmlspecialchars(json_encode($calPayload, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8') ?>" onclick="openNoticeCallModal(this)">
                  <div class="p-2 rounded bg-surface-container text-primary font-bold text-label-sm font-label-sm whitespace-nowrap">
                    <?= htmlspecialchars($calDateChip !== '' ? $calDateChip : 'Date', ENT_QUOTES, 'UTF-8') ?>
                  </div>
                  <div>
                    <h4 class="font-title-lg text-body-md font-semibold text-primary hover:text-secondary"><?= htmlspecialchars($calTitle, ENT_QUOTES, 'UTF-8') ?></h4>
                    <?php if ($calBody !== ''): ?>
                      <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2"><?= htmlspecialchars($calBody, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
        <a class="mt-8 p-3 rounded bg-surface-container hover:bg-surface-variant text-primary text-center font-title-lg text-body-sm font-semibold transition-colors" href="bulletins.php?type=calendar">
          Show More Academic Calendar
        </a>
      </div>
    </div>
  </div>
</section>

<!-- 10. STUDENT & ALUMNI TESTIMONIALS -->
<section class="max-w-7xl mx-auto px-6 lg:px-12 py-20 w-full">
  <div class="text-center max-w-2xl mx-auto mb-16">
    <div class="inline-flex items-center gap-2 mb-2">
      <span class="w-8 h-[2px] bg-secondary"></span>
      <span class="font-label-md text-label-md text-secondary tracking-widest uppercase font-semibold">Voices of Aethelgard</span>
      <span class="w-8 h-[2px] bg-secondary"></span>
    </div>
    <h2 class="font-headline-lg text-headline-lg text-primary">Scholars Who Lead the World</h2>
    <p class="font-body-md text-body-md text-on-surface-variant mt-2">
      Read firsthand accounts of academic discovery, lifelong fellowship, and global career impact.
    </p>
  </div>
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    <div class="p-8 rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
      <div>
        <div class="flex items-center gap-1 text-secondary mb-4">
          <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">star</span>
          <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">star</span>
          <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">star</span>
          <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">star</span>
          <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">star</span>
        </div>
        <p class="font-body-md text-body-md text-on-surface italic leading-relaxed mb-6">
          “The collaborative culture at Aethelgard is unprecedented. As an undergrad, I was not merely cleaning test tubes—I was co-authoring autonomous perception papers with senior faculty that altered how mobile robots navigate disasters.”
        </p>
      </div>
      <div class="flex items-center gap-4 pt-4 border-t border-surface-variant/40">
        <img alt="Maya Chen" class="w-12 h-12 rounded-full object-cover" src="assets/images/alumni-maya-chen.jpg"/>
        <div>
          <h4 class="font-title-lg text-body-md font-semibold text-primary">Maya Chen, B.S. ’22</h4>
          <p class="font-label-sm text-label-sm text-on-surface-variant">Lead Robotics Engineer, Boston Dynamics</p>
        </div>
      </div>
    </div>
    <div class="p-8 rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
      <div>
        <div class="flex items-center gap-1 text-secondary mb-4">
          <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">star</span>
          <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">star</span>
          <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">star</span>
          <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">star</span>
          <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">star</span>
        </div>
        <p class="font-body-md text-body-md text-on-surface italic leading-relaxed mb-6">
          “My doctoral fellowship gave me direct access to synchrotron beamlines and high-performance computing clusters that very few universities in the world can match. The mentorship here prepared me seamlessly for post-doctoral leadership.”
        </p>
      </div>
      <div class="flex items-center gap-4 pt-4 border-t border-surface-variant/40">
        <img alt="Marcus Vance" class="w-12 h-12 rounded-full object-cover" src="assets/images/alumni-marcus-vance.jpg"/>
        <div>
          <h4 class="font-title-lg text-body-md font-semibold text-primary">Marcus Vance, Ph.D. ’24</h4>
          <p class="font-label-sm text-label-sm text-on-surface-variant">Postdoctoral Fellow at CERN</p>
        </div>
      </div>
    </div>
    <div class="p-8 rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
      <div>
        <div class="flex items-center gap-1 text-secondary mb-4">
          <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">star</span>
          <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">star</span>
          <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">star</span>
          <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">star</span>
          <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">star</span>
        </div>
        <p class="font-body-md text-body-md text-on-surface italic leading-relaxed mb-6">
          “The Foundry incubator at Aethelgard provided the seed capital, legal guidance, and boardroom practice that transformed my dorm-room solar clean-tech idea into a company that now employs 80 people across four continents.”
        </p>
      </div>
      <div class="flex items-center gap-4 pt-4 border-t border-surface-variant/40">
        <img alt="Sophia Lindqvist" class="w-12 h-12 rounded-full object-cover" src="assets/images/alumni-sophia-lindqvist.jpg"/>
        <div>
          <h4 class="font-title-lg text-body-md font-semibold text-primary">Sophia Lindqvist, M.S. ’21</h4>
          <p class="font-label-sm text-label-sm text-on-surface-variant">Co-Founder &amp; CEO, HelioGrid Power</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 11. ADMISSIONS GATEWAY CTA -->
<section class="w-full bg-primary-container text-on-primary py-20 relative overflow-hidden" id="admissions-gateway">
  <div class="absolute -right-24 -bottom-24 w-96 h-96 rounded-full bg-secondary/10 blur-3xl pointer-events-none"></div>
  <div class="max-w-7xl mx-auto px-6 lg:px-12 relative z-10 flex flex-col lg:flex-row items-center justify-between gap-10">
    <div class="max-w-2xl">
      <span class="px-3 py-1 rounded bg-secondary-fixed text-on-secondary-fixed text-label-sm font-label-sm font-bold uppercase tracking-wider mb-4 inline-block">
        Applications for Fall 2025
      </span>
      <h2 class="font-headline-lg text-headline-lg text-on-primary mb-4">
        Begin Your Intellectual Journey at Aethelgard
      </h2>
      <p class="font-body-lg text-body-lg text-surface-variant leading-relaxed">
        Join a storied tradition of thinkers, researchers, and creators. Financial aid is awarded on a need-blind basis for all accepted domestic and international applicants.
      </p>
    </div>
    <div class="flex flex-col sm:flex-row gap-4 w-full lg:w-auto">
      <a class="px-8 py-4 rounded bg-secondary text-on-secondary hover:bg-secondary-container hover:text-on-secondary-container font-title-lg text-body-md text-center transition-colors shadow-lg" href="register.php">
        Start Undergraduate Application
      </a>
      <a class="px-8 py-4 rounded bg-surface-container-lowest/15 hover:bg-surface-container-lowest/25 backdrop-blur text-on-primary font-title-lg text-body-md text-center transition-colors" href="login.php">
        Portal Sign In
      </a>
    </div>
  </div>
</section>
</div>
</main>

<footer id="site-footer" class="w-full bg-surface-container-low text-on-surface mt-16 pt-16 pb-8 border-t border-surface-variant/40">
  <div class="max-w-7xl mx-auto px-6 lg:px-12">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 pb-12 border-b border-surface-variant/50">
      <div class="lg:col-span-1">
        <div class="flex items-center gap-3 mb-4">
          <img alt="Aethelgard University Emblem" class="h-8 w-auto object-contain" src="assets/images/university-emblem.png"/>
          <span class="font-headline-sm text-headline-sm text-primary">AETHELGARD</span>
        </div>
        <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed mb-6">Advancing scientific discovery, humanist ethics, and planetary stewardship through rigorous research and visionary pedagogy since 1894.</p>
        <div class="flex items-center gap-3 text-on-surface-variant">
          <a aria-label="LinkedIn" class="w-8 h-8 rounded-full bg-surface-container flex items-center justify-center hover:bg-primary hover:text-on-primary transition-colors" href="#top"><span class="material-symbols-outlined text-[16px]">corporate_fare</span></a>
          <a aria-label="Persian Version" class="w-8 h-8 rounded-full bg-surface-container flex items-center justify-center hover:bg-primary hover:text-on-primary transition-colors" href="?lang=fa"><span class="material-symbols-outlined text-[16px]">public</span></a>
          <a aria-label="Video Channel" class="w-8 h-8 rounded-full bg-surface-container flex items-center justify-center hover:bg-primary hover:text-on-primary transition-colors" href="#campus-life"><span class="material-symbols-outlined text-[16px]">play_circle</span></a>
          <a aria-label="Publications" class="w-8 h-8 rounded-full bg-surface-container flex items-center justify-center hover:bg-primary hover:text-on-primary transition-colors" href="#research-innovation"><span class="material-symbols-outlined text-[16px]">menu_book</span></a>
        </div>
      </div>
      <div class="flex flex-col">
        <h3 class="font-title-lg text-title-lg text-primary mb-4">Academics &amp; Faculties</h3>
        <ul class="space-y-2.5 font-body-sm text-body-sm text-on-surface-variant">
          <li><a class="hover:text-primary transition-colors" href="#academic-programs">School of Computing</a></li>
          <li><a class="hover:text-primary transition-colors" href="#academic-programs">School of Engineering</a></li>
          <li><a class="hover:text-primary transition-colors" href="#academic-programs">School of Business &amp; Economics</a></li>
          <li><a class="hover:text-primary transition-colors" href="#academic-programs">School of Architecture</a></li>
          <li><a class="hover:text-primary transition-colors" href="#research-innovation">Graduate School of Sciences</a></li>
          <li><a class="hover:text-primary transition-colors" href="#research-innovation">Interdisciplinary Studies</a></li>
        </ul>
      </div>
      <div class="flex flex-col">
        <h3 class="font-title-lg text-title-lg text-primary mb-4">Admissions &amp; Aid</h3>
        <ul class="space-y-2.5 font-body-sm text-body-sm text-on-surface-variant">
          <li><a class="hover:text-primary transition-colors" href="register.php">Undergraduate Applications</a></li>
          <li><a class="hover:text-primary transition-colors" href="register.php">Graduate Admissions</a></li>
          <li><a class="hover:text-primary transition-colors" href="login.php">Tuition &amp; Financial Schedule</a></li>
          <li><a class="hover:text-primary transition-colors" href="#admissions-gateway">Endowed Scholarships</a></li>
          <li><a class="hover:text-primary transition-colors" href="#campus-life">Schedule Campus Tour</a></li>
          <li><a class="hover:text-primary transition-colors" href="?lang=fa">Persian Portal (نسخه فارسی)</a></li>
        </ul>
      </div>
      <div class="flex flex-col">
        <h3 class="font-title-lg text-title-lg text-primary mb-4">Student Resources</h3>
        <ul class="space-y-2.5 font-body-sm text-body-sm text-on-surface-variant">
          <li><a class="hover:text-primary transition-colors" href="login.php">Student Academic Portal</a></li>
          <li><a class="hover:text-primary transition-colors" href="#academic-calendar">Official Academic Calendar</a></li>
          <li><a class="hover:text-primary transition-colors" href="dashboard.php">Student Dashboard</a></li>
          <li><a class="hover:text-primary transition-colors" href="manager_panel.php">University Manager Panel</a></li>
          <li><a class="hover:text-primary transition-colors" href="supervisor_panel.php">Dormitory Supervisor Panel</a></li>
          <li><a class="hover:text-primary transition-colors" href="dashboard.php?tab=dorm">Campus Housing &amp; Dining</a></li>
        </ul>
      </div>
      <div class="flex flex-col">
        <h3 class="font-title-lg text-title-lg text-primary mb-4">Contact &amp; Campus</h3>
        <div class="space-y-3 font-body-sm text-body-sm text-on-surface-variant">
          <p class="leading-relaxed">104 University Avenue<br/>Cambridge, MA 02138, USA</p>
          <p><span class="font-semibold text-on-surface">Tel:</span> +1 (617) 555-0190</p>
          <p><span class="font-semibold text-on-surface">Emergency Line:</span> +1 (617) 555-0911</p>
          <p><span class="font-semibold text-on-surface">Press Office:</span> press@aethelgard.edu</p>
        </div>
      </div>
    </div>
    <div class="pt-8 flex flex-col md:flex-row items-center justify-between gap-4 text-label-md font-label-md text-on-surface-variant">
      <div>© 2025 Aethelgard University. All rights reserved.</div>
      <div class="flex flex-wrap items-center gap-6">
        <a class="hover:text-primary transition-colors" href="?lang=fa">نسخه فارسی</a>
        <a class="hover:text-primary transition-colors" href="login.php">Portal Sign In</a>
        <a class="hover:text-primary transition-colors" href="register.php">Online Registration</a>
        <a class="hover:text-primary transition-colors" href="#site-footer">Web Accessibility (WCAG 2.1 AA)</a>
      </div>
    </div>
  </div>
</footer>

<!-- End Main Portal Footer -->

<!-- Notice Detail Modal -->
<div id="noticeCallModal" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4" onclick="if (event.target === this) closeNoticeCallModal();">
  <div class="bg-surface-container-lowest rounded-2xl shadow-2xl max-w-lg w-full p-6 space-y-4">
    <div class="flex items-start justify-between gap-3 border-b border-surface-variant/50 pb-3">
      <div class="space-y-2">
        <div id="noticeModalTags" class="flex flex-wrap items-center gap-1.5"></div>
        <h3 id="noticeModalTitle" class="font-title-lg text-title-lg text-primary font-bold leading-snug"></h3>
      </div>
      <button type="button" onclick="closeNoticeCallModal()" aria-label="Close" class="w-8 h-8 rounded-full bg-surface-container text-on-surface-variant hover:text-primary flex items-center justify-center cursor-pointer shrink-0">
        <span class="material-symbols-outlined text-[18px]">close</span>
      </button>
    </div>
    <p id="noticeModalBody" class="font-body-sm text-body-sm text-on-surface leading-relaxed whitespace-pre-line max-h-60 overflow-y-auto"></p>
    <div id="noticeModalMeta" class="pt-3 border-t border-surface-variant/50 flex flex-wrap items-center justify-between gap-2 text-label-sm font-label-sm text-on-surface-variant"></div>
    <div class="flex items-center justify-end gap-2 pt-2">
      <button type="button" onclick="closeNoticeCallModal()" class="px-4 py-2 rounded bg-surface-container text-on-surface text-label-md font-semibold cursor-pointer hover:bg-surface-variant transition-colors">
        Close
      </button>
      <a href="<?= htmlspecialchars($portalUrl ?? 'login.php') ?>" class="px-4 py-2 rounded bg-primary text-on-primary text-label-md font-semibold hover:bg-primary-container transition-colors">
        Open Portal
      </a>
    </div>
  </div>
</div>

<script>
function toggleMobileDrawer() {
  const drawer = document.getElementById('mobileNavDrawer');
  if (drawer) drawer.classList.toggle('hidden');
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
  bodyEl.textContent = data.content || 'Full details for this call are available inside the Samad portal.';

  const metaParts = [];
  if (data.event_location) metaParts.push('Schedule & Venue: ' + data.event_location);
  if (data.domain) metaParts.push('Domain: ' + data.domain);
  if (data.start_date && data.deadline_date && data.start_date === data.deadline_date) {
    metaParts.push('Date: ' + data.start_date);
  } else {
    if (data.start_date) metaParts.push('Starts: ' + data.start_date);
    if (data.deadline_date) metaParts.push('Date / Deadline: ' + data.deadline_date);
  }
  if (data.issued_by) metaParts.push('Issued by: ' + data.issued_by);
  metaEl.textContent = metaParts.join('  •  ');

  modal.classList.remove('hidden');
}

function closeNoticeCallModal() {
  const modal = document.getElementById('noticeCallModal');
  if (modal) modal.classList.add('hidden');
}

function filterProgramsByCategory(category, btn) {
  document.querySelectorAll('.program-tab').forEach(b => {
    b.classList.remove('bg-primary', 'text-on-primary', 'shadow-sm');
    b.classList.add('bg-surface-container-lowest', 'text-on-surface');
  });
  if (btn) {
    btn.classList.remove('bg-surface-container-lowest', 'text-on-surface');
    btn.classList.add('bg-primary', 'text-on-primary', 'shadow-sm');
  }
  document.querySelectorAll('.program-card').forEach(card => {
    const cats = (card.getAttribute('data-category') || '').split(/\s+/);
    card.style.display = (category === 'all' || cats.includes(category)) ? '' : 'none';
  });
}

function filterLandingPrograms(query) {
  const q = (query || '').toLowerCase().trim();
  let matchedPrograms = 0;
  document.querySelectorAll('.program-card').forEach(card => {
    const hay = (card.getAttribute('data-search') || '') + ' ' + (card.textContent || '');
    const show = !q || hay.toLowerCase().includes(q);
    card.style.display = show ? '' : 'none';
    if (show) matchedPrograms++;
  });

  let matchedNotices = 0;
  const noticeCards = document.querySelectorAll('.notice-call-card');
  noticeCards.forEach(card => {
    const hay = (card.getAttribute('data-search') || '') + ' ' + (card.textContent || '');
    const show = !q || hay.toLowerCase().includes(q);
    card.style.display = show ? '' : 'none';
    if (show) matchedNotices++;
  });
  const emptyNoticeEl = document.getElementById('landingNoticeSearchEmpty');
  if (emptyNoticeEl) {
    emptyNoticeEl.classList.toggle('hidden', !(q && noticeCards.length > 0 && matchedNotices === 0));
  }

  if (q.length >= 2) {
    const targetId = (matchedPrograms === 0 && matchedNotices > 0) ? 'news-events' : 'academic-programs';
    const target = document.getElementById(targetId);
    if (target) {
      const rect = target.getBoundingClientRect();
      if (rect.top > window.innerHeight || rect.bottom < 0) {
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    }
  }
}
</script>
</body>
</html>
