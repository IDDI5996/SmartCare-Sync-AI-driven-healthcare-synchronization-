<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css">
    <title>AI Session Recommendations</title>
    <style>
        .dashbord-tables{
            animation: transitionIn-Y-over 0.5s;
        }
        .filter-container{
            animation: transitionIn-Y-bottom 0.5s;
        }
        .sub-table{
            animation: transitionIn-Y-bottom 0.5s;
        }
        .doctor-header{
            background-image: url(../img/b8.jpg);
            color: rgba(0, 0, 0, 0.87);
            background-size: 100%;
            background-repeat: no-repeat;
            padding: 20px;
            padding-left: 35px;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    
<?php if (isset($_GET['approved']) && $_GET['approved'] == 1 && isset($_GET['doctor_name'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: 'Recommendation for Dr. <?= htmlspecialchars($_GET['doctor_name']) ?> approved successfully.',
                confirmButtonText: 'OK',
                timer: 5000,
                timerProgressBar: true
            });
        });
    </script>
<?php endif; ?>

    
<?php
session_start();

if (isset($_SESSION["user"])) {
    if (($_SESSION["user"]) == "" or $_SESSION['usertype'] != 'a') {
        header("location: ../login.php");
    }
} else {
    header("location: ../login.php");
}

// Import database
include("../connection.php");

// Get pending recommendations that are not outdated
$result = $database->query("SELECT * FROM ai_session_recommendations 
                            WHERE status='pending' 
                            AND session_date >= CURDATE()
                            ORDER BY session_date ASC");

// Fetch all results
$pending = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $pending[] = $row;
    }
}
?>

<div class="container">
    <div class="menu">
        <table class="menu-container" border="0">
            <tr>
                <td style="padding:10px" colspan="2">
                    <table border="0" class="profile-container">
                        <tr>
                            <td width="30%" style="padding-left:20px">
                                <img src="../img/user.png" alt="" width="100%" style="border-radius:50%">
                            </td>
                            <td style="padding:0px;margin:0px;">
                                <p class="profile-title">Administrator</p>
                                <p class="profile-subtitle">admin@edoc.com</p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <a href="../logout.php"><input type="button" value="Log out" class="logout-btn btn-primary-soft btn"></a>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-dashbord">
                    <a href="../admin/index.php" class="non-style-link-menu">
                        <div><p class="menu-text">Dashboard</p></div>
                    </a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-doctor">
                    <a href="../admin/doctors.php" class="non-style-link-menu">
                        <div><p class="menu-text">Doctors</p></div>
                    </a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-schedule">
                    <a href="../admin/schedule.php" class="non-style-link-menu">
                        <div><p class="menu-text">Schedule</p></div>
                    </a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-schedule menu-active menu-icon-schedule-active">
                    <a href="../AI_Session_Creator/admin_dashboard.php" class="non-style-link-menu non-style-link-menu-active">
                        <div><p class="menu-text">AI Schedule Recommendations</p></div>
                    </a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-appoinment">
                    <a href="../admin/appointment.php" class="non-style-link-menu">
                        <div><p class="menu-text">Appointment</p></div>
                    </a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-patient">
                    <a href="../admin/patient.php" class="non-style-link-menu">
                        <div><p class="menu-text">Patients</p></div>
                    </a>
                </td>
            </tr>
        </table>
    </div>
    
    <div class="dash-body" style="margin-top: 15px">
        <table border="0" width="100%" style="border-spacing: 0;margin:0;padding:0;">
            <tr>
                <td colspan="2" class="doctor-header">
                    <p class="heading-main12" style="margin-left: 45px;font-size:25px;color:rgb(49, 49, 49)">
                        AI-Generated Session Recommendations
                    </p>
                    <p class="heading-sub12" style="margin-left: 45px;margin-top:5px;font-size:17px;color:rgb(49, 49, 49)">
                        Review and approve system-generated session suggestions
                    </p>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <center>
                        <div class="abc scroll" style="height: 550px;margin-top:20px;">
                            <table width="93%" class="sub-table scrolldown" border="0">
                                <thead>
                                    <tr>
                                        <th class="table-headin">Doctor</th>
                                        <th class="table-headin">Date</th>
                                        <th class="table-headin">Time</th>
                                        <th class="table-headin">Predicted Demand</th>
                                        <th class="table-headin">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($pending)): ?>
                                        <tr>
                                            <td colspan="5">
                                                <br><br><br><br>
                                                <center>
                                                    <img src="../img/notfound.svg" width="25%">
                                                    <br>
                                                    <p class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49)">
                                                        No pending recommendations at this time
                                                    </p>
                                                    <p class="heading-sub12" style="margin-left: 45px;font-size:15px;color:rgb(49, 49, 49)">
                                                        The system will generate new recommendations when needed
                                                    </p>
                                                    <br><br><br><br>
                                                </center>
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($pending as $rec): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($rec['doctor_name']) ?></td>
                                                <td><?= htmlspecialchars($rec['session_date']) ?></td>
                                                <td><?= substr($rec['session_time'], 0, 5) ?></td>
                                                <td style="text-align: center;">
                                                    <div class="dashboard-items" style="padding:8px;width:fit-content;margin:0 auto;">
                                                        <?= htmlspecialchars($rec['predicted_demand']) ?>
                                                    </div>
                                                </td>
                                                <td>
                                                    <a href="approve.php?id=<?= $rec['id'] ?>" class="non-style-link">
                                                        <button class="btn-primary-soft btn button-icon btn-view" style="padding-left: 40px;padding-top: 12px;padding-bottom: 12px;margin-top: 10px;">
                                                            Approve
                                                        </button>
                                                    </a>
                                                    <a href="reject.php?id=<?= $rec['id'] ?>" class="non-style-link">
                                                        <button class="btn-primary btn button-icon btn-delete" style="padding-left: 40px;padding-top: 12px;padding-bottom: 12px;margin-top: 10px;">
                                                            Reject
                                                        </button>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </center>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <center>
                        <a href="schedule.php" class="non-style-link">
                            <button class="btn-primary btn" style="width:30%;margin-top:20px;">
                                Back to Schedule Management
                            </button>
                        </a>
                    </center>
                </td>
            </tr>
        </table>
    </div>
</div>
</body>
</html>
