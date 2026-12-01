<?php
/**
 * توابع کمکی مشترک برای واکشی، دسته‌بندی، تبدیل تاریخ جلالی و اولویت‌بندی پین محتوا
 * (فراخوان‌ها، رویدادهای پیش‌رو، تقویم آموزشی، دستاوردها) برای صفحه لندینگ و صفحه آرشیو یکپارچه
 */

if (!function_exists('samad_landing_gregorian_to_jalali')) {
    function samad_landing_gregorian_to_jalali(int $gy, int $gm, int $gd): array {
        $g_d_m = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
        $jy = ($gy <= 1600) ? 0 : 979;
        $gy -= ($gy <= 1600) ? 621 : 1600;
        $gy2 = ($gm > 2) ? ($gy + 1) : $gy;
        $days = (365 * $gy) + (int)(($gy2 + 3) / 4) - (int)(($gy2 + 99) / 100)
            + (int)(($gy2 + 399) / 400) - 80 + $gd + $g_d_m[$gm - 1];
        $jy += 33 * (int)($days / 12053);
        $days %= 12053;
        $jy += 4 * (int)($days / 1461);
        $days %= 1461;
        if ($days > 365) {
            $jy += (int)(($days - 1) / 365);
            $days = ($days - 1) % 365;
        }
        $jm = ($days < 186) ? 1 + (int)($days / 31) : 7 + (int)(($days - 186) / 30);
        $jd = 1 + (($days < 186) ? ($days % 31) : (($days - 186) % 30));
        return [$jy, $jm, $jd];
    }
}

if (!function_exists('samad_landing_to_persian_digits')) {
    function samad_landing_to_persian_digits(string $str): string {
        $eDigits = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $pDigits = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        return str_replace($eDigits, $pDigits, $str);
    }
}

if (!function_exists('samad_landing_normalize_jalali')) {
    function samad_landing_normalize_jalali(?string $dateStr): string {
        $str = trim((string)$dateStr);
        if ($str === '') {
            return '';
        }
        $pDigits = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹', '٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩', '-'];
        $eDigits = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '/'];
        $norm = str_replace($pDigits, $eDigits, $str);
        if (preg_match('/(\d{4})\/(\d{1,2})\/(\d{1,2})/', $norm, $m)) {
            return sprintf('%04d/%02d/%02d', (int)$m[1], (int)$m[2], (int)$m[3]);
        }
        return '';
    }
}

if (!function_exists('samad_landing_jalali_parts')) {
    function samad_landing_jalali_parts(?string $dateStr): array {
        $norm = samad_landing_normalize_jalali($dateStr);
        $monthsFa = [
            1 => 'فروردین', 2 => 'اردیبهشت', 3 => 'خرداد',
            4 => 'تیر', 5 => 'مرداد', 6 => 'شهریور',
            7 => 'مهر', 8 => 'آبان', 9 => 'آذر',
            10 => 'دی', 11 => 'بهمن', 12 => 'اسفند',
        ];
        $monthsEn = [
            1 => 'FAR', 2 => 'ORD', 3 => 'KHO',
            4 => 'TIR', 5 => 'MOR', 6 => 'SHA',
            7 => 'MEH', 8 => 'ABA', 9 => 'AZA',
            10 => 'DEY', 11 => 'BAH', 12 => 'ESF',
        ];
        if ($norm === '') {
            return [
                'norm' => '',
                'year' => '',
                'year_fa' => '',
                'month_num' => 0,
                'month_fa' => '',
                'month_en' => '',
                'day_num' => 0,
                'day_str' => '',
                'day_fa' => '',
                'short_fa' => trim((string)$dateStr),
                'full_fa' => trim((string)$dateStr),
                'short_en' => trim((string)$dateStr),
                'full_en' => trim((string)$dateStr),
            ];
        }
        $parts = explode('/', $norm);
        $y = (int)$parts[0];
        $m = max(1, min(12, (int)$parts[1]));
        $d = max(1, min(31, (int)$parts[2]));
        $mFa = $monthsFa[$m] ?? '';
        $mEn = $monthsEn[$m] ?? '';
        $dFa = samad_landing_to_persian_digits((string)$d);
        $yFa = samad_landing_to_persian_digits((string)$y);
        $dPadded = sprintf('%02d', $d);
        return [
            'norm' => $norm,
            'year' => (string)$y,
            'year_fa' => $yFa,
            'month_num' => $m,
            'month_fa' => $mFa,
            'month_en' => $mEn,
            'day_num' => $d,
            'day_str' => $dPadded,
            'day_fa' => $dFa,
            'short_fa' => "{$dFa} {$mFa}",
            'full_fa' => "{$dFa} {$mFa} {$yFa}",
            'short_en' => "{$mEn} {$dPadded}",
            'full_en' => $norm,
        ];
    }
}

