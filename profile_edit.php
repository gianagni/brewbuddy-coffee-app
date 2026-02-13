<?php
session_start();
include 'config/database.php';
if (!isset($_SESSION['user_id'])) { header("Location: auth/login.php"); exit(); }

$user_id = $_SESSION['user_id'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile - BrewBuddy</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="mobile-container" style="background: white;">
        
        <div style="padding: 20px; display: flex; align-items: center; gap: 15px; border-bottom: 1px solid #f5f5f5;">
            <a href="profile.php" style="color: #333; font-size: 20px;"><i class="fas fa-arrow-left"></i></a>
            <h3 style="font-size: 18px; font-weight: 700; color: #3E2723; margin:0;">Edit Profile</h3>
        </div>

        <form action="actions/update_profile.php" method="POST" style="padding: 20px;">
            
            <div style="text-align: center; margin: 30px 0;">
                <img src="https://ui-avatars.com/api/?name=<?= $user['name']; ?>&background=6F4E37&color=fff&size=120" style="border-radius: 50%;">
            </div>

            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" value="<?= $user['name']; ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" value="<?= $user['email']; ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-control" value="<?= isset($user['phone']) ? $user['phone'] : ''; ?>" placeholder="0812xxxx">
            </div>

            <div class="form-group">
                <label class="form-label">New Password</label>
                <input type="password" name="password" class="form-control" placeholder="Isi jika ingin ganti password">
            </div>

            <button type="submit" name="update_profile" class="btn-primary" style="margin-top: 30px;">Save Changes</button>
        </form>
    </div>
</body>
</html>