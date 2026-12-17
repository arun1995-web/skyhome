<?php
require __DIR__ . '/includes/config.php';
$data = site_data(__DIR__ . '/data.json');
$hero = $data['hero'];
$featured = with_video($data['featured_project'], true);
$ongoing = array_map(fn (array $p): array => with_video($p, !empty($p['video_in_picture'])), $data['projects']['ongoing']);
$completed = array_map(fn (array $p): array => with_video($p, !empty($p['video_in_picture'])), $data['projects']['completed']);
$upcoming = $data['projects']['upcoming'];
require __DIR__ . '/includes/enquiry.php';

$enquiryProjects = array_values(array_unique(array_merge([$featured['name']], array_column($ongoing, 'name'), ['Upcoming projects'])));
$enquiry = handle_enquiry($site, $enquiryProjects);
$old = $enquiry['old'];
$fieldErrors = $enquiry['errors'];
$invalid = fn (string $field): string => isset($fieldErrors[$field]) ? ' aria-invalid="true"' : '';

require __DIR__ . '/includes/header.php';
?>
<div style="background: #EEF7FC; padding-bottom: 36px">

<section id="top" style="max-width: 1200px; margin: 0 auto; padding: 24px 24px 0; box-sizing: border-box">
<div style="display: flex; flex-wrap: wrap; gap: 48px; align-items: center">
<div class="intro" style="flex: 1 1 440px; min-width: 0">
<p class="pill" style="display: inline-flex; align-items: center; gap: 8px; margin: 0; padding: 8px 14px; border-radius: 999px; background: #E7F5FC; color: #2E2F85; font-size: 14px; font-weight: 600"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"></path><circle cx="12" cy="10" r="2.5"></circle></svg><?= e($hero['badge']) ?></p>
<h1 style="margin: 20px 0 0; font-size: clamp(40px, 5vw, 64px); line-height: 1.04; letter-spacing: -0.02em; font-weight: 700"><?= e($hero['title']) ?></h1>
<p style="margin: 20px 0 0; max-width: 520px; font-size: 18px; line-height: 1.6; color: #4D5070"><?= e($hero['intro']) ?></p>
<div style="display: flex; gap: 12px; flex-wrap: wrap; margin-top: 32px">
<a href="#projects" class="btn" style="display: inline-flex; align-items: center; gap: 10px; min-height: 52px; padding: 0 26px; border-radius: 999px; background: #2E2F85; color: #FFFFFF; text-decoration: none; font-weight: 600">Explore projects<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
<a href="#contact" class="btn" style="display: inline-flex; align-items: center; min-height: 52px; padding: 0 26px; border-radius: 999px; border: 1.5px solid #1C1D5C; color: #1C1D5C; text-decoration: none; font-weight: 600; box-sizing: border-box">Book a site visit</a>
</div>
<div style="display: flex; gap: 20px; flex-wrap: wrap; margin-top: 32px; font-size: 14px; font-weight: 500; color: #1C1D5C">
<?php foreach ($hero['highlights'] as $item): ?>
<span style="display: inline-flex; align-items: center; gap: 8px"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#23763F" stroke-width="2.2" aria-hidden="true"><path d="M5 12l4 4 10-10"></path></svg><?= e($item) ?></span>
<?php endforeach; ?>
</div>
</div>
<div class="intro" style="flex: 1 1 480px; min-width: 0; position: relative; animation-delay: 0.15s">
<img src="<?= e($hero['image']) ?>" alt="<?= e($hero['image_alt']) ?>" style="width: 100%; aspect-ratio: 1 / 1; object-fit: cover; display: block; border-radius: 28px">
<a href="#sm-nagar" style="position: absolute; left: 20px; bottom: 20px; right: 20px; max-width: 330px; background: #FFFFFF; border-radius: 18px; padding: 16px 18px; box-shadow: 0 12px 32px rgba(28, 29, 92, 0.16); display: flex; flex-direction: column; gap: 4px; text-decoration: none; color: #1C1D5C">
<span style="font-size: 12px; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; color: #B7202E"><?= e($hero['card']['label']) ?></span>
<span style="font-family: 'Space Grotesk', sans-serif; font-size: 20px; font-weight: 600"><?= e($hero['card']['name']) ?></span>
<span style="font-size: 14px; color: #4D5070"><?= e($featured['price_label']) ?> <strong style="color: #1C1D5C"><?= e($featured['price']) ?> <?= e($featured['unit']) ?></strong></span>
</a>
</div>
</div>

