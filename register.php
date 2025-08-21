<?php
include 'db_portfolio.php';
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $username = trim($_POST['username'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  $designation = trim($_POST['designation'] ?? '');
  $education = trim($_POST['education'] ?? '');
  $about = trim($_POST['about'] ?? '');
  $skills_arr = $_POST['skills'] ?? [];
  $skills = implode(', ', array_filter(array_map('trim', $skills_arr)));
  $projects = trim($_POST['projects'] ?? '');
  $template = $_POST['template'] ?? 'template1';
  if (!$username || !$email || !$password) {
    $error = 'Please fill all required fields.';
  } else {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (username,email,password,designation,education,about,skills,projects,template) VALUES (?,?,?,?,?,?,?,?,?)";
    $stmt = $conn_portfolio->prepare($sql);
    $stmt->bind_param("sssssssss",$username,$email,$hash,$designation,$education,$about,$skills,$projects,$template);
    if ($stmt->execute()) { header('Location: login.php'); exit; }
    else { $error = 'Error: '.$stmt->error; }
  }
}
include 'header.php';
?>
<div class="row justify-content-center">
  <div class="col-lg-9">
    <div class="card shadow-sm card-hover">
      <div class="card-body p-4">
        <h3 class="mb-3 text-center">Create your account</h3>
        <?php if($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
        <form method="post">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Name *</label>
              <input class="form-control" name="username" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Email *</label>
              <input class="form-control" type="email" name="email" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Password *</label>
              <input class="form-control" type="password" name="password" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Designation</label>
              <input class="form-control" name="designation" placeholder="e.g. Frontend Developer">
            </div>
            <div class="col-md-12">
              <label class="form-label">Education</label>
              <input class="form-control" name="education" placeholder="e.g. B.Tech CSE, 2024">
            </div>
            <div class="col-12">
              <label class="form-label">About</label>
              <textarea class="form-control" rows="3" name="about" placeholder="Short intro about you"></textarea>
            </div>
            <div class="col-12">
              <label class="form-label">Skills (Add one by one)</label>
              <div id="skills-wrapper">
                <input type="text" name="skills[]" class="form-control mb-2" placeholder="Enter a skill">
              </div>
              <button type="button" class="btn btn-sm btn-outline-primary" onclick="addSkill()">+ Add Skill</button>
            </div>
            <div class="col-12">
              <label class="form-label">Projects</label>
              <textarea class="form-control" rows="3" name="projects" placeholder="Write each project on new line"></textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label">Choose Template</label>
              <select class="form-select" name="template">
                <option value="template1">Template 1 (Light)</option>
                <option value="template2">Template 2 (Dark)</option>
                <option value="template3">Template 3 (Minimal)</option>
                <option value="template4">Template 4 (Gradient)</option>
                <option value="template5">Template 5 (Grid)</option>
              </select>
            </div>
          </div>
          <button class="btn btn-success w-100 mt-3" type="submit">Register</button>
        </form>
      </div>
    </div>
  </div>
</div>
<script>
function addSkill(){
  const wrap = document.getElementById('skills-wrapper');
  const inp = document.createElement('input');
  inp.type = 'text'; inp.name='skills[]'; inp.className='form-control mb-2'; inp.placeholder='Enter another skill';
  wrap.appendChild(inp);
}
</script>
<?php include 'footer.php'; ?>
