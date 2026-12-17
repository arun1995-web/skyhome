<?php
// The two enquiry emails. Each is sent as a designed (HTML) email with a plain-text copy for mail
// apps that don't show HTML:
//   new_enquiry_email()  -> Sky Home: "New enquiry received", with call and reply buttons
//   confirmation_email() -> the visitor: "Enquiry submitted"
// Styles are inline and the layout uses tables, because most mail apps ignore <style> and flexbox.

function new_enquiry_email(array $site, array $q): array
{
    $tel = 'tel:' . preg_replace('/[^0-9+]/', '', $q['phone']);
    $when = enquiry_time();
    $rows = [
        'Name'     => e($q['name']),
        'Phone'    => '<a href="' . e($tel) . '" style="color:#2E2F85">' . e($q['phone']) . '</a>',
        'Email'    => '<a href="mailto:' . e($q['email']) . '" style="color:#2E2F85">' . e($q['email']) . '</a>',
        'Project'  => e($q['project']),
        'Message'  => $q['message'] !== '' ? nl2br(e($q['message'])) : '<span style="color:#8A8DA8">No message</span>',
        'Received' => e($when),
    ];
    $html = email_layout(
        $site,
        "{$q['name']} asked about {$q['project']}. Call them on {$q['phone']}.",
        'New enquiry received',
        email_text('<strong>' . e($q['name']) . '</strong> asked about <strong>' . e($q['project']) . '</strong> on the website. Call them back soon.')
            . email_rows($rows),
        [['Call now', $tel, true], ['Reply by email', 'mailto:' . $q['email'], false]],
        'Sent by the enquiry form on the Sky Home website. Pressing Reply answers the visitor.'
    );
    $text = "New enquiry received\n\n"
        . "Name: {$q['name']}\nPhone: {$q['phone']}\nEmail: {$q['email']}\nProject: {$q['project']}\nReceived: $when\n\n"
        . 'Message:' . "\n" . ($q['message'] !== '' ? $q['message'] : 'No message') . "\n";
    return ['subject' => "New enquiry: {$q['project']} – {$q['name']}", 'text' => $text, 'html' => $html];
}

// The visitor's copy. It never repeats their message, so the form can't be used to send
// someone else an email with made-up text in it.
function confirmation_email(array $site, array $q): array
{
    $when = enquiry_time();
    $rows = [
        'Project'   => e($q['project']),
        'Your phone' => e($q['phone']),
        'Submitted' => e($when),
    ];
    $html = email_layout(
        $site,
        'We have received your enquiry. Our team will contact you shortly.',
        'Enquiry submitted',
        email_text('Hi ' . e($q['name']) . ',')
            . email_text('Thank you for your interest in <strong>' . e($q['project']) . '</strong>. We have received your enquiry, and our team will contact you shortly to answer your questions and plan a free site visit.')
            . email_rows($rows)
            . email_text('Need us sooner? Call us on <a href="tel:' . e($site['phone_link']) . '" style="color:#2E2F85">' . e($site['phone']) . '</a> or reply to this email.'),
        [['Call ' . $site['phone'], 'tel:' . $site['phone_link'], true]],
        "Didn't send this enquiry? You can ignore this email. Sending an enquiry is not a booking or purchase agreement."
    );
    $text = "Hi {$q['name']},\n\n"
        . "Thank you for your interest in {$q['project']}. We have received your enquiry, and our team will contact you shortly to answer your questions and plan a free site visit.\n\n"
        . "Project: {$q['project']}\nYour phone: {$q['phone']}\nSubmitted: $when\n\n"
        . "Need us sooner? Call us on {$site['phone']} or reply to this email.\n\n"
        . "Sky Home Enterprises\n\n"
        . "Didn't send this enquiry? You can ignore this email. Sending an enquiry is not a booking or purchase agreement.\n";
    return ['subject' => 'We received your enquiry – Sky Home Enterprises', 'text' => $text, 'html' => $html];
}

// Sends one email with an HTML part and a plain-text part. $replyTo is where the Reply button goes.
function send_mail(string $to, array $mail, string $from, string $replyTo): bool
{
    $boundary = 'sky' . bin2hex(random_bytes(12));
    $headers = "From: $from\r\nReply-To: $replyTo\r\nMIME-Version: 1.0\r\nContent-Type: multipart/alternative; boundary=\"$boundary\"";
    $part = fn (string $type, string $content): string => "--$boundary\r\nContent-Type: $type; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
        . chunk_split(base64_encode($content)) . "\r\n";
    $body = $part('text/plain', $mail['text']) . $part('text/html', $mail['html']) . "--$boundary--\r\n";
    return @mail($to, mb_encode_mimeheader($mail['subject'], 'UTF-8'), $body, $headers);
}

