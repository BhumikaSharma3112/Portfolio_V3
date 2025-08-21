<?php
session_start();
include 'db_portfolio.php';
if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$id = $_SESSION['user_id'];
$stmt = $conn_portfolio->prepare("SELECT username,email,designation,education,about,skills,projects,resume FROM users WHERE id=? LIMIT 1");
$stmt->bind_param("i",$id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlspecialchars($user['username']); ?> - Resume</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root{ --blue:#0d6efd; --gray:#6c757d; --light:#f8f9fa; }
    @media print {.no-print{ display: none !important; }}
    body{ background:#e9ecef; }
    .resume{ max-width:900px; margin:32px auto; background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 16px 40px rgba(0,0,0,.12); }
    .resume-header{ background:linear-gradient(135deg, #0d6efd, #415a77); color:#fff; padding:28px 32px; }
    .resume-header h1{ margin:0; font-size:2rem; }
    .resume-header .sub{ opacity:.95; }
    .resume-body{ padding:28px 32px; }
    .section-title{ color:#415a77; font-weight:600; border-bottom:2px solid #e9ecef; padding-bottom:6px; margin-bottom:12px; }
    .badge-skill{ background:#e7f1ff; color:#0d6efd; margin:0 6px 6px 0; }
    .project-list li{ margin-bottom:6px; }
  </style>
</head>
<body>
<div class="container no-print mt-3 d-flex justify-content-between">
  <div>
    <a href="dashboard.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a>
    <button class="btn btn-primary ms-2" onclick="window.print()"><i class="bi bi-download"></i> Download PDF</button>
  </div>
  <?php if(!empty($user['resume'])): ?>
    <a class="btn btn-success" href="<?php echo htmlspecialchars($user['resume']); ?>" target="_blank"><i class="bi bi-file-earmark-pdf"></i> Download Uploaded PDF</a>
  <?php endif; ?>
</div>

<div class="resume">
  <div class="resume-header">
    <h1><?php echo htmlspecialchars($user['username']); ?></h1>
    <div class="sub"><?php echo htmlspecialchars($user['designation']); ?></div>
    <div class="small"><?php echo htmlspecialchars($user['email']); ?> · <?php echo htmlspecialchars($user['education']); ?></div>
  </div>
  <div class="resume-body">
    <div class="mb-3">
      <div class="section-title">About</div>
      <div><?php echo nl2br(htmlspecialchars($user['about'])); ?></div>
    </div>
    <div class="mb-3">
      <div class="section-title">Skills</div>
      <div>
        <?php
          $tags = array_filter(array_map('trim', explode(',', (string)$user['skills'])));
          if ($tags) { foreach($tags as $t){ echo '<span class="badge badge-skill">'.htmlspecialchars($t).'</span>'; } }
          else { echo '<span class="text-muted">No skills added.</span>'; }
        ?>
      </div>
    </div>
    <div class="mb-3">
      <div class="section-title">Projects</div>
      <ul class="project-list">
        <?php
          $lines = array_filter(array_map('trim', preg_split('/\r?\n/', (string)$user['projects'])));
          if ($lines) { foreach($lines as $line){ echo '<li>'.htmlspecialchars($line).'</li>'; } }
          else { echo '<li class="text-muted">No projects yet.</li>'; }
        ?>
      </ul>
    </div>
  </div>
</div>
</body>
</html>
