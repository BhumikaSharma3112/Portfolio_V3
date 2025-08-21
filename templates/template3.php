<?php /* Template 3 - Minimal */ ?>
<?php include __DIR__ . '/../header.php'; ?>
<div class="row justify-content-center">
  <div class="col-lg-9">
    <div class="text-center mb-4">
      <h1 class="fw-bold"><?php echo htmlspecialchars($user['username']); ?></h1>
      <div class="text-muted"><?php echo htmlspecialchars($user['designation']); ?></div>
      <div class="small text-muted"><i class="bi bi-mortarboard"></i> <?php echo htmlspecialchars($user['education']); ?></div>
    </div>

    <div class="mt-2 justify-content-end d-flex gap-2">
             <a class="btn btn-primary" target="_blank" href="resume.php"><i class="bi bi-file-earmark-pdf"></i> Resume</a>
    </div>

<!-- About Me Section -->
<section class="py-5 bg-light" id="about">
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
      <div class="col-md-4">
        <div class="card shadow-sm card-hover h-100"><div class="card-body">
          <h5>Skills</h5>
          <div>
            <?php
              $tags = array_filter(array_map('trim', explode(',', (string)$user['skills'])));
              if ($tags) { foreach ($tags as $t) { echo '<span class="badge text-bg-secondary me-1 mb-1">'.htmlspecialchars($t).'</span>'; } }
              else { echo '<span class="text-muted">No skills yet.</span>'; }
            ?>
          </div>
        </div></div>
      </div>
      <div class="col-md-8">
        <div class="card shadow-sm card-hover h-100"><div class="card-body">
          <h5>Projects</h5>
          <div class="small">
            <?php
              $lines = array_filter(array_map('trim', preg_split('/\r?\n/', (string)$user['projects'])));
              if ($lines) { echo '<ul>'; foreach ($lines as $line) { echo '<li>'.htmlspecialchars($line).'</li>'; } echo '</ul>'; }
              else { echo '<span class="text-muted">No projects yet.</span>'; }
            ?>
          </div>
        </div></div>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../footer.php'; ?>
