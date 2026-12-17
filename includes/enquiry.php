<?php
require_once __DIR__ . '/emails.php';

// Handles the enquiry form. A valid enquiry is saved to the Google Sheet, then emailed to Sky Home,
// and the visitor gets a confirmation email (templates in includes/emails.php).
// The page's own script gets a JSON answer and shows the thank-you card without reloading;
// a plain form post (no JavaScript) is redirected back with ?sent=1, so a refresh can't send it twice.
function handle_enquiry(array $site, array $projects): array
{
    $old = ['name' => '', 'phone' => '', 'email' => '', 'project' => $projects[0], 'message' => '', 'consent' => false];
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        return ['status' => isset($_GET['sent']) ? 'sent' : '', 'errors' => [], 'old' => $old];
    }

    $field = fn (string $key, int $max): string => mb_substr(trim((string) ($_POST[$key] ?? '')), 0, $max);
    // one-line fields: hidden line breaks become spaces, so they can't break into email headers
    $line = fn (string $key, int $max): string => trim(preg_replace('/[\x00-\x1F\x7F]+/', ' ', $field($key, $max)));
    $old = [
        'name'    => $line('name', 100),
        'phone'   => $line('phone', 20),
        'email'   => $line('email', 254),
        'project' => $line('project', 100),
        'message' => $field('message', 2000),
        'consent' => isset($_POST['consent']),
    ];
    $wantsJson = strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false;
    $sent = function () use ($wantsJson): void {
        if ($wantsJson) {
            reply_json(['status' => 'sent']);
        }
        header('Location: ?sent=1#contact', true, 303);
        exit;
    };

    // Bots fill in the hidden "website" field; pretend it worked and send nothing.
    if ($field('website', 100) !== '') {
        $sent();
    }

    if (!in_array($old['project'], $projects, true)) {
        $old['project'] = $projects[0];
    }
    $errors = enquiry_errors($old);
    if ($errors) {
        if ($wantsJson) {
            reply_json(['status' => 'invalid', 'errors' => $errors]);
        }
        return ['status' => 'invalid', 'errors' => $errors, 'old' => $old];
    }

    // Save to the Google Sheet first, then email. The visitor sees success if either one worked,
    // so an enquiry is not lost just because the sheet or the mail server is down.
    $saved = save_to_sheet($site['sheet_url'], $old);
    if (!$saved) {
        error_log('Enquiry was not saved to the Google Sheet');
    }
    // Reply goes to the visitor (their address was checked to be one plain address)
    $mailed = send_mail($site['enquiry_to'], new_enquiry_email($site, $old), $site['mail_from'], $old['email']);
    if (!$mailed) {
        error_log('Enquiry email was not sent');
    }
    if (!$saved && !$mailed) {
        if ($wantsJson) {
            reply_json(['status' => 'failed']);
        }
        return ['status' => 'failed', 'errors' => [], 'old' => $old];
    }
    // The visitor's confirmation; if it can't be sent, the enquiry has still reached Sky Home.
    if (confirmation_allowed() && !send_mail($old['email'], confirmation_email($site, $old), $site['mail_from'], $site['email'])) {
        error_log('Enquiry confirmation email was not sent');
    }
    $sent();
    return [];
}

// One message per field that needs fixing. The form's script (assets/js/site.js) runs the same
// checks in the browser: keep the two in step.
function enquiry_errors(array $enquiry): array
{
    $errors = [];
    if (mb_strlen($enquiry['name']) < 2) {
        $errors['name'] = 'Please enter your name.';
    }
    $digits = strlen(preg_replace('/\D/', '', $enquiry['phone']));
    if ($enquiry['phone'] === '') {
        $errors['phone'] = 'Please enter your phone number.';
    } elseif (!preg_match('/^\+?[0-9 ()-]+$/', $enquiry['phone']) || $digits < 10 || $digits > 15) {
        $errors['phone'] = 'Please enter a valid phone number, e.g. +91 98765 43210.';
    }
    if ($enquiry['email'] === '') {
        $errors['email'] = 'Please enter your email address.';
    } elseif (!filter_var($enquiry['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address, e.g. name@example.com.';
    }
    if (!$enquiry['consent']) {
        $errors['consent'] = 'Please agree to the terms to send your enquiry.';
    }
    return $errors;
}

function reply_json(array $data): void
{
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

// Adds the enquiry to the Google Sheet through its Apps Script web app (google-sheet/enquiries.gs),
// which puts it at the top with the date and time.
function save_to_sheet(string $url, array $enquiry): bool
{
    if ($url === '' || !function_exists('curl_init')) {
        return false;
    }
    $curl = curl_init($url);
    curl_setopt_array($curl, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query([
            'name'    => $enquiry['name'],
            'phone'   => $enquiry['phone'],
            'email'   => $enquiry['email'],
            'project' => $enquiry['project'],
            'message' => $enquiry['message'],
        ]),
        CURLOPT_FOLLOWLOCATION => true, // Google answers through a redirect
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 15,
    ]);
    // PHP on Windows often has no certificate list of its own: let it use Windows' certificates.
    if (PHP_OS_FAMILY === 'Windows' && defined('CURLSSLOPT_NATIVE_CA')) {
        curl_setopt($curl, CURLOPT_SSL_OPTIONS, CURLSSLOPT_NATIVE_CA);
    }
    $reply = json_decode((string) curl_exec($curl), true);
    return ($reply['ok'] ?? false) === true;
}