<div class="intro" role="group" aria-label="Sky Home in numbers" style="animation-delay: 0.3s; margin-top: 40px; background: #FFFFFF; border: 1px solid #DDE0EE; border-radius: 22px; padding: 6px 10px; box-shadow: 0 10px 30px rgba(28, 29, 92, 0.08); display: flex; flex-wrap: wrap">
<?php foreach ($data['stats'] as $stat): ?>
<div style="flex: 1 1 140px; padding: 20px 18px; display: flex; flex-direction: column; gap: 6px"><span style="font-family: 'Space Grotesk', sans-serif; font-size: clamp(28px, 4vw, 40px); font-weight: 700; line-height: 1; font-variant-numeric: tabular-nums" data-count="<?= (int) $stat['value'] ?>" data-suffix="<?= e($stat['suffix']) ?>"><?= indian_number((int) $stat['value']) . e($stat['suffix']) ?></span><span style="font-size: 15px; color: #4D5070"><?= e($stat['label']) ?></span></div>
<?php endforeach; ?>
</div>
</section>
</div>

<section id="about" aria-labelledby="about-title" style="max-width: 1200px; margin: 0 auto; padding: clamp(36px, 4.5vw, 56px) 24px 0; box-sizing: border-box; display: flex; flex-wrap: wrap; gap: 56px">
<div class="reveal" style="flex: 1 1 400px; min-width: 0">
<p style="margin: 0; font-size: 14px; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; color: #2E2F85">About us</p>
<h2 id="about-title" style="margin: 12px 0 0; font-size: clamp(32px, 4vw, 44px); line-height: 1.1; letter-spacing: -0.01em">Creating valuable assets for people since 2009</h2>
<p style="margin: 18px 0 0; font-size: 17px; line-height: 1.65; color: #4D5070">Sky Home was founded in 2009 to change how South India buys land. Fifteen years on, we're a trusted name for quality, transparency and customer satisfaction, with plots and properties offered at the best prices.</p>
</div>
<div class="reveal" style="flex: 1 1 440px; min-width: 0; display: flex; flex-direction: column; gap: 14px">
<div style="display: flex; gap: 18px; padding: 22px 24px; border-radius: 18px; background: #F0F1F8"><span style="font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 15px; color: #2E2F85; width: 72px; flex-shrink: 0; padding-top: 2px">Vision</span><span style="font-size: 15px; line-height: 1.6">To set new standards of excellence in real estate and be the most trusted partner for our customers.</span></div>
<div style="display: flex; gap: 18px; padding: 22px 24px; border-radius: 18px; background: #F0F1F8"><span style="font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 15px; color: #2E2F85; width: 72px; flex-shrink: 0; padding-top: 2px">Mission</span><span style="font-size: 15px; line-height: 1.6">Create valuable assets for people in every economic segment, with land that has high appreciation potential.</span></div>
<div style="display: flex; gap: 18px; padding: 22px 24px; border-radius: 18px; background: #F0F1F8"><span style="font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 15px; color: #2E2F85; width: 72px; flex-shrink: 0; padding-top: 2px">Values</span><span style="font-size: 15px; line-height: 1.6">Honest communication and promises kept. Many buyers come back or refer their families to the Sky Home family.</span></div>
</div>
</section>

