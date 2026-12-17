<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'Sky Home Enterprises – DTCP & RERA approved plots around Chennai') ?></title>
<meta name="description" content="<?= e($description ?? 'DTCP and RERA approved plots and farmland around Chennai since 2009, with free registration and 50/50 EMI.') ?>">
<link rel="icon" href="assets/skyhome-logo.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&amp;family=Space+Grotesk:wght@500;600;700&amp;display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/site.css">
</head>
<body>
<div style="width: 100%; background: #FFFFFF">

<div class="scrim" aria-hidden="true" hidden></div>
<header style="position: sticky; top: 0; z-index: 50; background: rgba(238, 247, 252, 0.94); backdrop-filter: blur(10px); border-bottom: 1px solid #DDE0EE">
<nav aria-label="Main" style="max-width: 1200px; margin: 0 auto; padding: 10px 24px; box-sizing: border-box; display: flex; align-items: center; justify-content: space-between; gap: 20px; flex-wrap: wrap">
<a href="<?= home_link('top') ?>" style="display: flex; align-items: center; text-decoration: none">
<img src="assets/skyhome-logo.png" alt="Sky Home Enterprises" class="navlogo" style="height: 52px; width: auto; display: block">
</a>
<div class="navlinks" id="site-menu" data-open="false" style="display: flex; gap: 24px; font-size: 15px; font-weight: 500; white-space: nowrap">
<a href="<?= home_link('top') ?>" style="text-decoration: none; color: #2E2F85">Home</a>
<a href="<?= home_link('about') ?>" style="text-decoration: none">About us</a>
<a href="<?= home_link('projects', 'ongoing') ?>" data-tab="ongoing" style="text-decoration: none">Ongoing</a>
<a href="<?= home_link('projects', 'completed') ?>" data-tab="completed" style="text-decoration: none">Our projects</a>
<a href="<?= home_link('projects', 'upcoming') ?>" data-tab="upcoming" style="text-decoration: none">Upcoming</a>
<a href="<?= home_link('testimonials') ?>" style="text-decoration: none">Testimonials</a>
<a href="<?= home_link('contact') ?>" style="text-decoration: none">Contact</a>
</div>
<a href="tel:<?= e($site['phone_link']) ?>" class="btn callbtn" aria-label="Call <?= e($site['phone']) ?>" style="display: inline-flex; align-items: center; gap: 8px; min-height: 44px; padding: 0 20px; border-radius: 999px; background: #B7202E; color: #FFFFFF; text-decoration: none; font-weight: 600; font-size: 15px"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"></path></svg><span class="calltext"><?= e($site['phone']) ?></span></a>
<button type="button" class="burger" aria-controls="site-menu" aria-expanded="false" aria-label="Open menu"><span></span><span></span><span></span></button>
</nav>
</header>
