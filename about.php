<?php
require_once 'config.php';
$site = db()->query("SELECT * FROM site_content WHERE id=1")->fetch();
$projectWork = db()->query("SELECT title, category, description, image, video FROM projects WHERE (image IS NOT NULL AND image <> '') OR (video IS NOT NULL AND video <> '') ORDER BY created_at DESC, id DESC")->fetchAll();
$creativeWork = array_values(array_filter($projectWork, static fn(array $work): bool => !empty($work['image'])));
$videoWork = array_values(array_filter($projectWork, static fn(array $work): bool => !empty($work['video'])));
$storyboardWork = array_values(array_filter($creativeWork, static fn(array $work): bool => $work['category'] === 'Storyboarding'));
$designWork = array_values(array_filter($creativeWork, static fn(array $work): bool => in_array($work['category'], ['Uniform Design', 'Branding & Logo Design', 'Logo & Branding'], true)));
$photoWork = array_values(array_filter($creativeWork, static fn(array $work): bool => in_array($work['category'], ['3D Modeling', 'Photography'], true)));
$designCategories = ['Uniform Design', 'Branding & Logo Design', 'Logo & Branding'];
$skills = [
    ['id' => 'animation-2d', 'label' => '2D Animation', 'icon' => '2D', 'icon_class' => 'skill-icon--2d', 'categories' => ['2D Animation']],
    ['id' => 'modeling-3d', 'label' => '3D Modeling', 'icon' => '3D', 'icon_class' => 'skill-icon--3d', 'categories' => ['3D Modeling', '3D Animation']],
    ['id' => 'blender', 'label' => 'Blender', 'icon' => 'Bl', 'icon_class' => 'skill-icon--blender', 'categories' => ['3D Modeling', '3D Animation']],
    ['id' => 'photoshop', 'label' => 'Adobe Photoshop', 'icon' => 'Ps', 'icon_class' => 'skill-icon--photoshop', 'categories' => array_merge($designCategories, ['Storyboarding'])],
    ['id' => 'illustrator', 'label' => 'Adobe Illustrator', 'icon' => 'Ai', 'icon_class' => 'skill-icon--illustrator', 'categories' => $designCategories],
    ['id' => 'animate', 'label' => 'Adobe Animate', 'icon' => 'An', 'icon_class' => 'skill-icon--animate', 'categories' => ['2D Animation']],
    ['id' => 'graphic-design', 'label' => 'Graphic Design', 'icon' => 'GD', 'icon_class' => 'skill-icon--design', 'categories' => $designCategories],
    ['id' => 'storyboarding', 'label' => 'Storyboarding', 'icon' => 'SB', 'icon_class' => 'skill-icon--storyboard', 'categories' => ['Storyboarding']],
];
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>About Me</title><link rel="stylesheet" href="assets/css/style.css?v=public-header-no-brand"></head><body>
<?php include 'includes/nav.php'; ?><main class="container page"><p class="eyebrow">GET TO KNOW ME</p><h1>About Me</h1><div class="content-panel"><h2><?=e($site['full_name'])?></h2><p><?=nl2br(e($site['about_text']))?></p>
<h3>Skills &amp; Tools</h3><ul class="skill-grid">
<?php foreach ($skills as $skill): ?><li><button class="skill-item" type="button" data-skill-toggle aria-controls="skill-work-<?=e($skill['id'])?>" aria-expanded="false">
<span class="skill-icon <?=e($skill['icon_class'])?>" aria-hidden="true"><?=e($skill['icon'])?></span><span><?=e($skill['label'])?></span><span class="skill-item-toggle" aria-hidden="true">+</span>
</button></li><?php endforeach; ?>
</ul><div class="skill-work-results" aria-live="polite"><p class="muted" data-skill-hint>Choose a skill to see related work from my portfolio.</p>
<?php foreach ($skills as $skill):
$skillProjects = array_values(array_filter($projectWork, static function (array $work) use ($skill): bool {
    return in_array($work['category'], $skill['categories'], true);
}));
?>
<section class="skill-work-panel" id="skill-work-<?=e($skill['id'])?>" aria-labelledby="skill-title-<?=e($skill['id'])?>" hidden><h3 id="skill-title-<?=e($skill['id'])?>"><?=e($skill['label'])?> Projects</h3>
<?php if ($skillProjects): ?><div class="grid skill-work-grid"><?php foreach ($skillProjects as $work): ?><article class="card skill-work-project">
<?php if (!empty($work['image'])): ?><img src="assets/uploads/<?=e($work['image'])?>" alt="<?=e($work['title'])?>" loading="lazy"><?php elseif (!empty($work['video'])): ?><video controls preload="none" playsinline aria-label="<?=e($work['title'])?> video"><source src="assets/uploads/<?=e($work['video'])?>" type="video/mp4">Your browser does not support embedded videos.</video><?php endif; ?>
<div class="card-body"><small><?=e($work['category'])?></small><h4><?=e($work['title'])?></h4><?php if (!empty($work['description'])): ?><p><?=nl2br(e($work['description']))?></p><?php endif; ?></div>
</article><?php endforeach; ?></div><?php else: ?><p class="muted">No matching work has been added yet.</p><?php endif; ?></section>
<?php endforeach; ?></div></div>
<section aria-labelledby="about-more-title"><div class="section-heading"><div><p class="eyebrow">MY CREATIVE SIDE</p><h2 id="about-more-title">A Little More About Me</h2></div></div>
<div class="grid">
<article class="card"><div class="card-body"><h3>Animation &amp; Storytelling</h3><p>I enjoy exploring stories through 2D and 3D animation. Storyboards and character expressions help me plan scenes before bringing them to life.</p><div class="about-work-gallery"><?php foreach($storyboardWork as $work): ?><button class="gallery-trigger" type="button" data-gallery-trigger data-gallery-source="assets/uploads/<?=e($work['image'])?>" data-gallery-title="<?=e($work['title'])?>" data-gallery-description="<?=e($work['description'])?>" aria-label="View <?=e($work['title'])?> in slideshow"><img src="assets/uploads/<?=e($work['image'])?>" alt="<?=e($work['title'])?>"><span class="gallery-trigger-label">View</span></button><?php endforeach; ?></div></div></article>
<article class="card"><div class="card-body"><h3>Design &amp; Visual Identity</h3><p>I create visual concepts such as sports uniforms and logos. I like using color, layout, and clear visual details to give each design its own character.</p><div class="about-work-gallery"><?php foreach($designWork as $work): ?><button class="gallery-trigger" type="button" data-gallery-trigger data-gallery-source="assets/uploads/<?=e($work['image'])?>" data-gallery-title="<?=e($work['title'])?>" data-gallery-description="<?=e($work['description'])?>" aria-label="View <?=e($work['title'])?> in slideshow"><img src="assets/uploads/<?=e($work['image'])?>" alt="<?=e($work['title'])?>"><span class="gallery-trigger-label">View</span></button><?php endforeach; ?></div></div></article>
<article class="card"><div class="card-body"><h3>3D &amp; Photography</h3><p>3D modeling and photography let me explore form, light, and composition—from modeled scenes to moments captured outdoors.</p><div class="about-work-gallery"><?php foreach($photoWork as $work): ?><button class="gallery-trigger" type="button" data-gallery-trigger data-gallery-source="assets/uploads/<?=e($work['image'])?>" data-gallery-title="<?=e($work['title'])?>" data-gallery-description="<?=e($work['description'])?>" aria-label="View <?=e($work['title'])?> in slideshow"><img src="assets/uploads/<?=e($work['image'])?>" alt="<?=e($work['title'])?>"><span class="gallery-trigger-label">View</span></button><?php endforeach; ?></div></div></article>
<article class="card"><div class="card-body"><h3>My Direction</h3><p>As a BSEMC student majoring in Animation Technology, I’m continuing to develop my creative and technical skills and make multimedia work that communicates ideas clearly.</p></div></article>
</div>
<?php if ($videoWork): ?><div class="about-video-section"><div class="section-heading"><div><p class="eyebrow">VIDEO PORTFOLIO</p><h2>Video Projects</h2></div></div>
<div class="grid"><?php foreach ($videoWork as $work): ?><article class="card">
<video controls preload="metadata" playsinline aria-label="<?=e($work['title'])?> video"><source src="assets/uploads/<?=e($work['video'])?>" type="video/mp4">Your browser does not support embedded videos.</video>
<div class="card-body"><small><?=e($work['category'])?></small><h3><?=e($work['title'])?></h3><?php if ($work['description']): ?><p><?=nl2br(e($work['description']))?></p><?php endif; ?></div>
</article><?php endforeach; ?></div></div><?php endif; ?></section></main>
<?php include 'includes/project-gallery.php'; include 'includes/footer.php'; ?><script src="assets/js/script.js?v=skill-work-1"></script></body></html>