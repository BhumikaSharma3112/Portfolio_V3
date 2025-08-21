<?php /* Template 2 - Dark */ ?>
<!doctype html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo htmlspecialchars($user['username']); ?> - Portfolio</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head><body class="bg-dark text-white">
<div class="container py-5">
  <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-3">
    <div>
      <h2 class="mb-0 text-white"><?php echo htmlspecialchars($user['username']); ?></h2>
      <div class="text-secondary"><?php echo htmlspecialchars($user['designation']); ?></div>
      <div class="small text-secondary mt-1"><i class="bi bi-mortarboard"></i> <?php echo htmlspecialchars($user['education']); ?></div>
    </div>
    <div class="mt-3 mt-md-0 d-flex gap-2">
             <a class="btn btn-primary" target="_blank" href="resume.php"><i class="bi bi-file-earmark-pdf"></i> Resume</a>
    </div>
  </div>

<!-- About Me Section -->
<section class="py-5 bg-dark text-light" id="about">
  <div class="container">
    <div class="row align-items-center">
      <!-- <div class="col-md-4 text-center">
        <img src="https://via.placeholder.com/200" class="rounded-circle img-fluid shadow" alt="Profile Picture">
      </div> -->
      <div class="col-md-12">
        <h2 class="fw-bold text-primary">About Me</h2>
        <p class="lead">
          <?php echo !empty($user['about']) ? nl2br(htmlspecialchars($user['about'])) : "No details provided."; ?>
        </p>
        <!-- <ul class="list-unstyled mt-3">
          <li><strong>Name:</strong> <?php echo htmlspecialchars($user['username']); ?></li>
          <li><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></li>
          <li><strong>Designation:</strong> <?php echo htmlspecialchars($user['designation']); ?></li>
          <li><strong>Education:</strong> <?php echo htmlspecialchars($user['education']); ?></li>
        </ul> -->
      </div>
    </div>
  </div>
</section>



  <div class="row g-3">
    <div class="col-md-6">
      <div class="p-3 rounded bg-secondary bg-opacity-25 h-100">
        <h5><i class="bi bi-tools"></i> Skills</h5>
        <div>
          <?php
            $tags = array_filter(array_map('trim', explode(',', (string)$user['skills'])));
            if ($tags) { foreach ($tags as $t) { echo '<span class="badge bg-primary me-1 mb-1">'.htmlspecialchars($t).'</span>'; } }
            else { echo '<span class="text-muted">No skills added yet.</span>'; }
          ?>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="p-3 rounded bg-secondary bg-opacity-25 h-100">
        <h5><i class="bi bi-briefcase"></i> Projects</h5>
        <div class="small">
          <?php
            $lines = array_filter(array_map('trim', preg_split('/\r?\n/', (string)$user['projects'])));
            if ($lines) { echo '<ul class="mb-0">'; foreach ($lines as $line) { echo '<li>'.htmlspecialchars($line).'</li>'; } echo '</ul>'; }
            else { echo '<span class="text-muted">No projects yet.</span>'; }
          ?>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
