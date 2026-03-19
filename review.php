<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

include "db.php";

/* =========================
   ADD REVIEW
========================= */
if(isset($_POST['add'])){

    $subject = trim($_POST['subject']);
    $hours = (int)$_POST['hours'];
    $seconds = $hours * 3600;

    if($hours <= 0){
        echo "<script>alert('Invalid hours value');</script>";
    } else {

        if(isset($_FILES['pdf']) && $_FILES['pdf']['error'] === 0){

            $fileName = $_FILES['pdf']['name'];
            $fileTmp = $_FILES['pdf']['tmp_name'];
            $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            if($fileType !== "pdf"){
                echo "<script>alert('Only PDF files allowed');</script>";
            } else {

                if(!is_dir("uploads")){
                    mkdir("uploads", 0777, true);
                }

                $newFileName = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "", $fileName);
                move_uploaded_file($fileTmp, "uploads/" . $newFileName);

                $stmt = $conn->prepare("INSERT INTO review_schedule 
                (subject, remaining_seconds, duration_hours, status, pdf_file)
                VALUES (?, ?, ?, 'stopped', ?)");

                $stmt->bind_param("siis", $subject, $seconds, $hours, $newFileName);
                $stmt->execute();

                header("Location: review.php");
                exit();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Review Schedule</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="main-header">
    <div class="header-left">
        <a href="index.php" class="logo-link">
        <h1 class="logo">📚 EduPro</h1>
    </div>

    <div class="header-center">
        <a href="review.php" class="nav-link nav-pill nav-review">Review</a>
        <a href="class.php" class="nav-link nav-pill nav-classes active">Classes</a>
    </div>

    <div class="header-right">
        <span class="welcome">
            Hi, <?php echo htmlspecialchars($_SESSION['username']); ?>
        </span>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</header>

<div class="container review-container">

    <!-- ADD REVIEW CARD -->
    <div class="card fade-in review-card add-review-card">
        <h2 class="section-title">➕ Add Review</h2>

        <form method="POST" enctype="multipart/form-data" class="review-form modern-form improved-form">

            <div class="input-group">
                <label>Subject</label>
                <input type="text" name="subject" placeholder="Enter subject" required>
            </div>

            <div class="input-group">
                <label>Timer (Hours)</label>
                <input type="number" name="hours" placeholder="e.g. 2" min="1" required>
            </div>

            <div class="input-group file-group">
                <label>Upload PDF</label>
                <input type="file" name="pdf" accept="application/pdf" required>
            </div>

            <div class="input-group btn-group">
                <button type="submit" name="add" class="add-btn">
                    Add Review
                </button>
            </div>

        </form>
    </div>

    <!-- REVIEW TABLE (UNCHANGED) -->
    <div class="card fade-in review-card table-card">
        <h2 class="section-title">📚 Your Reviews</h2>

        <div class="table-wrapper">
            <table class="modern-table">
                <tr>
                    <th>Subject</th>
                    <th>Timer</th>
                    <th>PDF</th>
                    <th>Actions</th>
                </tr>

                <?php
                $result = $conn->query("SELECT * FROM review_schedule ORDER BY id DESC");

                while($row = $result->fetch_assoc()){
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['subject']); ?></td>

                    <td class="timer" 
                        data-id="<?php echo $row['id']; ?>"
                        data-seconds="<?php echo $row['remaining_seconds']; ?>"
                        data-status="<?php echo $row['status']; ?>">
                    </td>

                    <td>
                        <a class="pdf-link"
                           href="uploads/<?php echo $row['pdf_file']; ?>" 
                           target="_blank">
                           View PDF
                        </a>
                    </td>

                    <td class="action-buttons">
                        <button onclick="startTimer(<?php echo $row['id']; ?>)">Start</button>
                        <button onclick="stopTimer(<?php echo $row['id']; ?>)">Stop</button>
                        <button onclick="resetTimer(<?php echo $row['id']; ?>)">Reset</button>
                        <a class="delete-btn" 
                           onclick="return confirm('Delete this review?')"
                           href="delete_review.php?id=<?php echo $row['id']; ?>">
                           Delete
                        </a>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>

</div>

<div id="logoutModal" class="logout-modal-overlay">
    <div class="logout-modal">
        <button type="button" class="logout-modal-close" id="closeLogoutModal">&times;</button>

        <div class="logout-modal-icon">🔒</div>
        <h3>Confirm Logout</h3>
        <p>Are you sure you want to logout from your account?</p>

        <div class="logout-modal-actions">
            <button type="button" class="logout-cancel-btn" id="cancelLogoutBtn">Cancel</button>
            <button type="button" class="logout-confirm-btn" id="confirmLogoutBtn">Yes, Logout</button>
        </div>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>