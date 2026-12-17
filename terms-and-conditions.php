<?php
// Draft text written for this website, based on the points of the current Terms page.
// Have it checked by your lawyer before you publish it.
require __DIR__ . '/includes/config.php';

$page = 'terms';
$title = 'Terms and conditions – Sky Home Enterprises';
$description = 'Terms for using the Sky Home Enterprises website: property information, enquiries, offers and governing law.';
$updated = '16 December 2026';

// Headings, in order; each one is also a link in the "On this page" list.
$sections = [
    'who-we-are'   => 'Who we are',
    'using'        => 'Using this website',
    'property'     => 'Property information',
    'returns'      => 'No promise of returns',
    'enquiries'    => 'Enquiries, site visits and bookings',
    'offers'       => 'Offers',
    'messages'     => 'Calls and messages',
    'conduct'      => 'Using the website properly',
    'content'      => 'Our content and name',
    'other-sites'  => 'Links and videos from other sites',
    'liability'    => 'Limitation of liability',
    'changes'      => 'Changes to these terms',
    'law'          => 'Governing law',
    'contact'      => 'Contact us',
];
$h2 = fn (string $id): string => '<h2 id="' . $id . '">' . e($sections[$id]) . '</h2>';

require __DIR__ . '/includes/header.php';
?>
<section id="top" class="legal-band">
<div>
<p class="eyebrow">Legal</p>
<h1>Terms and conditions</h1>
<p class="lead">Please read these terms before you use this website. By using it, you agree to them.</p>
<p class="updated">Last updated: <?= e($updated) ?></p>
</div>
</section>
<main class="legal">
<nav class="toc" aria-label="On this page">
<p>On this page</p>
<ol>
<?php foreach ($sections as $id => $heading): ?>
<li><a href="#<?= $id ?>"><?= e($heading) ?></a></li>
<?php endforeach; ?>
</ol>
</nav>
<article>
<?= $h2('who-we-are') ?>
<p>This website is run by Sky Home Enterprises, a real estate company based in Guindy, Chennai. We develop and sell residential plots and farmland, and offer real estate consultancy.</p>
<p>In these terms, "we", "us" and "our" mean Sky Home Enterprises, and "you" means anyone who visits or uses this website.</p>

<?= $h2('using') ?>
<p>By visiting or using this website, you agree to these terms and to our <a href="privacy-policy.php">Privacy policy</a>. If you do not agree, please do not use the website.</p>

<?= $h2('property') ?>
<p>Project details on this website, including prices, plot sizes, offers, availability, locations, nearby landmarks and approvals, are given in good faith for general information. They may change without notice and are subject to approval by the authorities concerned.</p>
<p>Pictures on this website are illustrations and may not show the actual property. Please confirm all details with our team, and visit the site, before you decide to buy.</p>

<?= $h2('returns') ?>
<p>Price growth shown on this website, such as the rise in value of our completed projects, describes what happened in the past. It is not a promise of future results. We do not guarantee price appreciation, rental income, resale value or any return on investment.</p>
<p>Nothing on this website is financial, legal or investment advice. Please take independent advice where you need it.</p>

<?= $h2('enquiries') ?>
<p>Sending an enquiry, calling us or booking a site visit through this website is not a booking or a purchase agreement, and does not reserve a plot.</p>
<p>A purchase is confirmed only by a written agreement signed by you and Sky Home Enterprises, together with our official receipt for your payment. The price, payment schedule, offers and other terms in that agreement apply to your purchase.</p>

<?= $h2('offers') ?>
<p>Offers shown on this website, such as free registration, 50/50 EMI and gold coins, apply only to the projects and periods we state, and may be changed or withdrawn at any time. The offer that applies to you is the one written in your booking agreement.</p>

<?= $h2('messages') ?>
<p>When you send an enquiry, you agree that we may contact you by phone, SMS, email or WhatsApp about your enquiry and about our projects. You can ask us to stop at any time using the contact details below.</p>

<?= $h2('conduct') ?>
<p>You agree not to:</p>
<ul>
<li>use the website for anything unlawful or fraudulent;</li>
<li>send false information, or send an enquiry in someone else's name;</li>
<li>try to break into, overload or disrupt the website or its servers;</li>
<li>copy or collect content from the website by automated means.</li>
</ul>

<?= $h2('content') ?>
<p>The Sky Home Enterprises name and logo, and the text, pictures, videos and design of this website, belong to us or are used with permission. You may view and share our pages for personal use, but you may not copy, change or reuse them for business purposes without our written permission.</p>

<?= $h2('other-sites') ?>
<p>This website links to, and shows videos from, other services such as YouTube, Facebook, Instagram and LinkedIn. We do not control those services and are not responsible for their content or for how they handle your information. Their own terms and privacy policies apply.</p>

<?= $h2('liability') ?>
<p>We work to keep this website accurate and available, but we provide it "as is" and do not promise that it will always be complete, error-free or online. To the extent the law allows, we are not liable for any loss arising from your use of this website or your reliance on its content.</p>
<p>Nothing in these terms limits any rights you have under law that cannot be excluded.</p>

<?= $h2('changes') ?>
<p>We may update these terms from time to time. The date at the top of this page shows when they last changed. If you use the website after a change, you accept the updated terms.</p>

<?= $h2('law') ?>
<p>These terms are governed by the laws of India. Any dispute about these terms or this website is subject to the exclusive jurisdiction of the courts in Chennai, Tamil Nadu.</p>

<?= $h2('contact') ?>
<p>If you have a question about these terms, please contact us:</p>
<?php require __DIR__ . '/includes/contact-card.php'; ?>
</article>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