<section id="sm-nagar" aria-labelledby="sm-title" style="max-width: 1200px; margin: 0 auto; padding: clamp(36px, 4.5vw, 56px) 24px 0; box-sizing: border-box">
<div class="reveal" style="background: #1C1D5C; color: #FFFFFF; border-radius: 28px; padding: clamp(20px, 3vw, 32px); display: flex; flex-wrap: wrap; gap: 40px; align-items: center">
<div style="flex: 1 1 420px; min-width: 0; position: relative">
<img src="<?= e($featured['image']) ?>" alt="<?= e($featured['image_alt']) ?>"<?php if ($featured['video']): ?> data-youtube="<?= e($featured['video']) ?>"<?php endif; ?> style="width: 100%; aspect-ratio: 4 / 3; object-fit: cover; display: block; border-radius: 20px">
<span style="position: absolute; top: 16px; left: 16px; background: #B7202E; color: #FFFFFF; font-size: 13px; font-weight: 700; padding: 7px 14px; border-radius: 999px"><?= e($featured['badge']) ?></span><?php if ($featured['video']): ?><a href="https://www.youtube.com/watch?v=<?= e($featured['video']) ?>" data-video="<?= e($featured['video']) ?>" class="btn" aria-label="Watch video: <?= e($featured['name']) ?>" style="position: absolute; right: 14px; bottom: 14px; display: inline-flex; align-items: center; gap: 8px; min-height: 44px; padding: 0 16px 0 6px; border-radius: 999px; background: rgba(28, 29, 92, 0.88); color: #FFFFFF; text-decoration: none; font-size: 13px; font-weight: 600"><span style="width: 32px; height: 32px; border-radius: 50%; background: #B7202E; display: flex; align-items: center; justify-content: center"><svg width="12" height="12" viewBox="0 0 12 12" aria-hidden="true"><path d="M3 1.5v9l7.5-4.5z" fill="#FFFFFF"></path></svg></span>Watch video</a><?php endif; ?>
</div>
<div style="flex: 1 1 420px; min-width: 0; display: flex; flex-direction: column; gap: 18px; padding: 8px 8px 8px 0">
<p style="margin: 0; font-size: 14px; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; color: #5FBEE5"><?= e($featured['eyebrow']) ?></p>
<h2 id="sm-title" style="margin: 0; font-size: clamp(30px, 3.6vw, 40px); line-height: 1.1"><?= e($featured['name']) ?></h2>
<p style="margin: 0; font-size: 17px; line-height: 1.6; color: #C9CBEB"><?= e($featured['description']) ?></p>
<div style="display: flex; gap: 32px; flex-wrap: wrap; align-items: flex-end">
<span style="display: flex; flex-direction: column; gap: 2px"><span style="font-size: 13px; color: #C9CBEB"><?= e($featured['price_label']) ?></span><span><strong style="font-family: 'Space Grotesk', sans-serif; font-size: 36px"><?= e($featured['price']) ?></strong><span style="font-size: 15px; color: #C9CBEB"> <?= e($featured['unit']) ?></span></span></span>
<span style="display: flex; flex-direction: column; gap: 2px"><span style="font-size: 13px; color: #C9CBEB"><?= e($featured['old_price_label']) ?></span><span style="font-family: 'Space Grotesk', sans-serif; font-size: 22px; color: #C9CBEB; text-decoration: line-through"><?= e($featured['old_price']) ?></span></span>
</div>
<div class="two-col" style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px 20px; font-size: 15px">
<?php foreach ($featured['features'] as $item): ?>
<span style="display: flex; align-items: center; gap: 8px"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#5FBEE5" stroke-width="2.2" aria-hidden="true"><path d="M5 12l4 4 10-10"></path></svg><?= e($item) ?></span>
<?php endforeach; ?>
</div>
<p style="margin: 0; display: flex; flex-wrap: wrap; gap: 8px; font-size: 13px"><?php foreach ($featured['nearby'] as $item): ?><span style="background: rgba(255, 255, 255, 0.1); padding: 6px 12px; border-radius: 8px"><?= e($item) ?></span><?php endforeach; ?></p>
<div style="display: flex; gap: 12px; flex-wrap: wrap; margin-top: 4px">
<a href="#contact" class="btn" style="display: inline-flex; align-items: center; min-height: 52px; padding: 0 26px; border-radius: 999px; background: #FFFFFF; color: #1C1D5C; text-decoration: none; font-weight: 600">Book a site visit</a>
<a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $featured['phone'])) ?>" class="btn" style="display: inline-flex; align-items: center; gap: 8px; min-height: 52px; padding: 0 24px; border-radius: 999px; border: 1.5px solid rgba(255, 255, 255, 0.5); color: #FFFFFF; text-decoration: none; font-weight: 600; box-sizing: border-box"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"></path></svg><?= e($featured['phone']) ?></a>
</div>
</div>
</div>
</section>

<section id="projects" aria-labelledby="projects-title" style="max-width: 1200px; margin: 0 auto; padding: clamp(36px, 4.5vw, 56px) 24px 0; box-sizing: border-box">
<div class="reveal" style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-end; gap: 24px">
<div style="max-width: 620px">
<p style="margin: 0; font-size: 14px; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; color: #2E2F85"><?= e($data['projects']['eyebrow']) ?></p>
<h2 id="projects-title" style="margin: 12px 0 0; font-size: clamp(32px, 4vw, 44px); line-height: 1.1; letter-spacing: -0.01em"><?= e($data['projects']['title']) ?></h2>
<p style="margin: 14px 0 0; font-size: 17px; line-height: 1.6; color: #4D5070"><?= e($data['projects']['intro']) ?></p>
</div>
<div role="group" aria-label="Project status" class="tabs" style="display: flex; gap: 6px; padding: 6px; background: #F0F1F8; border-radius: 999px">
<button type="button" data-tab="ongoing" aria-pressed="true" style="min-height: 44px; padding: 0 20px; border: 0; border-radius: 999px; font-weight: 600; font-size: 14px; cursor: pointer"><?= e($data['projects']['tabs']['ongoing']) ?></button>
<button type="button" data-tab="completed" aria-pressed="false" style="min-height: 44px; padding: 0 20px; border: 0; border-radius: 999px; font-weight: 600; font-size: 14px; cursor: pointer"><?= e($data['projects']['tabs']['completed']) ?></button>
<button type="button" data-tab="upcoming" aria-pressed="false" style="min-height: 44px; padding: 0 20px; border: 0; border-radius: 999px; font-weight: 600; font-size: 14px; cursor: pointer"><?= e($data['projects']['tabs']['upcoming']) ?></button>
</div>
</div>

<?php /* The hero, numbers, S.M Nagar, project cards and testimonials come from data.json: edit them there. */ ?>
<div data-panel="ongoing" class="reveal">
<div class="swap track" tabindex="0" role="region" aria-label="Ongoing projects, use the arrow keys to scroll" style="margin-top: 32px">

