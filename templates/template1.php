<?php /* Template 1 - Light */ ?>
<?php include __DIR__ . '/../header.php'; ?>
<div class="row justify-content-center">
  <div class="col-lg-10">
    <div class="card shadow-sm card-hover">
      <div class="card-body p-4">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between">
          <div>
            <h2 class="mb-0"><?php echo htmlspecialchars($user['username']); ?></h2>
            <div class="text-muted"><?php echo htmlspecialchars($user['designation']); ?></div>
            <div class="small text-muted mt-1"><i class="bi bi-mortarboard"></i> <?php echo htmlspecialchars($user['education']); ?></div>
          </div>
          <div class="mt-3 mt-md-0 d-flex gap-2">
             <a class="btn btn-primary" target="_blank" href="resume.php"><i class="bi bi-file-earmark-pdf"></i> Resume</a>
          </div>
        </div>

<section id="about" class="mt-4">
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body">
            <h4 class="mb-3">
                <i class="bi bi-person-lines-fill me-2"></i> About Me
            </h4>
            <p class="text-muted mb-0 fs-6">
                <?php echo !empty($user['about']) ? nl2br(htmlspecialchars($user['about'])) : "No about information provided yet."; ?>
            </p>
        </div>
    </div>
</section>

        
        <hr>
        <div class="row g-3">
          <div class="col-md-6">
            <div class="p-3 bg-light rounded h-100">
              <h5><i class="bi bi-tools"></i> Skills</h5>
              <div>
                <?php
                  $tags = array_filter(array_map('trim', explode(',', (string)$user['skills'])));
                  if ($tags) { foreach ($tags as $t) { echo '<span class="badge text-bg-primary me-1 mb-1">'.htmlspecialchars($t).'</span>'; } }
                  else { echo '<span class="text-muted">No skills added yet.</span>'; }
                ?>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="p-3 bg-light rounded h-100">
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
    </div>
  </div>
</div>
<?php include __DIR__ . '/../footer.php'; ?>
