<?php
// Draft text written for this website, describing what it actually collects.
// Have it checked by your lawyer before you publish it, and update it if the website starts collecting more.
require __DIR__ . '/includes/config.php';

$page = 'privacy';
$title = 'Privacy policy – Sky Home Enterprises';
$description = 'How Sky Home Enterprises collects, uses and protects the information you share through this website.';
$updated = '16 December 2026';

// Headings, in order; each one is also a link in the "On this page" list.
$sections = [
    'who-we-are' => 'Who we are',
    'collect'    => 'What we collect',
    'use'        => 'How we use it',
    'consent'    => 'Your consent',
    'sharing'    => 'Who we share it with',
    'cookies'    => 'Videos, fonts and cookies',
    'keep'       => 'How long we keep it',
    'security'   => 'Keeping it safe',
    'rights'     => 'Your rights',
    'children'   => 'Children',
    'changes'    => 'Changes to this policy',
    'contact'    => 'Contact us',
];
$h2 = fn (string $id): string => '<h2 id="' . $id . '">' . e($sections[$id]) . '</h2>';

require __DIR__ . '/includes/header.php';
?>
<section id="top" class="legal-band">
<div>
<p class="eyebrow">Legal</p>
<h1>Privacy policy</h1>
<p class="lead">This policy explains what information we collect through this website, why we collect it, and the choices you have.</p>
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
<p>Sky Home Enterprises ("we", "us") runs this website and decides how the information you give us is used. Our office is at MF-14, Labour Colony, SIDCO Industrial Estate, Guindy, Chennai 600032. You can reach us using the contact details at the end of this policy.</p>

<?= $h2('collect') ?>
<ul>
<li><strong>When you send an enquiry:</strong> your name, phone number, email address, the project you are interested in, any message you write, and your agreement to be contacted.</li>
<li><strong>When you call, email or message us:</strong> your contact details and what you tell us.</li>
<li><strong>When you visit the website:</strong> like most websites, our web server records basic technical details such as your IP address, browser type, the pages you visit and the time of your visit. We use these only to run and protect the website.</li>
</ul>
<p>We do not ask for payment details, ID documents or passwords on this website.</p>

<?= $h2('use') ?>
<p>We use your information to:</p>
<ul>
<li>reply to your enquiry and arrange site visits;</li>
<li>tell you about our projects and offers, if you agreed to this;</li>
<li>keep a record of our conversations with you;</li>
<li>keep the website working and secure;</li>
<li>meet our legal obligations.</li>
</ul>

<?= $h2('consent') ?>
<p>We use your information because you give it to us and agree to be contacted. You can withdraw your consent at any time by calling or emailing us. We will then stop contacting you about our projects, though we may keep records that the law requires us to keep.</p>

<?= $h2('sharing') ?>
<p>We do not sell or rent your information. We share it only:</p>
<ul>
<li>with our own staff who handle your enquiry;</li>
<li>with companies that help us run this website and send email, who may use it only for that purpose;</li>
<li>with government or legal authorities when the law requires it, for example to register a property you buy.</li>
</ul>

<?= $h2('cookies') ?>
<p>This website does not set its own cookies and does not use tracking or advertising tools.</p>
<p>Project videos are hosted on YouTube. We use YouTube's privacy-enhanced mode, and a video loads only when you press play. Once it loads, YouTube may collect information about your viewing under <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">Google's privacy policy</a>.</p>
<p>The website's fonts come from Google Fonts, video thumbnails from YouTube, and some photos from Unsplash. Each of these receives your IP address so it can send the fonts or pictures to your browser.</p>

<?= $h2('keep') ?>
<p>We keep enquiry details only as long as we need them to respond to you and follow up, unless the law requires us to keep them longer. If you buy a property from us, we keep the records the law requires for property sales.</p>

<?= $h2('security') ?>
<p>We take reasonable steps to protect your information from loss, misuse and unauthorised access. No website or internet connection is completely secure, so we cannot guarantee absolute security.</p>

<?= $h2('rights') ?>
<p>Under India's Digital Personal Data Protection Act, 2023, you can ask us to:</p>
<ul>
<li>tell you what information we hold about you and how we use it;</li>
<li>correct, complete or update it;</li>
<li>delete it, where we no longer need to keep it;</li>
<li>stop using it to send you updates about our projects.</li>
</ul>
<p>You can also nominate someone to use these rights for you, and raise a complaint with us. If you are not satisfied with our reply, you can approach the Data Protection Board of India.</p>

<?= $h2('children') ?>
<p>This website is meant for adults. We do not knowingly collect information from anyone under 18. If you believe a child has sent us their details, please contact us and we will delete them.</p>

<?= $h2('changes') ?>
<p>We may update this policy from time to time. The date at the top of this page shows when it last changed. Please also read our <a href="terms-and-conditions.php">Terms and conditions</a>.</p>

<?= $h2('contact') ?>
<p>For questions, requests or complaints about your information, please contact us:</p>
<?php require __DIR__ . '/includes/contact-card.php'; ?>
</article>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