<?php foreach ($ongoing as $p): ?>
<article class="lift" style="flex: 1 1 340px; min-width: 0; border: 1px solid #DDE0EE; border-radius: 20px; overflow: hidden; display: flex; flex-direction: column; background: #FFFFFF">
<div style="position: relative"><img src="<?= e($p['image']) ?>" alt=""<?php if ($p['video'] && $p['video_in_picture']): ?> data-youtube="<?= e($p['video']) ?>"<?php endif; ?> style="width: 100%; aspect-ratio: 16 / 10; object-fit: cover; display: block<?= $p['mirror'] ? '; transform: scaleX(-1)' : '' ?>"><span style="position: absolute; top: 14px; left: 14px; background: #FFFFFF; font-size: 12px; font-weight: 600; padding: 6px 12px; border-radius: 999px"><?= e($p['type']) ?></span><?php if ($p['video']): ?><a href="https://www.youtube.com/watch?v=<?= e($p['video']) ?>" data-video="<?= e($p['video']) ?>" class="btn" aria-label="Watch video: <?= e($p['name']) ?>" style="position: absolute; right: 14px; bottom: 14px; display: inline-flex; align-items: center; gap: 8px; min-height: 44px; padding: 0 16px 0 6px; border-radius: 999px; background: rgba(28, 29, 92, 0.88); color: #FFFFFF; text-decoration: none; font-size: 13px; font-weight: 600"><span style="width: 32px; height: 32px; border-radius: 50%; background: #B7202E; display: flex; align-items: center; justify-content: center"><svg width="12" height="12" viewBox="0 0 12 12" aria-hidden="true"><path d="M3 1.5v9l7.5-4.5z" fill="#FFFFFF"></path></svg></span>Watch video</a><?php endif; ?></div>
<div style="padding: 20px 22px 22px; display: flex; flex-direction: column; gap: 10px; flex: 1">
<h3 style="margin: 0; font-size: 22px; font-weight: 600"><?= e($p['name']) ?></h3>
<p style="margin: 0; display: flex; align-items: center; gap: 6px; font-size: 14px; color: #4D5070"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"></path><circle cx="12" cy="10" r="2.5"></circle></svg><?= e($p['location']) ?></p>
<p style="margin: 0; font-size: 15px; line-height: 1.5; color: #4D5070"><?= e($p['description']) ?></p>
<p style="margin: 0; display: flex; flex-wrap: wrap; gap: 6px; font-size: 13px"><?php foreach ($p['chips'] as $chip): ?><span style="background: <?= stripos($chip, 'gold') !== false ? '#FBF1D6' : '#F0F1F8' ?>; padding: 5px 10px; border-radius: 8px"><?= e($chip) ?></span><?php endforeach; ?></p>
<div style="margin-top: auto; padding-top: 16px; border-top: 1px solid #E7E9F3; display: flex; justify-content: space-between; align-items: center; gap: 12px"><span><strong style="font-family: 'Space Grotesk', sans-serif; font-size: 22px"><?= e($p['price']) ?></strong><span style="font-size: 14px; color: #4D5070"> / sq.ft</span></span><a href="#contact" style="font-size: 14px; font-weight: 600; color: #2E2F85; text-decoration: none; min-height: 44px; display: inline-flex; align-items: center">Enquire →</a></div>
</div>
</article>
<?php endforeach; ?>

</div>
</div>

<div data-panel="completed" class="reveal" hidden>
<div class="swap track" tabindex="0" role="region" aria-label="Our projects, use the arrow keys to scroll" style="margin-top: 32px">

