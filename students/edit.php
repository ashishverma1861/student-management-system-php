<?php
/**
 * Edit Student  —  students/edit.php
 */
require_once __DIR__ . '/../includes/auth.php';
requireAuth();
$db = getDB();

$id = (int)($_GET['id'] ?? 0);
if (!$id) { setFlash('danger','Invalid student ID.'); redirect(BASE_URL.'students/view.php'); }

// Fetch existing record
$student = $db->prepare('SELECT * FROM students WHERE id=? LIMIT 1');
$student->execute([$id]);
$student = $student->fetch();
if (!$student) { setFlash('danger','Student not found.'); redirect(BASE_URL.'students/view.php'); }

$courses = $db->query('SELECT id,course_name FROM courses ORDER BY course_name')->fetchAll();
$errors  = [];
$data    = $student;  // pre-fill form with existing values

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['student_id'] = trim($_POST['student_id'] ?? '');
    $data['full_name']  = trim($_POST['full_name']  ?? '');
    $data['email']      = trim($_POST['email']       ?? '');
    $data['phone']      = trim($_POST['phone']       ?? '');
    $data['gender']     = trim($_POST['gender']      ?? 'Male');
    $data['course_id']  = (int)($_POST['course_id']  ?? 0);
    $data['address']    = trim($_POST['address']     ?? '');

    // Validate
    if (!$data['student_id']) $errors[] = 'Student ID is required.';
    if (!$data['full_name'])  $errors[] = 'Full name is required.';
    if (!$data['email'] || !filter_var($data['email'],FILTER_VALIDATE_EMAIL))
        $errors[] = 'Valid email is required.';

    // Duplicate checks (exclude current record)
    if ($data['student_id']) {
        $chk = $db->prepare('SELECT id FROM students WHERE student_id=? AND id!=? LIMIT 1');
        $chk->execute([$data['student_id'],$id]);
        if ($chk->fetch()) $errors[] = 'Student ID already used by another record.';
    }
    if ($data['email']) {
        $chk = $db->prepare('SELECT id FROM students WHERE email=? AND id!=? LIMIT 1');
        $chk->execute([$data['email'],$id]);
        if ($chk->fetch()) $errors[] = 'Email already used by another record.';
    }

    // Image upload (optional)
    $imgName = $student['profile_image'];
    if (!empty($_FILES['profile_image']['name'])) {
        $file    = $_FILES['profile_image'];
        $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/gif'=>'gif','image/webp'=>'webp'];
        $mime    = mime_content_type($file['tmp_name']);
        if (!isset($allowed[$mime])) {
            $errors[] = 'Image must be JPG, PNG, GIF, or WEBP.';
        } elseif ($file['size'] > MAX_FILE_SIZE) {
            $errors[] = 'Image must be smaller than 2 MB.';
        } else {
            $newName = uniqid('stu_',true) . '.' . $allowed[$mime];
            if (move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $newName)) {
                // Delete old image (if not default)
                if ($imgName !== 'default.png' && file_exists(UPLOAD_DIR.$imgName)) {
                    @unlink(UPLOAD_DIR.$imgName);
                }
                $imgName = $newName;
            } else {
                $errors[] = 'Failed to upload image.';
            }
        }
    }

    if (empty($errors)) {
        $upd = $db->prepare(
            "UPDATE students SET student_id=?,full_name=?,email=?,phone=?,gender=?,
             course_id=?,address=?,profile_image=? WHERE id=?"
        );
        $upd->execute([
            $data['student_id'],$data['full_name'],$data['email'],
            $data['phone'],$data['gender'],
            $data['course_id'] ?: null,
            $data['address'],$imgName,$id
        ]);
        setFlash('success','Student "' . $data['full_name'] . '" updated successfully!');
        redirect(BASE_URL.'students/view.php');
    }
}

