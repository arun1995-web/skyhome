<?php
// Site-wide settings. Change contact details here and they update everywhere on the page.
$site = [
    'phone'      => '+91 93840 31017',               // as shown on the page
    'phone_link' => '+919384031017',                 // used for tap-to-call links
    'email'      => 'skyhomeenterprises@gmail.com',
    'enquiry_to' => 'skyhomeenterprises@gmail.com',  // where enquiry form messages are emailed
    'mail_from'  => 'Sky Home website <no-reply@skyhomeenterprises.com>', // use an address on your own domain
    // Google Sheet that keeps every enquiry, newest on top: paste its Web app URL (ends in /exec) here.
    // How to get it: see google-sheet/enquiries.gs. Keep this URL private. Leave '' to skip the sheet.
    'sheet_url'  => 'https://script.google.com/macros/s/AKfycbyYdEIhwsbHyC1Icx_nAPoojT2XEp59Q_rkP0ww8rHyYNAuV6VDptXDGuQ0PKFA3Q5mQQ/exec',
    // Logo at the top of the enquiry emails. Emails can only show pictures that are on the internet, so once the
    // site is live put the logo's full web address here, e.g. 'https://skyhomeenterprises.com/assets/skyhome-logo.png'.
    // Leave '' to show a "LOGO" placeholder box in its place.
    'email_logo' => '',
];

// Link to a section of the home page. Pages other than the home page set $page and link back to it;
// $tab opens that projects tab ('ongoing', 'completed' or 'upcoming').
function home_link(string $section, string $tab = ''): string
{
    if (($GLOBALS['page'] ?? 'home') === 'home') {
        return '#' . $section;
    }
    return 'index.php' . ($tab !== '' ? '?tab=' . $tab : '') . '#' . $section;
}

// Reads data.json, the home page's text, numbers, pictures and projects.
// A typo in it (a missing comma or quote) shows a short message instead of a broken page.
function site_data(string $file): array
{
    $data = json_decode((string) @file_get_contents($file), true);
    if (!is_array($data)) {
        http_response_code(500);
        exit('The page could not read data.json (' . json_last_error_msg() . '). Check it for a missing comma, quote or bracket.');
    }
    return $data;
}

// 15321 -> "15,321", 1234567 -> "12,34,567": the same grouping the counting animation uses.
function indian_number(int $n): string
{
    $digits = (string) abs($n);
    if (strlen($digits) > 3) {
        $digits = preg_replace('/\B(?=(\d{2})+$)/', ',', substr($digits, 0, -3)) . ',' . substr($digits, -3);
    }
    return ($n < 0 ? '-' : '') . $digits;
}

// Any YouTube link (youtu.be/…, watch?v=…, embed/…, shorts/…) or a bare video ID -> the 11-character ID; "" if none.
function youtube_id(string $link): string
{
    $link = trim($link);
    if (preg_match('~^[\w-]{11}$~', $link)) {
        return $link;
    }
    return preg_match('~(?:youtu\.be/|[?&]v=|/embed/|/shorts/|/live/)([\w-]{11})~', $link, $m) ? $m[1] : '';
}

// A project's video link becomes its ID. When the video plays inside the picture,
// its thumbnail (if given) is the picture shown before play.
function with_video(array $p, bool $inPicture): array
{
    $p['video'] = youtube_id($p['video'] ?? '');
    if ($p['video'] !== '' && $inPicture && ($p['video_thumbnail'] ?? '') !== '') {
        $p['image'] = $p['video_thumbnail'];
    }
    return $p;
}

// "K. Srinivasan Kanniyappan" -> "KS": first letters of the first two words.
function initials(string $name): string
{
    $words = preg_split('/[\s.]+/u', trim($name), -1, PREG_SPLIT_NO_EMPTY);
    return mb_strtoupper(implode('', array_map(fn($w) => mb_substr($w, 0, 1), array_slice($words, 0, 2))));
}

// Escapes text for safe output in HTML.
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