<?php foreach ($completed as $p): ?>
<article class="lift" style="flex: 1 1 250px; min-width: 0; border: 1px solid #DDE0EE; border-radius: 20px; overflow: hidden; display: flex; flex-direction: column; background: #FFFFFF">
<div style="position: relative"><img src="<?= e($p['image']) ?>" alt=""<?php if ($p['video'] && !empty($p['video_in_picture'])): ?> data-youtube="<?= e($p['video']) ?>"<?php endif; ?> style="width: 100%; aspect-ratio: 4 / 3; object-fit: cover; display: block<?= $p['mirror'] ? '; transform: scaleX(-1)' : '' ?>"><span style="position: absolute; top: 14px; left: 14px; background: #1C1D5C; color: #FFFFFF; font-size: 12px; font-weight: 600; padding: 6px 12px; border-radius: 999px"><?= e($p['badge']) ?></span><?php if ($p['video']): ?><a href="https://www.youtube.com/watch?v=<?= e($p['video']) ?>" data-video="<?= e($p['video']) ?>" class="btn" aria-label="Watch video: <?= e($p['name']) ?>" style="position: absolute; right: 14px; bottom: 14px; display: inline-flex; align-items: center; gap: 8px; min-height: 44px; padding: 0 16px 0 6px; border-radius: 999px; background: rgba(28, 29, 92, 0.88); color: #FFFFFF; text-decoration: none; font-size: 13px; font-weight: 600"><span style="width: 32px; height: 32px; border-radius: 50%; background: #B7202E; display: flex; align-items: center; justify-content: center"><svg width="12" height="12" viewBox="0 0 12 12" aria-hidden="true"><path d="M3 1.5v9l7.5-4.5z" fill="#FFFFFF"></path></svg></span>Watch video</a><?php endif; ?></div>
<div style="padding: 20px 22px 22px; display: flex; flex-direction: column; gap: 10px; flex: 1">
<h3 style="margin: 0; font-size: 21px; font-weight: 600"><?= e($p['name']) ?></h3>
<p style="margin: 0; font-size: 14px; color: #4D5070"><?= e($p['subtitle']) ?></p>
<?php if ($p['growth'] !== ''): ?><div style="margin-top: auto; padding-top: 14px; border-top: 1px solid #E7E9F3; display: flex; justify-content: space-between; align-items: baseline; gap: 8px"><span style="font-size: 14px; color: #4D5070"><?= e($p['price_then']) ?> → <strong style="color: #1C1D5C"><?= e($p['price_now']) ?></strong> / sq.ft</span><strong style="font-family: 'Space Grotesk', sans-serif; font-size: 20px; color: #23763F"><?= e($p['growth']) ?></strong></div><?php else: ?><p style="margin: 0; padding-top: 14px; border-top: 1px solid #E7E9F3; margin-top: auto; font-size: 14px; line-height: 1.5; color: #4D5070"><?= e($p['note']) ?></p><?php endif; ?>
</div>
</article>
<?php endforeach; ?>

</div>
</div>

<div data-panel="upcoming" class="reveal" hidden>
<div class="swap track" tabindex="0" role="region" aria-label="Upcoming projects, use the arrow keys to scroll" style="margin-top: 32px">

<?php foreach ($upcoming as $p): ?>
<article class="lift" style="flex: 1 1 340px; min-width: 0; border: 1px solid #DDE0EE; border-radius: 20px; overflow: hidden; display: flex; flex-direction: column; background: #FFFFFF">
<div style="position: relative"><img src="<?= e($p['image']) ?>" alt="" style="width: 100%; aspect-ratio: 16 / 10; object-fit: cover; display: block<?= $p['mirror'] ? '; transform: scaleX(-1)' : '' ?>"><span style="position: absolute; top: 14px; left: 14px; background: #B7202E; color: #FFFFFF; font-size: 12px; font-weight: 700; padding: 6px 12px; border-radius: 999px">Coming soon</span></div>
<div style="padding: 20px 22px 22px; display: flex; flex-direction: column; gap: 10px; flex: 1">
<h3 style="margin: 0; font-size: 22px; font-weight: 600"><?= e($p['name']) ?></h3>
<p style="margin: 0; font-size: 14px; color: #4D5070"><?= e($p['location']) ?></p>
<p style="margin: 0; font-size: 15px; line-height: 1.5; color: #4D5070"><?= e($p['description']) ?></p>
<div style="margin-top: auto; padding-top: 16px; border-top: 1px solid #E7E9F3; display: flex; justify-content: space-between; align-items: center; gap: 12px"><span><strong style="font-family: 'Space Grotesk', sans-serif; font-size: 22px"><?= e($p['plots']) ?></strong><span style="font-size: 14px; color: #4D5070"> plots</span></span><a href="#contact" style="font-size: 14px; font-weight: 600; color: #2E2F85; text-decoration: none; min-height: 44px; display: inline-flex; align-items: center">Register interest →</a></div>
</div>
</article>
<?php endforeach; ?>

</div>
</div>
<div class="carousel-nav"><button type="button" data-step="-1" aria-label="Previous projects"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 5l-7 7 7 7"></path></svg></button><button type="button" data-step="1" aria-label="Next projects"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 5l7 7-7 7"></path></svg></button></div>
</section>

