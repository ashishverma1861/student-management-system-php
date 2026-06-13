<?php
/**
 * Add Student  —  students/add.php
 */
require_once __DIR__ . '/../includes/auth.php';
requireAuth();
$db = getDB();

$courses = $db->query('SELECT id,course_name FROM courses ORDER BY course_name')->fetchAll();
$errors  = [];
$data    = ['student_id'=>'','full_name'=>'','email'=>'','phone'=>'','gender'=>'Male','course_id'=>'','address'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect & sanitize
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

    // Duplicate checks
    if ($data['student_id']) {
        $chk = $db->prepare('SELECT id FROM students WHERE student_id=? LIMIT 1');
        $chk->execute([$data['student_id']]);
        if ($chk->fetch()) $errors[] = 'Student ID already exists.';
    }
    if ($data['email']) {
        $chk = $db->prepare('SELECT id FROM students WHERE email=? LIMIT 1');
        $chk->execute([$data['email']]);
        if ($chk->fetch()) $errors[] = 'Email already registered.';
    }

    // Profile image upload
    $imgName = 'default.png';
    if (!empty($_FILES['profile_image']['name'])) {
        $file    = $_FILES['profile_image'];
        $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/gif'=>'gif','image/webp'=>'webp'];
        $mime    = mime_content_type($file['tmp_name']);
        if (!isset($allowed[$mime])) {
            $errors[] = 'Image must be JPG, PNG, GIF, or WEBP.';
        } elseif ($file['size'] > MAX_FILE_SIZE) {
            $errors[] = 'Image must be smaller than 2 MB.';
        } else {
            $imgName = uniqid('stu_',true) . '.' . $allowed[$mime];
            if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $imgName)) {
                $errors[] = 'Failed to upload image. Check uploads/profiles/ is writable.';
                $imgName  = 'default.png';
            }
        }
    }

    if (empty($errors)) {
        $ins = $db->prepare(
            "INSERT INTO students (student_id,full_name,email,phone,gender,course_id,address,profile_image)
             VALUES (?,?,?,?,?,?,?,?)"
        );
        $ins->execute([
            $data['student_id'], $data['full_name'], $data['email'],
            $data['phone'], $data['gender'],
            $data['course_id'] ?: null,
            $data['address'],   $imgName
        ]);
        setFlash('success', 'Student "' . $data['full_name'] . '" added successfully!');
        redirect(BASE_URL . 'students/view.php');
    }
}

// Auto-generate next Student ID
$last = $db->query("SELECT student_id FROM students ORDER BY id DESC LIMIT 1")->fetchColumn();
preg_match('/(\d+)$/',$last??'',$m);
$nextNum  = isset($m[1]) ? (int)$m[1]+1 : 1;
$autoId   = 'STU-' . date('Y') . '-' . str_pad($nextNum,3,'0',STR_PAD_LEFT);

$pageTitle = 'Add Student';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="app-wrapper">
<?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
<div class="main-content">

  <div class="top-navbar">
    <div class="navbar-left">
      <button class="sidebar-toggle-btn" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>
      <span class="page-title-bar">Add New Student</span>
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
        <li class="breadcrumb-item active">Add Student</li>
      </ol>
    </nav>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger alert-dismissible mb-3">
        <i class="fa-solid fa-circle-xmark me-1"></i>
        <strong>Please fix the following errors:</strong>
        <ul class="mb-0 mt-1 ps-3">
          <?php foreach($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <div class="card">
      <div class="card-header">
        <i class="fa-solid fa-user-plus me-2 text-accent"></i>Student Information
      </div>
      <div class="card-body">
        <form method="POST" enctype="multipart/form-data" class="needs-val" novalidate>

          <!-- Profile Image -->
          <div class="text-center mb-4">
            <div class="img-preview-wrap mx-auto mb-2" onclick="document.getElementById('profile_image').click()"
                 id="previewWrap" style="cursor:pointer">
              <div class="ph-icon"><i class="fa-solid fa-camera"></i></div>
            </div>
            <input type="file" id="profile_image" name="profile_image"
                   accept="image/jpeg,image/png,image/gif,image/webp" class="d-none">
            <div class="text-muted" style="font-size:.78rem">Click photo to upload (JPG/PNG, max 2 MB)</div>
          </div>

          <div class="row g-3">
            <!-- Student ID -->
            <div class="col-md-6">
              <label class="form-label">Student ID <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-id-card"></i></span>
                <input type="text" name="student_id" class="form-control"
                       value="<?= e($data['student_id'] ?: $autoId) ?>"
                       placeholder="e.g. STU-2024-001" required>
              </div>
              <div class="form-text">Auto-generated. You can change it.</div>
            </div>

            <!-- Full Name -->
            <div class="col-md-6">
              <label class="form-label">Full Name <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                <input type="text" name="full_name" class="form-control"
                       value="<?= e($data['full_name']) ?>" placeholder="Enter full name" required>
              </div>
            </div>

            <!-- Email -->
            <div class="col-md-6">
              <label class="form-label">Email Address <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                <input type="email" name="email" class="form-control"
                       value="<?= e($data['email']) ?>" placeholder="student@email.com" required>
              </div>
            </div>

            <!-- Phone -->
            <div class="col-md-6">
              <label class="form-label">Phone Number</label>
              <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
                <input type="tel" name="phone" class="form-control"
                       value="<?= e($data['phone']) ?>" placeholder="+91 98765 43210">
              </div>
            </div>

            <!-- Gender -->
            <div class="col-md-4">
              <label class="form-label">Gender</label>
              <select name="gender" class="form-select">
                <?php foreach(['Male','Female','Other'] as $g): ?>
                  <option value="<?= $g ?>" <?= $data['gender']===$g?'selected':'' ?>><?= $g ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <!-- Course -->
            <div class="col-md-8">
              <label class="form-label">Course / Program</label>
              <select name="course_id" class="form-select">
                <option value="">— Select Course —</option>
                <?php foreach($courses as $c): ?>
                  <option value="<?= $c['id'] ?>" <?= $data['course_id']===(int)$c['id']?'selected':'' ?>>
                    <?= e($c['course_name']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <!-- Address -->
            <div class="col-12">
              <label class="form-label">Address</label>
              <textarea name="address" class="form-control" rows="3"
                        placeholder="Street, City, State, PIN"><?= e($data['address']) ?></textarea>
            </div>
          </div>

          <hr class="my-4">
          <div class="d-flex gap-2 justify-content-end">
            <a href="<?= BASE_URL ?>students/view.php" class="btn btn-outline-secondary">
              <i class="fa-solid fa-xmark me-1"></i>Cancel
            </a>
            <button type="submit" class="btn btn-primary">
              <i class="fa-solid fa-floppy-disk me-1"></i>Save Student
            </button>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>
</div>
<script>
initImgPreview('profile_image','previewWrap');
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
