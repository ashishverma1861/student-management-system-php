<?php
/**
 * View All Students  —  students/view.php
 * Features: search, gender/course filter, pagination
 */
require_once __DIR__ . '/../includes/auth.php';
requireAuth();
$db = getDB();

// Pagination
$perPage = 10;
$page    = max(1,(int)($_GET['page'] ?? 1));
$offset  = ($page-1)*$perPage;

// Filters
$search  = trim($_GET['search']    ?? '');
$gF      = trim($_GET['gender']    ?? '');
$cF      = (int)($_GET['course_id'] ?? 0);

$where  = ['1=1'];
$params = [];
if ($search !== '') {
    $where[]  = '(s.full_name LIKE ? OR s.email LIKE ? OR s.student_id LIKE ? OR s.phone LIKE ?)';
    $like     = "%$search%";
    $params   = array_merge($params,[$like,$like,$like,$like]);
}
if ($gF !== '') { $where[] = 's.gender=?'; $params[] = $gF; }
if ($cF > 0)    { $where[] = 's.course_id=?'; $params[] = $cF; }
$wsql = implode(' AND ',$where);

// Count
$cst = $db->prepare("SELECT COUNT(*) FROM students s LEFT JOIN courses c ON s.course_id=c.id WHERE $wsql");
$cst->execute($params);
$total = (int)$cst->fetchColumn();
$pages = (int)ceil($total/$perPage);