<section aria-labelledby="roi-title" style="margin-top: clamp(36px, 4.5vw, 56px); background: #1C1D5C; color: #FFFFFF">
<div style="max-width: 1200px; margin: 0 auto; padding: clamp(36px, 4.5vw, 56px) 24px; box-sizing: border-box; display: flex; flex-wrap: wrap; gap: 56px; align-items: center">
<div class="reveal" style="flex: 1 1 380px; min-width: 0">
<p style="margin: 0; font-size: 14px; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; color: #E0B23B">Better than gold</p>
<h2 id="roi-title" style="margin: 12px 0 0; font-size: clamp(32px, 4vw, 44px); line-height: 1.1; letter-spacing: -0.01em">Our land has outpaced gold</h2>
<p style="margin: 16px 0 0; font-size: 17px; line-height: 1.6; color: #C9CBEB">Prices per sq.ft at our earlier townships, against the price of gold per gram over the same years.</p>
<a href="#contact" class="btn" style="display: inline-flex; align-items: center; gap: 10px; margin-top: 28px; min-height: 52px; padding: 0 26px; border-radius: 999px; background: #FFFFFF; color: #1C1D5C; text-decoration: none; font-weight: 600">Talk to an advisor<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
</div>
<div class="reveal" style="flex: 1.3 1 460px; min-width: 0; display: flex; flex-direction: column; gap: 28px">
<div style="display: flex; flex-direction: column; gap: 10px">
<div style="display: flex; justify-content: space-between; gap: 16px; flex-wrap: wrap; font-size: 15px"><span style="font-weight: 600">Doctor Township, Guduvancherry · 2014</span><span style="color: #C9CBEB">₹685 → ₹3,500 / sq.ft</span></div>
<div style="display: flex; align-items: center; gap: 14px"><div style="flex: 1; height: 14px; border-radius: 999px; background: rgba(255, 255, 255, 0.1)"><div class="grow" style="width: 100%; height: 100%; border-radius: 999px; background: #5FBEE5"></div></div><span style="font-family: 'Space Grotesk', sans-serif; font-size: 24px; font-weight: 700; width: 64px; text-align: right">5.1×</span></div>
</div>
<div style="display: flex; flex-direction: column; gap: 10px">
<div style="display: flex; justify-content: space-between; gap: 16px; flex-wrap: wrap; font-size: 15px"><span style="font-weight: 600">Sri Kallaazhagar City, Manimangalam · 2015</span><span style="color: #C9CBEB">₹415 → ₹1,600 / sq.ft</span></div>
<div style="display: flex; align-items: center; gap: 14px"><div style="flex: 1; height: 14px; border-radius: 999px; background: rgba(255, 255, 255, 0.1)"><div class="grow" style="width: 76%; height: 100%; border-radius: 999px; background: #5FBEE5"></div></div><span style="font-family: 'Space Grotesk', sans-serif; font-size: 24px; font-weight: 700; width: 64px; text-align: right">3.9×</span></div>
</div>
<div style="display: flex; flex-direction: column; gap: 10px">
<div style="display: flex; justify-content: space-between; gap: 16px; flex-wrap: wrap; font-size: 15px"><span style="font-weight: 600">Gold · 2014 to today</span><span style="color: #C9CBEB">₹2,700 → ₹6,715 / gram</span></div>
<div style="display: flex; align-items: center; gap: 14px"><div style="flex: 1; height: 14px; border-radius: 999px; background: rgba(255, 255, 255, 0.1)"><div class="grow" style="width: 49%; height: 100%; border-radius: 999px; background: #E0B23B"></div></div><span style="font-family: 'Space Grotesk', sans-serif; font-size: 24px; font-weight: 700; width: 64px; text-align: right">2.5×</span></div>
</div>
<p style="margin: 0; font-size: 13px; line-height: 1.5; color: #A6A9D6">Figures as published by Sky Home Enterprises. Past price growth does not guarantee future returns.</p>
</div>
</div>
</section>

<section aria-labelledby="why-title" style="max-width: 1200px; margin: 0 auto; padding: clamp(36px, 4.5vw, 56px) 24px 0; box-sizing: border-box">
<p style="margin: 0; font-size: 14px; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; color: #2E2F85">Why Sky Home</p>
<h2 class="reveal" id="why-title" style="margin: 12px 0 0; max-width: 640px; font-size: clamp(32px, 4vw, 44px); line-height: 1.1; letter-spacing: -0.01em">Buying land, made simple and safe</h2>
<div style="display: flex; flex-wrap: wrap; gap: 20px; margin-top: 40px">
<div class="reveal lift" style="flex: 1 1 240px; min-width: 0; background: #F0F1F8; border-radius: 20px; padding: 28px; display: flex; flex-direction: column; gap: 12px">
<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#1C1D5C" stroke-width="1.6" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8-8 9-4.6-1-8-4.5-8-9V6l8-3z"></path><path d="M8.5 12l2.5 2.5 4.5-5"></path></svg>
<h3 style="margin: 0; font-size: 20px; font-weight: 600">DTCP and RERA approved</h3>
<p style="margin: 0; font-size: 15px; line-height: 1.55; color: #4D5070">Approved layouts with the paperwork you need to build and resell.</p>
</div>
<div class="reveal lift" style="flex: 1 1 240px; min-width: 0; background: #F0F1F8; border-radius: 20px; padding: 28px; display: flex; flex-direction: column; gap: 12px">
<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#1C1D5C" stroke-width="1.6" aria-hidden="true"><path d="M7 3h7l5 5v13H7z"></path><path d="M14 3v5h5M10 13h6M10 17h6"></path></svg>
<h3 style="margin: 0; font-size: 20px; font-weight: 600">Free registration</h3>
<p style="margin: 0; font-size: 15px; line-height: 1.55; color: #4D5070">Save the registration cost on most of our ongoing projects.</p>
</div>
<div class="reveal lift" style="flex: 1 1 240px; min-width: 0; background: #F0F1F8; border-radius: 20px; padding: 28px; display: flex; flex-direction: column; gap: 12px">
<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#1C1D5C" stroke-width="1.6" aria-hidden="true"><rect x="3" y="6" width="18" height="13" rx="2"></rect><path d="M3 10h18M7 15h4"></path></svg>
<h3 style="margin: 0; font-size: 20px; font-weight: 600">50/50 EMI</h3>
<p style="margin: 0; font-size: 15px; line-height: 1.55; color: #4D5070">Pay half to own your plot and the rest in EMIs, at no extra cost.</p>
</div>
<div class="reveal lift" style="flex: 1 1 240px; min-width: 0; background: #FBF1D6; border-radius: 20px; padding: 28px; display: flex; flex-direction: column; gap: 12px">
<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#1C1D5C" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="12" r="8.5"></circle><circle cx="12" cy="12" r="5"></circle><path d="M12 9.5v5"></path></svg>
<h3 style="margin: 0; font-size: 20px; font-weight: 600">Gold coin gift</h3>
<p style="margin: 0; font-size: 15px; line-height: 1.55; color: #4D5070">A 1 g or 2 g gold coin with every purchase on select projects.</p>
</div>
</div>
</section>

