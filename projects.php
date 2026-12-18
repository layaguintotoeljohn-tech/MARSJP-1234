<?php
require_once '../config.php';
require_admin();

function save_project_upload(string $field, string $label, array $allowedTypes, int $maxBytes, ?string &$error): ?string
{
    $file = $_FILES[$field] ?? null;
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = $label . ' upload failed.';
        return null;
    }

    if ($file['size'] > $maxBytes) {
        $error = $label . ' exceeds the upload size limit.';
        return null;
    }

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($allowedTypes[$extension]) || $allowedTypes[$extension] !== $mimeType) {
        $error = 'Choose a valid ' . $label . ' file.';
        return null;
    }

    $uploadDirectory = __DIR__ . '/../assets/uploads';
    if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0775, true)) {
        $error = 'The upload directory could not be created.';
        return null;
    }

    $filename = bin2hex(random_bytes(12)) . '.' . $extension;
    if (!move_uploaded_file($file['tmp_name'], $uploadDirectory . '/' . $filename)) {
        $error = $label . ' could not be saved.';
        return null;
    }

    return $filename;
}

$msg = '';
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $statement = db()->prepare('SELECT image, video FROM projects WHERE id = ?');
    $statement->execute([$id]);
    $project = $statement->fetch();
    db()->prepare('DELETE FROM projects WHERE id = ?')->execute([$id]);

    if ($project) {
        foreach (['image', 'video'] as $mediaField) {
            if ($project[$mediaField]) {
                $mediaPath = __DIR__ . '/../assets/uploads/' . basename($project[$mediaField]);
                if (is_file($mediaPath)) {
                    unlink($mediaPath);
                }
            }
        }
    }

    header('Location: projects.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? 'Design');
    $description = trim($_POST['description'] ?? '');
    $url = trim($_POST['project_url'] ?? '');

    if (!$title) {
        $msg = 'Project title is required.';
    } else {
        $uploadError = null;
        $image = save_project_upload('image', 'image', [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
        ], 5 * 1024 * 1024, $uploadError);
        $video = $uploadError ? null : save_project_upload('video', 'video', [
            'mp4' => 'video/mp4',
        ], 50 * 1024 * 1024, $uploadError);

        if ($uploadError) {
            if ($image) {
                unlink(__DIR__ . '/../assets/uploads/' . $image);
            }
            $msg = $uploadError;
        } else {
            $statement = db()->prepare(
                'INSERT INTO projects (title, category, description, image, video, project_url) VALUES (?, ?, ?, ?, ?, ?)'
            );
            $statement->execute([$title, $category, $description, $image, $video, $url]);
            $msg = 'Project added successfully.';
        }
    }
}

$items = db()->query('SELECT * FROM projects ORDER BY created_at DESC')->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manage Projects</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<main class="container page">
  <a class="text-link" href="index.php">← Dashboard</a>
  <h1>Manage Projects</h1>
  <?php if ($msg): ?><p class="notice"><?=e($msg)?></p><?php endif; ?>
  <form method="post" enctype="multipart/form-data" class="content-panel form">
    <h2>Add New Project</h2>
    <label>Project Title<input name="title" required></label>
    <label>Category<input name="category" value="Design"></label>
    <label>Description<textarea name="description" rows="4"></textarea></label>
    <label>Project Link (optional)<input type="url" name="project_url"></label>
    <label>Image (JPG, PNG, WEBP, GIF; max 5MB)<input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,.gif"></label>
    <label>Video (MP4; max 50MB)<input type="file" name="video" accept="video/mp4,.mp4"></label>
    <button class="button">Add Project</button>
  </form>
  <h2>Existing Projects</h2>
  <div class="table-wrap">
    <table>
      <tr><th>Project</th><th>Category</th><th>Media</th><th>Action</th></tr>
      <?php foreach ($items as $item): ?>
        <tr>
          <td><?=e($item['title'])?></td>
          <td><?=e($item['category'])?></td>
          <td><?=e($item['video'] ? 'Video' : ($item['image'] ? 'Image' : 'None'))?></td>
          <td><a class="text-link" href="?delete=<?=$item['id']?>" onclick="return confirm('Delete this project?')">Delete</a></td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</main>
<script src="../assets/js/script.js"></script>
</body>
</html>
