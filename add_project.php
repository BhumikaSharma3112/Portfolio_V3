<?php
session_start();
include 'db_portfolio.php'; // DB connection

// agar user login nahi hai
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $user_id = $_SESSION['user_id'];
    $project_name = $_POST['project_name'];
    $project_description = $_POST['project_description'];
    $project_link = $_POST['project_link'];

    $sql = "INSERT INTO projects (user_id, project_name, project_description, project_link) 
            VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isss", $user_id, $project_name, $project_description, $project_link);

    if($stmt->execute()){
        header("Location: dashboard.php?msg=Project Added");
        exit();
    } else {
        echo "❌ Error: " . $conn->error;
    }
}
?>

<!-- HTML Form -->
<h2>Add New Project</h2>
<form method="POST" action="">
    <input type="text" name="project_name" placeholder="Project Name" required><br><br>
    <textarea name="project_description" placeholder="Project Description"></textarea><br><br>
    <input type="url" name="project_link" placeholder="Project Link (optional)"><br><br>
    <button type="submit">Add Project</button>
</form>