<section id="testimonials" aria-labelledby="t-title" style="margin-top: clamp(36px, 4.5vw, 56px); background: #F6F7FB">
<div style="max-width: 1200px; margin: 0 auto; padding: clamp(36px, 4.5vw, 56px) 24px; box-sizing: border-box">
<p style="margin: 0; font-size: 14px; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; color: #2E2F85"><?= e($data['testimonials']['eyebrow']) ?></p>
<h2 class="reveal" id="t-title" style="margin: 12px 0 0; font-size: clamp(32px, 4vw, 44px); line-height: 1.1; letter-spacing: -0.01em"><?= e($data['testimonials']['title']) ?></h2>
<div style="display: flex; flex-wrap: wrap; gap: 20px; margin-top: 40px">
<?php foreach ($data['testimonials']['items'] as $t): ?>
<figure class="reveal lift" style="flex: 1 1 250px; min-width: 0; margin: 0; background: #FFFFFF; border: 1px solid #DDE0EE; border-radius: 20px; padding: 26px; display: flex; flex-direction: column; gap: 18px">
<svg width="28" height="28" viewBox="0 0 24 24" fill="#D3E9F5" aria-hidden="true"><path d="M4 18v-5c0-4 2-7 6-8v3c-2 .8-3 2.4-3 4h3v6zm10 0v-5c0-4 2-7 6-8v3c-2 .8-3 2.4-3 4h3v6z"></path></svg>
<blockquote style="margin: 0; font-size: 16px; line-height: 1.6"><?= e($t['quote']) ?></blockquote>
<figcaption style="margin-top: auto; display: flex; align-items: center; gap: 12px"><span style="width: 44px; height: 44px; border-radius: 50%; background: #E7F5FC; color: #2E2F85; font-weight: 600; font-size: 15px; display: flex; align-items: center; justify-content: center; flex-shrink: 0"><?= e(initials($t['name'])) ?></span><span style="display: flex; flex-direction: column"><strong style="font-size: 15px"><?= e($t['name']) ?></strong><span style="font-size: 13px; color: #4D5070"><?= e($t['detail']) ?></span></span></figcaption>
</figure>
<?php endforeach; ?>
</div>
</div>
</section>

