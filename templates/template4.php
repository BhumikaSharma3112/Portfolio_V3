<?php
if (!isset($user)) { echo "User data not found."; exit; }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($user['username']); ?> - Portfolio</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { font-family: 'Poppins', sans-serif; }
    .hero {
      background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
      color: white;
      padding: 120px 0;
      text-align: center;
    }
    .typed-text {
      font-size: 1.2rem;
      color: #f8f9fa;
      border-right: 2px solid #fff;
      white-space: nowrap;
      overflow: hidden;
    }
    .skill-bar {
      background: #e9ecef;
      border-radius: 50px;
      overflow: hidden;
    }
    .skill-progress {
      height: 18px;
      text-align: right;
      padding-right: 10px;
      color: white;
      font-size: 0.8rem;
      border-radius: 50px;
    }
    footer {
      background: #2c5364;
      color: #fff;
      padding: 20px 0;
      text-align: center;
    }
  </style>
</head>
<body>

<!-- Hero Section -->
<section class="hero">
  <div class="container">
    <h1 class="display-4 fw-bold"><?php echo htmlspecialchars($user['username']); ?></h1>
    <h3 id="typing-text" class="typed-text"></h3>
    <p class="mt-3"><?php echo htmlspecialchars($user['email']); ?></p>
    <?php if (!empty($user['resume'])): ?>
      <a href="uploads/<?php echo htmlspecialchars($user['resume']); ?>" class="btn btn-warning mt-3" download>Download Resume</a>
    <?php endif; ?>
  </div>
</section>

<!-- About Me -->
<section class="py-5" id="about">
  <div class="container">
    <h2 class="text-center text-primary mb-4">About Me</h2>
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card shadow border-0">
          <div class="card-body">
            <p class="lead"><?php echo nl2br(htmlspecialchars($user['about'])); ?></p>
            <ul class="list-unstyled mt-3">
              <li><strong>Designation:</strong> <?php echo htmlspecialchars($user['designation']); ?></li>
              <li><strong>Education:</strong> <?php echo htmlspecialchars($user['education']); ?></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Skills -->
<section class="py-5 bg-light" id="skills">
  <div class="container">
    <h2 class="text-center text-success mb-4">Skills</h2>
    <div class="row">
      <?php
      $skills = array_filter(array_map('trim', explode(',', $user['skills'])));
      foreach ($skills as $skill) {
        $percent = rand(60,95); // Fake progress percentage
        echo "
        <div class='col-md-6 mb-3'>
          <h6 class='mb-1'>{$skill}</h6>
          <div class='skill-bar'>
            <div class='skill-progress bg-success' style='width: {$percent}%'>{$percent}%</div>
          </div>
        </div>";
      }
      ?>
    </div>
  </div>
</section>

<!-- Projects -->
<section class="py-5" id="projects">
  <div class="container">
    <h2 class="text-center text-warning mb-4">Projects</h2>
    <div class="row">
      <?php
      $projects = array_filter(array_map('trim', explode(',', $user['projects'])));
      foreach ($projects as $proj) {
        echo "
        <div class='col-md-4 mb-3'>
          <div class='card shadow-sm h-100'>
            <div class='card-body'>
              <h5 class='card-title text-primary'>{$proj}</h5>
              <p class='card-text'>Description of {$proj} goes here...</p>
            </div>
          </div>
        </div>";
      }
      ?>
    </div>
  </div>
</section>

<!-- Footer -->
<footer>
  <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($user['username']); ?> | Contact: <?php echo htmlspecialchars($user['email']); ?></p>
</footer>

<script>
// Typing Effect for Designation
const text = "<?php echo htmlspecialchars($user['designation']); ?>";
let i = 0;
function typing() {
  if (i < text.length) {
    document.getElementById("typing-text").innerHTML += text.charAt(i);
    i++;
    setTimeout(typing, 100);
  }
}
typing();
</script>

</body>
</html>
