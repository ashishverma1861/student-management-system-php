<?php
/**
 * Dashboard  —  dashboard.php
 */
require_once __DIR__ . '/includes/auth.php';
requireAuth();
$db = getDB();

$totalStudents = (int)$db->query('SELECT COUNT(*) FROM students')->fetchColumn();
$totalCourses  = (int)$db->query('SELECT COUNT(*) FROM courses')->fetchColumn();
$newMonth      = (int)$db->query("SELECT COUNT(*) FROM students WHERE MONTH(created_at)=MONTH(CURDATE()) AND YEAR(created_at)=YEAR(CURDATE())")->fetchColumn();
$maleCount     = (int)$db->query("SELECT COUNT(*) FROM students WHERE gender='Male'")->fetchColumn();
$femaleCount   = (int)$db->query("SELECT COUNT(*) FROM students WHERE gender='Female'")->fetchColumn();

$recentStudents = $db->query(
  "SELECT s.*,c.course_name FROM students s LEFT JOIN courses c ON s.course_id=c.id
   ORDER BY s.created_at DESC LIMIT 8")->fetchAll();

$courseDist = $db->query(
  "SELECT c.course_name,COUNT(s.id) AS total FROM courses c
   LEFT JOIN students s ON s.course_id=c.id GROUP BY c.id ORDER BY total DESC LIMIT 5")->fetchAll();

$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/header.php';
?>
<div class="app-wrapper">
<?php require_once __DIR__ . '/includes/sidebar.php'; ?>
<div class="main-content">

  <!-- Top Navbar -->
  <div class="top-navbar">
    <div class="navbar-left">
      <button class="sidebar-toggle-btn" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>
      <span class="page-title-bar">Dashboard</span>
    </div>
    <div class="navbar-right">
      <span class="nav-badge d-none d-sm-flex"><i class="fa-solid fa-clock"></i><?= date('l, d M Y') ?></span>
      <a href="<?= BASE_URL ?>logout.php" class="btn btn-sm btn-outline-danger" onclick="return confirm('Logout?')">
        <i class="fa-solid fa-right-from-bracket me-1"></i><span class="d-none d-sm-inline">Logout</span>
      </a>
    </div>
  </div>

  <div class="page-content">
    <?php $flash = getFlash(); if ($flash): ?>
      <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible alert-auto mb-3">
        <i class="fa-solid fa-circle-check me-1"></i><?= e($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <!-- Welcome Banner -->
    <div class="card mb-4" style="background:linear-gradient(135deg,#0f172a,#1e1b4b);border:none;color:#fff;overflow:hidden;position:relative">
      <div style="position:absolute;top:-40px;right:-40px;width:200px;height:200px;border-radius:50%;background:rgba(99,102,241,.15)"></div>
      <div class="card-body py-4">
        <div class="d-flex align-items-center gap-3">
          <div style="width:52px;height:52px;background:linear-gradient(135deg,#6366f1,#4f46e5);border-radius:12px;
               display:grid;place-items:center;font-size:1.4rem;box-shadow:0 8px 20px rgba(99,102,241,.4)">
            <i class="fa-solid fa-hand-wave"></i>
          </div>
          <div>
            <h4 style="font-family:'Outfit',sans-serif;font-weight:700;margin:0">Welcome back, <?= e(adminName()) ?>!</h4>
            <p style="margin:0;opacity:.65;font-size:.875rem">Here's your student records overview.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Stats Row -->
    <div class="row g-3 mb-4">
      <div class="col-6 col-lg-3">
        <div class="stat-card indigo card">
          <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
          <div class="stat-val" data-t="<?= $totalStudents ?>"><?= $totalStudents ?></div>
          <div class="stat-label">Total Students</div>
          <div class="stat-trend"><i class="fa-solid fa-arrow-trend-up me-1"></i>All time</div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stat-card emerald card">
          <div class="stat-icon"><i class="fa-solid fa-book-open"></i></div>
          <div class="stat-val" data-t="<?= $totalCourses ?>"><?= $totalCourses ?></div>
          <div class="stat-label">Total Courses</div>
          <div class="stat-trend"><i class="fa-solid fa-layer-group me-1"></i>Active programs</div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stat-card amber card">
          <div class="stat-icon"><i class="fa-solid fa-user-plus"></i></div>
          <div class="stat-val" data-t="<?= $newMonth ?>"><?= $newMonth ?></div>
          <div class="stat-label">New This Month</div>
          <div class="stat-trend"><i class="fa-solid fa-calendar me-1"></i><?= date('F Y') ?></div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stat-card cyan card">
          <div class="stat-icon"><i class="fa-solid fa-venus-mars"></i></div>
          <div class="stat-val" data-t="<?= $maleCount ?>"><?= $maleCount ?></div>
          <div class="stat-label">Male Students</div>
          <div class="stat-trend"><i class="fa-solid fa-venus me-1"></i><?= $femaleCount ?> Female</div>
        </div>
      </div>
    </div>

    <!-- Recent Students + Distribution -->
    <div class="row g-3">
      <div class="col-12 col-xl-8">
        <div class="card h-100">
          <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="fa-solid fa-clock-rotate-left me-2 text-accent"></i>Recent Students</span>
            <a href="<?= BASE_URL ?>students/view.php" class="btn btn-sm btn-outline-primary">
              View All <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
          </div>
          <div class="card-body p-0">
            <?php if (empty($recentStudents)): ?>
              <div class="empty-state">
                <i class="fa-solid fa-users-slash"></i>
                <h5>No students yet</h5>
                <p><a href="<?= BASE_URL ?>students/add.php">Add your first student</a></p>
              </div>
            <?php else: ?>
              <div class="table-wrapper">
                <table class="table table-hover">
                  <thead><tr>
                    <th>#</th><th>Student</th>
                    <th class="d-none d-md-table-cell">ID</th>
                    <th class="d-none d-sm-table-cell">Course</th>
                    <th>Gender</th>
                    <th>Edit</th>
                  </tr></thead>
                  <tbody>
                  <?php foreach ($recentStudents as $i => $s): ?>
                    <tr>
                      <td class="text-muted" style="font-size:.8rem"><?= $i+1 ?></td>
                      <td>
                        <div class="d-flex align-items-center gap-2">
                          <?php if ($s['profile_image'] !== 'default.png' && file_exists(UPLOAD_DIR.$s['profile_image'])): ?>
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
                      <td class="d-none d-sm-table-cell" style="font-size:.82rem"><?= e($s['course_name'] ?? '—') ?></td>
                      <td><span class="badge-gender badge-<?= strtolower(e($s['gender'])) ?>"><?= e($s['gender']) ?></span></td>
                      <td><a href="<?= BASE_URL ?>students/edit.php?id=<?= $s['id'] ?>" class="action-btn edit" title="Edit">
                        <i class="fa-solid fa-pen"></i></a></td>
                    </tr>
                  <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- Course Distribution -->
      <div class="col-12 col-xl-4">
        <div class="card h-100">
          <div class="card-header"><i class="fa-solid fa-chart-bar me-2 text-accent"></i>Course Distribution</div>
          <div class="card-body">
            <?php
            $bars=['#6366f1','#10b981','#f59e0b','#06b6d4','#ef4444'];
            $maxC = max(array_column($courseDist,'total') ?: [1]);
            foreach ($courseDist as $idx => $row):
              $pct = round(($row['total']/$maxC)*100);
              $col = $bars[$idx % count($bars)];
            ?>
              <div class="mb-3">
                <div class="d-flex justify-content-between mb-1">
                  <span style="font-size:.8rem;font-weight:500;max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                    <?= e($row['course_name']) ?></span>
                  <span style="font-size:.8rem;font-weight:700;color:<?= $col ?>"><?= $row['total'] ?></span>
                </div>
                <div style="height:8px;background:#f1f5f9;border-radius:99px;overflow:hidden">
                  <div style="height:100%;width:<?= $pct ?>%;background:<?= $col ?>;border-radius:99px;transition:width .8s ease"></div>
                </div>
              </div>
            <?php endforeach; ?>
            <hr style="border-color:var(--card-border)">
            <div class="d-flex justify-content-around text-center">
              <div>
                <div style="font-size:1.4rem;font-weight:800;color:#6366f1;font-family:'Outfit',sans-serif"><?= $maleCount ?></div>
                <div style="font-size:.75rem;color:var(--text-muted)"><i class="fa-solid fa-mars me-1" style="color:#6366f1"></i>Male</div>
              </div>
              <div style="width:1px;background:var(--card-border)"></div>
              <div>
                <div style="font-size:1.4rem;font-weight:800;color:#ec4899;font-family:'Outfit',sans-serif"><?= $femaleCount ?></div>
                <div style="font-size:.75rem;color:var(--text-muted)"><i class="fa-solid fa-venus me-1" style="color:#ec4899"></i>Female</div>
              </div>
              <div style="width:1px;background:var(--card-border)"></div>
              <div>
                <div style="font-size:1.4rem;font-weight:800;color:var(--text-secondary);font-family:'Outfit',sans-serif"><?= $totalStudents ?></div>
                <div style="font-size:.75rem;color:var(--text-muted)"><i class="fa-solid fa-users me-1"></i>Total</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div><!-- /row -->
  </div><!-- /page-content -->
</div><!-- /main-content -->
</div><!-- /app-wrapper -->
<?php require_once __DIR__ . '/includes/footer.php'; ?>
