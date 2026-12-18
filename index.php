<?php
require_once 'config.php';
$site = db()->query("SELECT * FROM site_content WHERE id=1")->fetch();
$projects = db()->query("SELECT * FROM projects ORDER BY created_at DESC LIMIT 6")->fetchAll();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=e($site['full_name'])?> | Portfolio</title><link rel="stylesheet" href="assets/css/style.css?v=public-header-no-brand"></head><body>
<?php include 'includes/nav.php'; ?>
<main>
<section class="hero"><div class="container hero-layout"><div class="hero-copy"><p class="eyebrow">WELCOME TO MY PORTFOLIO</p>
<h1><?=e($site['full_name'])?></h1><h2><?=e($site['headline'])?></h2>
<p>Creative ideas brought to life through design, animation, and multimedia.</p>
<a class="button" href="projects.php">View My Work</a> <a class="button outline" href="contact.php">Contact Me</a></div>
<figure class="hero-portrait"><img src="assets/uploads/hero-portrait.jpg" alt="Portrait of <?=e($site['full_name'])?>"></figure></div></section>
<section class="section container"><div class="section-heading"><p class="eyebrow">FEATURED WORK</p><h2>Selected Projects</h2></div>
<div class="grid"><?php foreach($projects as $p): ?><article class="card">
<?php if($p['video']): ?><video controls preload="metadata" playsinline aria-label="<?=e($p['title'])?> video"><source src="assets/uploads/<?=e($p['video'])?>" type="video/mp4">Your browser does not support embedded videos.</video><?php elseif($p['image']): ?><button class="gallery-trigger" type="button" data-gallery-trigger data-gallery-source="assets/uploads/<?=e($p['image'])?>" data-gallery-title="<?=e($p['title'])?>" data-gallery-description="<?=e($p['description'])?>" aria-label="View <?=e($p['title'])?> in slideshow"><img src="assets/uploads/<?=e($p['image'])?>" alt="<?=e($p['title'])?>"><span class="gallery-trigger-label">View image</span></button><?php endif; ?>
<div class="card-body"><small><?=e($p['category'])?></small><h3><?=e($p['title'])?></h3><p><?=e(mb_strimwidth($p['description'] ?? '',0,130,'...'))?></p></div></article><?php endforeach; ?>
<?php if(!$projects): ?><p class="muted">Your projects will appear here after you add them in the admin panel.</p><?php endif; ?></div>
<a class="text-link" href="projects.php">See all projects →</a></section></main><?php include 'includes/project-gallery.php'; ?>
<?php include 'includes/footer.php'; ?><script src="assets/js/script.js?v=homepage-portrait"></script></body></html>