// At most 3 confirmation emails per visitor IP address an hour, so nobody can use the form to flood
// someone's inbox. Enquiries beyond that are still saved and sent to Sky Home, just without the copy.
// ponytail: per-IP count in a temp file; someone with many IP addresses gets past it. Add a CAPTCHA if that happens.
function confirmation_allowed(): bool
{
    $file = sys_get_temp_dir() . '/skyhome-confirm-' . md5(__DIR__ . ($_SERVER['REMOTE_ADDR'] ?? '')) . '.json';
    $now = time();
    $recent = array_filter((array) json_decode((string) @file_get_contents($file), true), fn ($t) => is_int($t) && $t > $now - 3600);
    if (count($recent) >= 3) {
        return false;
    }
    $recent[] = $now;
    @file_put_contents($file, json_encode(array_values($recent)), LOCK_EX);
    return true;
}

// The logo in the email header (72 x 54, the logo's own 4:3 shape), or a dashed "LOGO" box until
// 'email_logo' in includes/config.php has the logo's web address.
function email_logo(array $site): string
{
    $url = $site['email_logo'] ?? '';
    if ($url !== '') {
        return '<img src="' . e($url) . '" alt="Sky Home Enterprises" width="72" height="54" style="display:block;width:72px;height:54px;border:0">';
    }
    return '<div style="width:70px;height:52px;border:1px dashed #C9CCE0;border-radius:6px;text-align:center;'
        . 'font:700 11px/52px Arial,Helvetica,sans-serif;letter-spacing:1px;color:#8A8DA8">LOGO</div>';
}

function enquiry_time(): string
{
    return (new DateTime('now', new DateTimeZone('Asia/Kolkata')))->format('j M Y, g:i a');
}

function email_text(string $html): string
{
    return '<p style="margin:14px 0 0;font:15px/1.6 Arial,Helvetica,sans-serif;color:#4D5070">' . $html . '</p>';
}

// Label/value rows; values are HTML that the caller has already escaped.
function email_rows(array $rows): string
{
    $html = '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin:20px 0 4px">';
    foreach ($rows as $label => $value) {
        $html .= '<tr><td style="padding:11px 12px 11px 0;border-top:1px solid #E7E9F3;width:104px;vertical-align:top;font:600 13px/1.5 Arial,Helvetica,sans-serif;color:#4D5070">' . e($label) . '</td>'
            . '<td style="padding:11px 0;border-top:1px solid #E7E9F3;vertical-align:top;font:15px/1.5 Arial,Helvetica,sans-serif;color:#1C1D5C">' . $value . '</td></tr>';
    }
    return $html . '</table>';
}

// The shared frame: navy header with a red line, white card, buttons, grey footer with the contact details.
// $preview is the line most mail apps show next to the subject in the inbox.
function email_layout(array $site, string $preview, string $heading, string $content, array $buttons, string $note): string
{
    $buttonHtml = '';
    foreach ($buttons as [$label, $href, $primary]) {
        $style = $primary ? 'background:#B7202E;border:1.5px solid #B7202E;color:#FFFFFF' : 'background:#FFFFFF;border:1.5px solid #2E2F85;color:#2E2F85';
        $buttonHtml .= '<a href="' . e($href) . '" style="display:inline-block;margin:16px 8px 0 0;padding:12px 22px;border-radius:999px;' . $style
            . ';font:700 15px Arial,Helvetica,sans-serif;text-decoration:none">' . e($label) . '</a>';
    }
    return '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>' . e($heading) . '</title></head>'
        . '<body style="margin:0;padding:0;background:#F0F1F8">'
        . '<div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent">' . e($preview) . '</div>'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F0F1F8"><tr><td align="center" style="padding:24px 12px">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#FFFFFF;border-radius:16px;overflow:hidden">'
        . '<tr><td style="background:#2E2F85;padding:18px 28px">'
        . '<table role="presentation" cellpadding="0" cellspacing="0"><tr>'
        . '<td style="background:#FFFFFF;border-radius:12px;padding:6px 8px;vertical-align:middle">' . email_logo($site) . '</td>'
        . '<td style="padding-left:16px;vertical-align:middle;font:700 20px Arial,Helvetica,sans-serif;color:#FFFFFF">Sky Home Enterprises'
        . '<div style="margin-top:4px;font:13px Arial,Helvetica,sans-serif;color:#C9CBEB">DTCP &amp; RERA approved plots around Chennai</div></td>'
        . '</tr></table></td></tr>'
        . '<tr><td style="height:4px;background:#B7202E;font-size:0;line-height:4px">&nbsp;</td></tr>'
        . '<tr><td style="padding:28px 28px 30px">'
        . '<h1 style="margin:0;font:700 23px/1.3 Arial,Helvetica,sans-serif;color:#1C1D5C">' . e($heading) . '</h1>'
        . $content . $buttonHtml
        . '</td></tr>'
        . '<tr><td style="padding:18px 28px;background:#F6F7FB;font:12px/1.7 Arial,Helvetica,sans-serif;color:#4D5070">'
        . '<strong style="color:#1C1D5C">Sky Home Enterprises</strong> · <a href="tel:' . e($site['phone_link']) . '" style="color:#4D5070">' . e($site['phone']) . '</a>'
        . ' · <a href="mailto:' . e($site['email']) . '" style="color:#4D5070">' . e($site['email']) . '</a><br>' . e($note)
        . '</td></tr></table></td></tr></table></body></html>';
}