if (!function_exists('samad_landing_format_calendar_range')) {
    function samad_landing_format_calendar_range(?string $startDate, ?string $deadlineDate, string $lang = 'fa'): string {
        $s = samad_landing_jalali_parts($startDate);
        $d = samad_landing_jalali_parts($deadlineDate);
        if ($lang === 'en') {
            if ($s['norm'] !== '' && $d['norm'] !== '' && $s['norm'] !== $d['norm']) {
                return $s['short_en'] . ' – ' . $d['short_en'];
            }
            if ($s['norm'] !== '') return $s['short_en'];
            if ($d['norm'] !== '') return $d['short_en'];
            return trim((string)($startDate ?: $deadlineDate));
        }
        if ($s['norm'] !== '' && $d['norm'] !== '' && $s['norm'] !== $d['norm']) {
            return $s['short_fa'] . ' – ' . $d['short_fa'];
        }
        if ($s['norm'] !== '') return $s['short_fa'];
        if ($d['norm'] !== '') return $d['short_fa'];
        return samad_landing_to_persian_digits(trim((string)($startDate ?: $deadlineDate)));
    }
}

if (!function_exists('samad_landing_category_maps')) {
    function samad_landing_category_maps(string $lang = 'fa'): array {
        if ($lang === 'en') {
            return [
                'all'        => ['label' => 'General Notice', 'cls' => 'bg-primary-fixed text-on-primary-fixed'],
                'general'    => ['label' => 'General Notice', 'cls' => 'bg-primary-fixed text-on-primary-fixed'],
                'sports'     => ['label' => 'Sports', 'cls' => 'bg-emerald-100 text-emerald-800'],
                'technical'  => ['label' => 'Technical & Inventions', 'cls' => 'bg-blue-100 text-blue-800'],
                'robotics'   => ['label' => 'Robotics & AI', 'cls' => 'bg-cyan-100 text-cyan-800'],
                'cultural'   => ['label' => 'Cultural & Arts', 'cls' => 'bg-rose-100 text-rose-800'],
                'religious'  => ['label' => 'Religious & Quranic', 'cls' => 'bg-amber-100 text-amber-800'],
                'skillBased' => ['label' => 'Skill-Based', 'cls' => 'bg-indigo-100 text-indigo-800'],
            ];
        }
        return [
            'all'        => ['label' => 'فراخوان عمومی', 'cls' => 'bg-primary-fixed text-on-primary-fixed'],
            'general'    => ['label' => 'فراخوان عمومی', 'cls' => 'bg-primary-fixed text-on-primary-fixed'],
            'sports'     => ['label' => 'ورزشی', 'cls' => 'bg-emerald-100 text-emerald-800'],
            'technical'  => ['label' => 'فنی و اختراعات', 'cls' => 'bg-blue-100 text-blue-800'],
            'robotics'   => ['label' => 'رباتیک و هوش مصنوعی', 'cls' => 'bg-cyan-100 text-cyan-800'],
            'cultural'   => ['label' => 'فرهنگی و هنری', 'cls' => 'bg-rose-100 text-rose-800'],
            'religious'  => ['label' => 'قرآنی و معارف', 'cls' => 'bg-amber-100 text-amber-800'],
            'skillBased' => ['label' => 'مهارت‌محور', 'cls' => 'bg-indigo-100 text-indigo-800'],
        ];
    }
}

if (!function_exists('samad_landing_status_maps')) {
    function samad_landing_status_maps(string $lang = 'fa'): array {
        if ($lang === 'en') {
            return [
                'active'   => ['label' => 'Active', 'cls' => 'bg-emerald-100 text-emerald-800'],
                'upcoming' => ['label' => 'Upcoming', 'cls' => 'bg-amber-100 text-amber-800'],
                'expired'  => ['label' => 'Closed', 'cls' => 'bg-slate-100 text-slate-600'],
            ];
        }
        return [
            'active'   => ['label' => 'فعال', 'cls' => 'bg-emerald-100 text-emerald-800'],
            'upcoming' => ['label' => 'به‌زودی', 'cls' => 'bg-amber-100 text-amber-800'],
            'expired'  => ['label' => 'پایان‌یافته', 'cls' => 'bg-slate-100 text-slate-600'],
        ];
    }
}

if (!function_exists('samad_landing_type_maps')) {
    function samad_landing_type_maps(string $lang = 'fa'): array {
        if ($lang === 'en') {
            return [
                'call'        => ['label' => 'Calls & Notices', 'singular' => 'Call', 'icon' => 'campaign'],
                'event'       => ['label' => 'Upcoming Events', 'singular' => 'Event', 'icon' => 'event'],
                'calendar'    => ['label' => 'Academic Calendar', 'singular' => 'Calendar', 'icon' => 'event_note'],
                'achievement' => ['label' => 'Achievements & Projects', 'singular' => 'Achievement', 'icon' => 'workspace_premium'],
            ];
        }
        return [
            'call'        => ['label' => 'فراخوان‌ها و اطلاعیه‌ها', 'singular' => 'فراخوان', 'icon' => 'campaign'],
            'event'       => ['label' => 'رویدادهای پیش‌رو', 'singular' => 'رویداد', 'icon' => 'event'],
            'calendar'    => ['label' => 'تقویم آموزشی', 'singular' => 'تقویم آموزشی', 'icon' => 'event_note'],
            'achievement' => ['label' => 'دستاوردها و پروژه‌های منتخب', 'singular' => 'دستاورد', 'icon' => 'workspace_premium'],
        ];
    }
}

