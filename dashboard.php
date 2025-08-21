<?php
session_start();
include 'db_portfolio.php';
if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD']==='POST') {
  if (isset($_POST['save_profile'])) {
    $designation = $_POST['designation'] ?? '';
    $education = $_POST['education'] ?? '';
    $about = $_POST['about'] ?? '';
    $skills_arr = $_POST['skills'] ?? [];
    $skills = implode(', ', array_filter(array_map('trim',$skills_arr)));
    $projects = $_POST['projects'] ?? '';
    $stmt = $conn_portfolio->prepare("UPDATE users SET designation=?, education=?, about=?, skills=?, projects=? WHERE id=?");
    $stmt->bind_param("sssssi",$designation,$education,$about,$skills,$projects,$id);
    $stmt->execute();
  }
  if (isset($_POST['template'])) {
    $tpl = $_POST['template'];
    $stmt = $conn_portfolio->prepare("UPDATE users SET template=? WHERE id=?");
    $stmt->bind_param("si",$tpl,$id);
    $stmt->execute();
    $_SESSION['template']=$tpl;
  }
  header('Location: dashboard.php'); exit;
}

$stmt = $conn_portfolio->prepare("SELECT username,email,designation,education,about,skills,projects,template,resume FROM users WHERE id=? LIMIT 1");
$stmt->bind_param("i",$id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

include 'header.php';
?>
<div class="row mb-3">
  <div class="col">
    <h3 class="fw-bold">Welcome, <?php echo htmlspecialchars($user['username']); ?> 👋</h3>
    <p class="text-muted">Edit your profile, upload resume, and choose your template.</p>
  </div>
  <div class="col-auto d-flex gap-2">
    <a class="btn btn-outline-secondary" target="_blank" href="preview.php"><i class="bi bi-eye"></i> Portfolio</a>
    <a class="btn btn-primary" target="_blank" href="resume.php"><i class="bi bi-file-earmark-pdf"></i> Resume</a>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="card shadow-sm card-hover">
      <div class="card-body">
        <h5 class="card-title mb-3"><i class="bi bi-person-lines-fill"></i> Profile</h5>
        <form method="post">
          <div class="mb-3"><label class="form-label">Designation</label><input class="form-control" name="designation" value="<?php echo htmlspecialchars($user['designation']); ?>"></div>
          <div class="mb-3"><label class="form-label">Education</label><input class="form-control" name="education" value="<?php echo htmlspecialchars($user['education']); ?>"></div>
          <div class="mb-3"><label class="form-label">About</label><textarea class="form-control" rows="3" name="about"><?php echo htmlspecialchars($user['about']); ?></textarea></div>
          <div class="mb-3">
            <label class="form-label">Skills</label>
            <div id="skills-wrapper">
              <?php
                $skills = array_filter(array_map('trim', explode(',', (string)$user['skills'])));
                if (!$skills) $skills = [''];
                foreach ($skills as $s) {
                  echo '<input type="text" name="skills[]" class="form-control mb-2" value="'.htmlspecialchars($s).'">';
                }
              ?>
            </div>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="addSkill()">+ Add Skill</button>
          </div>
          <div class="mb-3"><label class="form-label">Projects</label><textarea class="form-control" rows="4" name="projects"><?php echo htmlspecialchars($user['projects']); ?></textarea></div>
          <button class="btn btn-success" type="submit" name="save_profile">Save Profile</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="card shadow-sm card-hover mb-4">
      <div class="card-body">
        <h5 class="card-title mb-3"><i class="bi bi-brush"></i> Choose Template</h5>
        <form method="post" class="d-flex gap-2">
          <select name="template" class="form-select">
            <option value="template1" <?php if($user['template']=='template1') echo 'selected'; ?>>Template 1 (Light)</option>
            <option value="template2" <?php if($user['template']=='template2') echo 'selected'; ?>>Template 2 (Dark)</option>
            <option value="template3" <?php if($user['template']=='template3') echo 'selected'; ?>>Template 3 (Minimal)</option>
            <option value="template4" <?php if($user['template']=='template4') echo 'selected'; ?>>Template 4 (Gradient)</option>
            <option value="template5" <?php if($user['template']=='template5') echo 'selected'; ?>>Template 5 (Grid)</option>
          </select>
          <button class="btn btn-outline-primary" type="submit">Apply</button>
        </form>
      </div>
    </div>
    <div class="card shadow-sm card-hover">
      <div class="card-body">
        <h5 class="card-title mb-3"><i class="bi bi-filetype-pdf"></i> Resume (Upload PDF)</h5>
        <form action="upload_resume.php" method="post" enctype="multipart/form-data" class="d-flex gap-2 align-items-center">
          <input type="file" name="resume" accept="application/pdf" class="form-control" required>
          <button class="btn btn-primary" type="submit">Upload</button>
        </form>




        <?php if(!empty($user['resume'])): ?>
          <div class="mt-2 small">Current: <a href="<?php echo htmlspecialchars($user['resume']); ?>" target="_blank">View uploaded PDF</a></div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<script>
function addSkill(){
  const wrap = document.getElementById('skills-wrapper');
  const inp = document.createElement('input');
  inp.type='text'; inp.name='skills[]'; inp.className='form-control mb-2'; inp.placeholder='Enter another skill';
  wrap.appendChild(inp);
}
</script>
<?php include 'footer.php'; ?>