<section id="contact" aria-labelledby="contact-title" style="max-width: 1200px; margin: 0 auto; padding: clamp(36px, 4.5vw, 56px) 24px; box-sizing: border-box">
<div class="reveal" style="background: #E7F5FC; border-radius: 28px; padding: clamp(18px, 5vw, 56px); display: flex; flex-wrap: wrap; gap: 48px">
<div style="flex: 1 1 360px; min-width: 0; display: flex; flex-direction: column; gap: 16px">
<p style="margin: 0; font-size: 14px; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; color: #2E2F85">Let's talk</p>
<h2 id="contact-title" style="margin: 0; font-size: clamp(32px, 4vw, 44px); line-height: 1.1; letter-spacing: -0.01em">Book a free site visit</h2>
<p style="margin: 0; font-size: 17px; line-height: 1.6; color: #4D5070">Tell us which project you like and we'll call you back to plan a visit.</p>
<div style="display: flex; flex-direction: column; gap: 14px; margin-top: 12px; font-size: 15px">
<a href="tel:<?= e($site['phone_link']) ?>" style="display: flex; align-items: center; gap: 12px; text-decoration: none; min-height: 44px"><span style="width: 44px; height: 44px; border-radius: 12px; background: #FFFFFF; display: flex; align-items: center; justify-content: center; flex-shrink: 0"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"></path></svg></span><?= e($site['phone']) ?> · 044‑42654144</a>
<a href="mailto:<?= e($site['email']) ?>" style="display: flex; align-items: center; gap: 12px; text-decoration: none; min-height: 44px"><span style="width: 44px; height: 44px; border-radius: 12px; background: #FFFFFF; display: flex; align-items: center; justify-content: center; flex-shrink: 0"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="M3 7l9 6 9-6"></path></svg></span><span style="min-width: 0; overflow-wrap: anywhere"><?= e($site['email']) ?></span></a>
<span style="display: flex; align-items: flex-start; gap: 12px; line-height: 1.5"><span style="width: 44px; height: 44px; border-radius: 12px; background: #FFFFFF; display: flex; align-items: center; justify-content: center; flex-shrink: 0"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"></path><circle cx="12" cy="10" r="2.5"></circle></svg></span><span style="padding-top: 2px">MF-14, Labour Colony, SIDCO Industrial Estate, Guindy, Chennai, Tamil Nadu 600032</span></span>
</div>
</div>
<?php if ($enquiry['status'] === 'sent'): ?>
<?php require __DIR__ . '/includes/enquiry-done.php'; ?>
<?php else: ?>
<form class="eq-form" aria-label="Enquiry" method="post" action="#contact" data-enquiry>
<div class="eq-row">
<div class="eq-field">
<label for="eq-name">Full name</label>
<input id="eq-name" type="text" name="name" required maxlength="100" autocomplete="name" value="<?= e($old['name']) ?>" placeholder="Your name" aria-describedby="eq-name-error"<?= $invalid('name') ?>>
<span class="eq-error" id="eq-name-error"><?= e($fieldErrors['name'] ?? '') ?></span>
</div>
<div class="eq-field">
<label for="eq-phone">Phone</label>
<input id="eq-phone" type="tel" name="phone" required maxlength="20" autocomplete="tel" value="<?= e($old['phone']) ?>" placeholder="+91 98765 43210" aria-describedby="eq-phone-error"<?= $invalid('phone') ?>>
<span class="eq-error" id="eq-phone-error"><?= e($fieldErrors['phone'] ?? '') ?></span>
</div>
</div>
<div class="eq-row">
<div class="eq-field">
<label for="eq-email">Email</label>
<input id="eq-email" type="email" name="email" required maxlength="254" autocomplete="email" value="<?= e($old['email']) ?>" placeholder="name@example.com" aria-describedby="eq-email-error"<?= $invalid('email') ?>>
<span class="eq-error" id="eq-email-error"><?= e($fieldErrors['email'] ?? '') ?></span>
</div>
<div class="eq-field">
<label for="eq-project">Project of interest</label>
<select id="eq-project" name="project"><?php foreach ($enquiryProjects as $option): ?><option<?= $option === $old['project'] ? ' selected' : '' ?>><?= e($option) ?></option><?php endforeach; ?></select>
</div>
</div>
<div class="eq-field">
<label for="eq-message">Message <span class="eq-optional">(optional)</span></label>
<textarea id="eq-message" name="message" rows="3" maxlength="2000" placeholder="Preferred visit date, plot size, questions…"><?= e($old['message']) ?></textarea>
</div>
<div class="eq-field">
<label class="eq-consent"><input type="checkbox" name="consent" value="1" required<?= $old['consent'] ? ' checked' : '' ?> aria-describedby="eq-consent-error"<?= $invalid('consent') ?>><span>I agree to the <a href="terms-and-conditions.php" target="_blank">terms and conditions</a> and <a href="privacy-policy.php" target="_blank">privacy policy</a>, and to receive updates by SMS, email or WhatsApp.</span></label>
<span class="eq-error" id="eq-consent-error"><?= e($fieldErrors['consent'] ?? '') ?></span>
</div>
<p class="eq-alert" role="alert"<?= $enquiry['status'] === 'failed' ? '' : ' hidden' ?>>Sorry, we couldn't send your enquiry just now. Please try again, or call us on <a href="tel:<?= e($site['phone_link']) ?>"><?= e($site['phone']) ?></a>.</p>
<div aria-hidden="true" style="position: absolute; left: -9999px"><label>Leave this empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
<button type="submit" class="btn eq-send"><span class="eq-spinner" aria-hidden="true"></span><span class="eq-label">Send enquiry</span></button>
<p class="eq-note">Sending an enquiry is not a booking or purchase agreement.</p>
</form>
<template id="enquiry-done"><?php require __DIR__ . '/includes/enquiry-done.php'; ?></template>
<?php endif; ?>
</div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