// Fetch
$st = $db->prepare("SELECT s.*,c.course_name FROM students s LEFT JOIN courses c ON s.course_id=c.id
                    WHERE $wsql ORDER BY s.created_at DESC LIMIT $perPage OFFSET $offset");
$st->execute($params);
$students = $st->fetchAll();

$courses = $db->query('SELECT id,course_name FROM courses ORDER BY course_name')->fetchAll();

function bq(array $ov=[]): string {
    $base=['search'=>$_GET['search']??'','gender'=>$_GET['gender']??'','course_id'=>$_GET['course_id']??''];
    $m=array_merge($base,$ov);
    $f=array_filter($m,fn($v)=>$v!==''&&$v!=='0');
    return $f?'?'.http_build_query($f):'';
}

$pageTitle = 'All Students';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="app-wrapper">
<?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
<div class="main-content">

  <div class="top-navbar">
    <div class="navbar-left">
      <button class="sidebar-toggle-btn" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>
      <span class="page-title-bar">All Students</span>
    </div>
    <div class="navbar-right">
      <a href="<?= BASE_URL ?>students/add.php" class="btn btn-sm btn-primary">
        <i class="fa-solid fa-user-plus me-1"></i><span class="d-none d-sm-inline">Add Student</span>
      </a>
      <a href="<?= BASE_URL ?>logout.php" class="btn btn-sm btn-outline-danger" onclick="return confirm('Logout?')">
        <i class="fa-solid fa-right-from-bracket"></i>
      </a>
    </div>
  </div>

  <div class="page-content">
    <nav aria-label="breadcrumb" class="mb-3">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>dashboard.php"><i class="fa-solid fa-gauge-high me-1"></i>Dashboard</a></li>
        <li class="breadcrumb-item active">All Students</li>
      </ol>
    </nav>

    <?php $flash=getFlash(); if($flash): ?>
      <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible alert-auto mb-3">
        <i class="fa-solid fa-circle-check me-1"></i><?= e($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <!-- Search & Filter -->
    <div class="card mb-3">
      <div class="card-body py-3">
        <form method="GET" id="filterForm">
          <div class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
              <div class="search-bar">
                <i class="fa-solid fa-magnifying-glass si"></i>
                <input type="text" id="searchInput" name="search" class="form-control"
                       placeholder="Search name, email, ID, phone…" value="<?= e($search) ?>">
              </div>
            </div>
            <div class="col-6 col-md-2">
              <select name="gender" class="form-select" onchange="this.form.submit()">
                <option value="">All Genders</option>
                <?php foreach(['Male','Female','Other'] as $g): ?>
                  <option value="<?= $g ?>" <?= $gF===$g?'selected':'' ?>><?= $g ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-6 col-md-3">
              <select name="course_id" class="form-select" onchange="this.form.submit()">
                <option value="">All Courses</option>
                <?php foreach($courses as $c): ?>
                  <option value="<?= $c['id'] ?>" <?= $cF===(int)$c['id']?'selected':'' ?>><?= e($c['course_name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
              <button type="submit" class="btn btn-primary flex-fill"><i class="fa-solid fa-filter me-1"></i>Filter</button>
              <a href="<?= BASE_URL ?>students/view.php" class="btn btn-outline-secondary flex-fill">
                <i class="fa-solid fa-rotate-left me-1"></i>Reset
              </a>
            </div>
          </div>
        </form>
      </div>
    </div>

    <!-- Table -->
    <div class="card">
      <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
        <span><i class="fa-solid fa-users me-2 text-accent"></i>Students <span class="badge bg-primary ms-1"><?= $total ?></span></span>
        <span class="text-muted" style="font-size:.8rem">
          Showing <?= $total===0?0:$offset+1 ?>–<?= min($offset+$perPage,$total) ?> of <?= $total ?>
        </span>
      </div>
      <div class="card-body p-0">
        <?php if (empty($students)): ?>
          <div class="empty-state">
            <i class="fa-solid fa-users-slash"></i>
            <h5>No students found</h5>
            <p><?= ($search||$gF||$cF)
              ? '<a href="'.BASE_URL.'students/view.php">Clear filters</a>'
              : '<a href="'.BASE_URL.'students/add.php">Add your first student</a>' ?></p>
          </div>
        <?php else: ?>
          <div class="table-wrapper">
            <table class="table table-hover">
              <thead><tr>
                <th>#</th><th>Student</th>
                <th class="d-none d-md-table-cell">Student ID</th>
                <th class="d-none d-lg-table-cell">Phone</th>
                <th>Gender</th>
                <th class="d-none d-md-table-cell">Course</th>
                <th class="d-none d-lg-table-cell">Joined</th>
                <th class="text-center">Actions</th>
              </tr></thead>
              <tbody>
              <?php foreach($students as $i => $s): ?>
                <tr>
                  <td class="text-muted" style="font-size:.8rem"><?= $offset+$i+1 ?></td>
                  <td>
                    <div class="d-flex align-items-center gap-2">
                      <?php if($s['profile_image']!=='default.png' && file_exists(UPLOAD_DIR.$s['profile_image'])): ?>
                        <img src="<?= UPLOAD_URL.e($s['profile_image']) ?>" class="student-avatar" alt="">
                      <?php else: ?>
                        <div class="student-avatar-placeholder"><?= strtoupper(mb_substr($s['full_name'],0,1)) ?></div>
                      <?php endif; ?>
                      <div>
                        <div class="fw-600" style="font-size:.875rem"><?= e($s['full_name']) ?></div>
                        <div class="text-muted" style="font-size:.75rem"><?= e($s['email']) ?></div>
                      </div>
                    </div>
                  </td>
                  <td class="d-none d-md-table-cell"><code style="font-size:.78rem;color:#6366f1"><?= e($s['student_id']) ?></code></td>
                  <td class="d-none d-lg-table-cell" style="font-size:.85rem"><?= e($s['phone']?:'—') ?></td>
                  <td><span class="badge-gender badge-<?= strtolower(e($s['gender'])) ?>"><?= e($s['gender']) ?></span></td>
                  <td class="d-none d-md-table-cell" style="font-size:.82rem"><?= e($s['course_name']??'—') ?></td>
                  <td class="d-none d-lg-table-cell text-muted" style="font-size:.78rem">
                    <?= date('d M Y',strtotime($s['created_at'])) ?>
                  </td>
                  <td class="text-center">
                    <div class="d-flex justify-content-center gap-1">
                      <a href="<?= BASE_URL ?>students/edit.php?id=<?= $s['id'] ?>"
                         class="action-btn edit" data-bs-toggle="tooltip" title="Edit">
                        <i class="fa-solid fa-pen"></i>
                      </a>
                      <a href="<?= BASE_URL ?>students/delete.php?id=<?= $s['id'] ?>"
                         class="action-btn del btn-del-confirm"
                         data-name="<?= e($s['full_name']) ?>"
                         data-bs-toggle="tooltip" title="Delete">
                        <i class="fa-solid fa-trash"></i>
                      </a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
              </tbody>
            </table>
          </div>

          <?php if($pages>1): ?>
            <div class="d-flex justify-content-center py-3">
              <nav><ul class="pagination">
                <li class="page-item <?= $page<=1?'disabled':'' ?>">
                  <a class="page-link" href="<?= BASE_URL ?>students/view.php<?= bq(['page'=>$page-1]) ?>">
                    <i class="fa-solid fa-chevron-left"></i></a>
                </li>
                <?php for($p=max(1,$page-2);$p<=min($pages,$page+2);$p++): ?>
                  <li class="page-item <?= $p===$page?'active':'' ?>">
                    <a class="page-link" href="<?= BASE_URL ?>students/view.php<?= bq(['page'=>$p]) ?>"><?= $p ?></a>
                  </li>
                <?php endfor; ?>
                <li class="page-item <?= $page>=$pages?'disabled':'' ?>">
                  <a class="page-link" href="<?= BASE_URL ?>students/view.php<?= bq(['page'=>$page+1]) ?>">
                    <i class="fa-solid fa-chevron-right"></i></a>
                </li>
              </ul></nav>
            </div>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