if (!function_exists('samad_landing_get_bulletins')) {
    function samad_landing_get_bulletins(PDO $pdo): array {
        list($tjy, $tjm, $tjd) = samad_landing_gregorian_to_jalali((int)date('Y'), (int)date('n'), (int)date('j'));
        $todayJalaliNorm = sprintf('%04d/%02d/%02d', $tjy, $tjm, $tjd);

        $byType = [
            'call' => [],
            'event' => [],
            'calendar' => [],
            'achievement' => [],
        ];
        $allItems = [];

        try {
            $stmt = $pdo->query("SELECT * FROM `festival_calls` ORDER BY `id` DESC");
            if (!$stmt) {
                return ['all' => [], 'by_type' => $byType, 'today_jalali' => $todayJalaliNorm];
            }
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                if (array_key_exists('is_active', $row) && $row['is_active'] !== null && (int)$row['is_active'] === 0) {
                    continue;
                }
                $entryType = trim((string)($row['entry_type'] ?? 'call'));
                if (!isset($byType[$entryType])) {
                    $entryType = 'call';
                }
                $cat = trim((string)($row['target_category'] ?? $row['category'] ?? 'all'));
                if ($cat === '' || $cat === 'general') {
                    $cat = 'all';
                }
                $sDate = samad_landing_normalize_jalali($row['start_date'] ?? '');
                $dDate = samad_landing_normalize_jalali($row['deadline_date'] ?? '');

                if ($entryType === 'calendar') {
                    $calDate = ($sDate !== '') ? $sDate : $dDate;
                    // برای تقویم آموزشی: گذشته فقط در دیتابیس، آینده در پنل مدیر، و فقط تاریخ امروز در لندینگ نمایش داده می‌شود
                    if ($calDate === '' || $calDate !== $todayJalaliNorm) {
                        continue;
                    }
                    $status = 'active';
                } elseif ($entryType === 'achievement') {
                    $status = 'active';
                } else {
                    $status = 'active';
                    if ($sDate !== '' && $todayJalaliNorm < $sDate) {
                        $status = 'upcoming';
                    } elseif ($dDate !== '' && $todayJalaliNorm > $dDate) {
                        $status = 'expired';
                    }
                }

                $isPinned = !empty($row['is_pinned']) && (int)$row['is_pinned'] === 1 && in_array($entryType, ['event', 'achievement'], true);
                $row['_entry_type'] = $entryType;
                $row['_category'] = $cat;
                $row['_status'] = $status;
                $row['_is_pinned'] = $isPinned;
                $row['_content'] = trim((string)($row['content'] ?? $row['description'] ?? ''));
                $row['_issued_by'] = trim((string)($row['issued_by'] ?? $row['created_by'] ?? ''));
                $row['_start_date'] = trim((string)($row['start_date'] ?? ''));
                $row['_deadline_date'] = trim((string)($row['deadline_date'] ?? ''));
                $row['_event_location'] = trim((string)($row['event_location'] ?? ''));
                $row['_start_parts'] = samad_landing_jalali_parts($row['_start_date'] !== '' ? $row['_start_date'] : $row['_deadline_date']);
                $row['_deadline_parts'] = samad_landing_jalali_parts($row['_deadline_date']);

                $byType[$entryType][] = $row;
                $allItems[] = $row;
            }

            $statusWeight = ['active' => 0, 'upcoming' => 1, 'expired' => 2];

            usort($byType['call'], static function (array $a, array $b) use ($statusWeight): int {
                $sa = $statusWeight[$a['_status']] ?? 9;
                $sb = $statusWeight[$b['_status']] ?? 9;
                if ($sa !== $sb) return $sa <=> $sb;
                return ((int)$b['id']) <=> ((int)$a['id']);
            });

            usort($byType['event'], static function (array $a, array $b) use ($statusWeight): int {
                $pa = $a['_is_pinned'] ? 0 : 1;
                $pb = $b['_is_pinned'] ? 0 : 1;
                if ($pa !== $pb) return $pa <=> $pb;
                $sa = $statusWeight[$a['_status']] ?? 9;
                $sb = $statusWeight[$b['_status']] ?? 9;
                if ($sa !== $sb) return $sa <=> $sb;
                return ((int)$b['id']) <=> ((int)$a['id']);
            });

            usort($byType['achievement'], static function (array $a, array $b): int {
                $pa = $a['_is_pinned'] ? 0 : 1;
                $pb = $b['_is_pinned'] ? 0 : 1;
                if ($pa !== $pb) return $pa <=> $pb;
                return ((int)$b['id']) <=> ((int)$a['id']);
            });

            usort($byType['calendar'], static function (array $a, array $b): int {
                return ((int)$b['id']) <=> ((int)$a['id']);
            });
        } catch (Exception $e) {}

        return [
            'all' => $allItems,
            'by_type' => $byType,
            'today_jalali' => $todayJalaliNorm,
        ];
    }
}