$pageTitle = 'Edit Student';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="app-wrapper">
<?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
<div class="main-content">

  <div class="top-navbar">
    <div class="navbar-left">
      <button class="sidebar-toggle-btn" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>
      <span class="page-title-bar">Edit Student</span>
    </div>
    <div class="navbar-right">
      <a href="<?= BASE_URL ?>students/view.php" class="btn btn-sm btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i>Back
      </a>
      <a href="<?= BASE_URL ?>logout.php" class="btn btn-sm btn-outline-danger" onclick="return confirm('Logout?')">
        <i class="fa-solid fa-right-from-bracket"></i>
      </a>
    </div>
  </div>

  <div class="page-content">
    <nav aria-label="breadcrumb" class="mb-3">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>dashboard.php">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>students/view.php">Students</a></li>
        <li class="breadcrumb-item active">Edit: <?= e($student['full_name']) ?></li>
      </ol>
    </nav>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger alert-dismissible mb-3">
        <i class="fa-solid fa-circle-xmark me-1"></i><strong>Fix these errors:</strong>
        <ul class="mb-0 mt-1 ps-3">
          <?php foreach($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <div class="card">
      <div class="card-header">
        <i class="fa-solid fa-pen me-2 text-accent"></i>
        Editing: <strong><?= e($student['full_name']) ?></strong>
        <span class="ms-2" style="font-size:.8rem;color:var(--text-muted)">
          ID: <?= e($student['student_id']) ?>
        </span>
      </div>
      <div class="card-body">
        <form method="POST" enctype="multipart/form-data" class="needs-val" novalidate>

          <!-- Profile Image -->
          <div class="text-center mb-4">
            <div class="img-preview-wrap mx-auto mb-2" id="previewWrap"
                 onclick="document.getElementById('profile_image').click()">
              <?php
              $imgPath = UPLOAD_DIR . $data['profile_image'];
              if ($data['profile_image'] !== 'default.png' && file_exists($imgPath)):
              ?>
                <img src="<?= UPLOAD_URL.e($data['profile_image']).'?v='.time() ?>" alt="Profile">
              <?php else: ?>
                <div class="ph-icon"><i class="fa-solid fa-camera"></i></div>
              <?php endif; ?>
            </div>
            <input type="file" id="profile_image" name="profile_image"
                   accept="image/jpeg,image/png,image/gif,image/webp" class="d-none">
            <div class="text-muted" style="font-size:.78rem">Click to change photo (JPG/PNG, max 2 MB)</div>
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Student ID <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-id-card"></i></span>
                <input type="text" name="student_id" class="form-control"
                       value="<?= e($data['student_id']) ?>" required>
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label">Full Name <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                <input type="text" name="full_name" class="form-control"
                       value="<?= e($data['full_name']) ?>" required>
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label">Email Address <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                <input type="email" name="email" class="form-control"
                       value="<?= e($data['email']) ?>" required>
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label">Phone Number</label>
              <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
                <input type="tel" name="phone" class="form-control"
                       value="<?= e($data['phone']) ?>">
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label">Gender</label>
              <select name="gender" class="form-select">
                <?php foreach(['Male','Female','Other'] as $g): ?>
                  <option value="<?= $g ?>" <?= $data['gender']===$g?'selected':'' ?>><?= $g ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-8">
              <label class="form-label">Course / Program</label>
              <select name="course_id" class="form-select">
                <option value="">— Select Course —</option>
                <?php foreach($courses as $c): ?>
                  <option value="<?= $c['id'] ?>"
                    <?= (int)$data['course_id']===(int)$c['id']?'selected':'' ?>>
                    <?= e($c['course_name']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label">Address</label>
              <textarea name="address" class="form-control" rows="3"><?= e($data['address']) ?></textarea>
            </div>
          </div>

          <!-- Meta info row -->
          <div class="row g-3 mt-1">
            <div class="col-md-6">
              <div style="background:var(--body-bg);border-radius:var(--radius-sm);padding:.75rem 1rem;font-size:.82rem">
                <i class="fa-solid fa-calendar-plus me-1 text-accent"></i>
                <strong>Created:</strong> <?= date('d M Y, h:i A',strtotime($student['created_at'])) ?>
              </div>
            </div>
            <div class="col-md-6">
              <div style="background:var(--body-bg);border-radius:var(--radius-sm);padding:.75rem 1rem;font-size:.82rem">
                <i class="fa-solid fa-calendar-pen me-1 text-accent"></i>
                <strong>Last Updated:</strong> <?= date('d M Y, h:i A',strtotime($student['updated_at'])) ?>
              </div>
            </div>
          </div>

          <hr class="my-4">
          <div class="d-flex gap-2 justify-content-end">
            <a href="<?= BASE_URL ?>students/view.php" class="btn btn-outline-secondary">
              <i class="fa-solid fa-xmark me-1"></i>Cancel
            </a>
            <button type="submit" class="btn btn-primary">
              <i class="fa-solid fa-floppy-disk me-1"></i>Update Student
            </button>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>
</div>
<script>initImgPreview('profile_image','previewWrap');</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
