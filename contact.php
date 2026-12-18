<?php require_once 'config.php'; $site=db()->query("SELECT * FROM site_content WHERE id=1")->fetch(); $success=''; $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $subject=trim($_POST['subject']??''); $message=trim($_POST['message']??'');
 if($name && filter_var($email,FILTER_VALIDATE_EMAIL) && $message){
  $stmt=db()->prepare("INSERT INTO messages(name,email,subject,message) VALUES(?,?,?,?)"); $stmt->execute([$name,$email,$subject,$message]); $success='Your message has been sent. Thank you!';
 } else $error='Please enter your name, a valid email, and a message.';
} ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Contact Me</title><link rel="stylesheet" href="assets/css/style.css?v=public-header-no-brand"></head><body>
<?php include 'includes/nav.php'; ?><main class="container page narrow"><p class="eyebrow">LET'S CONNECT</p><h1>Contact Me</h1><p>Have a project or opportunity in mind? Send me a message.</p>
<?php if($success): ?><p class="notice"><?=e($success)?></p><?php endif; ?><?php if($error): ?><p class="error"><?=e($error)?></p><?php endif; ?>
<form method="post" class="form"><label>Your Name<input name="name" required></label><label>Email Address<input type="email" name="email" required></label><label>Subject<input name="subject"></label><label>Message<textarea name="message" rows="6" required></textarea></label><button class="button" type="submit">Send Message</button></form>
<p class="muted">Email: <a href="mailto:<?=e($site['email'])?>"><?=e($site['email'])?></a> · Location: <?=e($site['location'])?></p></main><?php include 'includes/footer.php'; ?><script src="assets/js/script.js"></script></body></html>