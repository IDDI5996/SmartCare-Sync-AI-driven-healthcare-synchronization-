<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/animations.css">  
    <link rel="stylesheet" href="../../css/main.css">  
    <link rel="stylesheet" href="../../css/admin.css">
    <title>Heart Disease Risk Prediction</title>
    <style>
        .prediction-form {
            animation: transitionIn-Y-over 0.5s;
        }
        .form-container {
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            margin: 20px auto;
            width: 90%;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        .form-header {
            background-image: url(../img/b3.jpg);
            color: rgba(0, 0, 0, 0.87);
            background-size: cover;
            background-repeat: no-repeat;
            padding: 20px;
            padding-left: 35px;
            margin-bottom: 20px;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <?php
    session_start();

    if(isset($_SESSION["user"])){
        if(($_SESSION["user"])=="" or $_SESSION['usertype']!='p'){
            header("location: ../../login.php");
        }else{
            $useremail=$_SESSION["user"];
        }
    }else{
        header("location: ../../login.php");
    }

    include("../../connection.php");

    $sqlmain= "select * from patient where pemail=?";
    $stmt = $database->prepare($sqlmain);
    $stmt->bind_param("s",$useremail);
    $stmt->execute();
    $userrow = $stmt->get_result();
    $userfetch=$userrow->fetch_assoc();

    $userid= $userfetch["pid"];
    $username=$userfetch["pname"];
    ?>
    
    <div class="container">
        <div class="menu">
            <table class="menu-container" border="0">
                <tr>
                    <td style="padding:10px" colspan="2">
                        <table border="0" class="profile-container">
                            <tr>
                                <td width="30%" style="padding-left:20px" >
                                    <img src="../../img/user.png" alt="" width="100%" style="border-radius:50%">
                                </td>
                                <td style="padding:0px;margin:0px;">
                                    <p class="profile-title"><?php echo substr($username,0,13)  ?>..</p>
                                    <p class="profile-subtitle"><?php echo substr($useremail,0,22)  ?></p>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <a href="../../logout.php" ><input type="button" value="Log out" class="logout-btn btn-primary-soft btn"></a>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-home">
                        <a href="../../patient/index.php" class="non-style-link-menu"><div><p class="menu-text">Home</p></a></div></a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-doctor">
                        <a href="../../patient/doctors.php" class="non-style-link-menu"><div><p class="menu-text">All Doctors</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-session">
                        <a href="../../patient/schedule.php" class="non-style-link-menu"><div><p class="menu-text">Scheduled Sessions</p></div></a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-appoinment">
                        <a href="../../patient/appointment.php" class="non-style-link-menu"><div><p class="menu-text">My Bookings</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-appoinment menu-active menu-icon-appoinment-active">
                        <a href="index.php" class="non-style-link-menu non-style-link-menu-active"><div><p class="menu-text">Heart Disease Risk Prediction</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-settings">
                        <a href="../../patient/settings.php" class="non-style-link-menu"><div><p class="menu-text">Settings</p></a></div>
                    </td>
                </tr>
            </table>
        </div>
        
        <div class="dash-body" style="margin-top: 15px">
            <table border="0" width="100%" style="border-spacing: 0;margin:0;padding:0;">
                <tr>
                    <td colspan="1" class="nav-bar">
                        <p style="font-size: 23px;padding-left:12px;font-weight: 600;margin-left:20px;">Heart Disease Risk Prediction</p>
                    </td>
                    <td width="25%"></td>
                    <td width="15%">
                        <p style="font-size: 14px;color: rgb(119, 119, 119);padding: 0;margin: 0;text-align: right;">
                            Today's Date
                        </p>
                        <p class="heading-sub12" style="padding: 0;margin: 0;">
                            <?php 
                            date_default_timezone_set('Asia/Kolkata');
                            echo date('Y-m-d');
                            ?>
                        </p>
                    </td>
                    <td width="10%">
                        <button class="btn-label" style="display: flex;justify-content: center;align-items: center;">
                            <img src="../../img/calendar.svg" width="100%">
                        </button>
                    </td>
                </tr>
                
                <tr>
                    <td colspan="4">
                        <div class="form-container prediction-form">
                            <div class="form-header">
                                <p class="heading-main12" style="margin-left: 45px;font-size:25px;color:rgb(49, 49, 49)">Heart Disease Risk Assessment</p>
                                <p class="heading-sub12" style="margin-left: 45px;margin-top:5px;font-size:17px;color:rgb(49, 49, 49)">
                                    Fill in your health details to assess your risk of heart disease
                                </p>
                            </div>
                            
                            <form action="predict.php" method="POST" class="form-grid">
                                <?php
                                // Match the exact order expected by the model
                                $fields = [
                                    "male" => "Are you male?",
                                    "age" => "Age",
                                    "cigsPerDay" => "Cigarettes per Day",
                                    "BPMeds" => "On Blood Pressure Meds?",
                                    "prevalentHyp" => "Are you hypertensive?",
                                    "diabetes" => "Do you have diabetes?",
                                    "totChol" => "Total Cholesterol (mg/dL)",
                                    "sysBP" => "Systolic BP (mmHg)",
                                    "diaBP" => "Diastolic BP (mmHg)",
                                    "glucose" => "Glucose Level (mg/dL)"
                                ];

                                foreach ($fields as $name => $label) {
                                    echo '<div class="search-items" style="padding:15px;">';
                                    echo '<label class="h3-search">'.$label.'</label>';
                                    
                                    if (in_array($name, ["male", "BPMeds", "prevalentHyp", "diabetes"])) {
                                        echo '<select name="'.$name.'" required class="input-text" style="width:100%;margin-top:10px;">';
                                        echo '<option value="">Select...</option>';
                                        echo '<option value="1">Yes</option>';
                                        echo '<option value="0">No</option>';
                                        echo '</select>';
                                    } else {
                                        echo '<input type="number" step="0.01" name="'.$name.'" required class="input-text" style="width:100%;margin-top:10px;">';
                                    }
                                    
                                    echo '</div>';
                                }
                                ?>
                                
                                <div class="search-items" style="grid-column: span 2; text-align: center; padding:20px;">
                                    <button type="submit" class="login-btn btn-primary btn" style="width:50%;padding:15px;">
                                        Assess My Risk
                                    </button>
                                </div>
                            </form>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>