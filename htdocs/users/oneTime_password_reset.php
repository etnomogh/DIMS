<?php 
if (session_id() == '') {
    session_start();
}

include("../includes/db_lib.php");
require_once("../includes/user_lib.php");

$message = "";
$message_type = "";

// 1. GENERATE OTP
if (isset($_POST['action']) && $_POST['action'] === 'generate_otp') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';

    if (!empty($username)) {
        // Generate a random 6-digit OTP
        $otp = sprintf("%06d", mt_rand(1, 999999));
        
        // Store OTP in session with a 10-minute expiry (600 seconds)
        $_SESSION['otp_code'] = $otp;
        $_SESSION['otp_username'] = $username;
        $_SESSION['otp_expiry'] = time() + 600;

        // Displayed on screen for local BLIS environment
        $message = "Your One-Time Password (OTP) is: <strong>$otp</strong> (Valid for 10 minutes)";
        $message_type = "info";
    } else {
        $message = "Please enter a valid username.";
        $message_type = "error";
    }
}

// 2. VERIFY OTP
if (isset($_POST['action']) && $_POST['action'] === 'verify_otp') {
    $entered_otp = isset($_POST['otp']) ? trim($_POST['otp']) : '';

    if (empty($_SESSION['otp_code']) || empty($_SESSION['otp_expiry'])) {
        $message = "No OTP requested. Please request a new OTP first.";
        $message_type = "error";
    } elseif (time() > $_SESSION['otp_expiry']) {
        // Expired OTP
        unset($_SESSION['otp_code'], $_SESSION['otp_expiry']);
        $message = "OTP has expired. Please request a new one.";
        $message_type = "error";
    } elseif ($entered_otp === $_SESSION['otp_code']) {
        // Valid OTP
        $message = "OTP verified successfully! You may now reset your password.";
        $message_type = "success";
        
        // Clear OTP after successful verification
        unset($_SESSION['otp_code'], $_SESSION['otp_expiry']);
    } else {
        $message = "Invalid OTP. Please try again.";
        $message_type = "error";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>BLIS - One-Time Password Reset</title>
<style type="text/css">
    * {
        box-sizing: border-box;
    }

    body {
        font-family: "Segoe UI", Tahoma, Arial, sans-serif;
        font-size: 15px;
        color: #2B1B17;
        background-color: #f4f7f6;
        margin: 0;
        padding: 0;
    }

    /* Top Navigation Header */
    #top_pane {
        color: #ffffff;
        background: #2c3e50;
        padding: 0 20px;
        height: 65px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .lis_title {
        font-size: 20px;
        font-weight: 600;
        color: #ffffff;
        letter-spacing: 0.5px;
    }

    /* Main Layout & Card */
    .page-container {
        max-width: 500px;
        margin: 40px auto;
        padding: 0 20px;
    }

    .card {
        background: #ffffff;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        padding: 30px;
        border: 1px solid #e1e8ed;
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 2px solid #f0f3f5;
        padding-bottom: 15px;
        margin-bottom: 20px;
    }

    .card-title {
        font-size: 18px;
        font-weight: 700;
        color: #2c3e50;
    }

    .back-link {
        color: #3498db;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        transition: color 0.2s ease;
    }

    .back-link:hover {
        color: #1d6fa5;
        text-decoration: underline;
    }

    /* Form Design */
    form {
        margin: 0;
        padding: 0;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        color: #34495e;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .form-control {
        width: 100%;
        padding: 10px 14px;
        font-size: 15px;
        border: 1px solid #cccccc;
        border-radius: 5px;
        outline: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .form-control:focus {
        border-color: #3498db;
        box-shadow: 0 0 5px rgba(52, 152, 219, 0.3);
    }

    .btn-submit {
        width: 100%;
        padding: 12px;
        background-color: #27ae60;
        color: #ffffff;
        border: none;
        border-radius: 5px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.2s ease;
    }

    .btn-submit:hover {
        background-color: #219150;
    }

    .step-heading {
        font-size: 16px;
        color: #2c3e50;
        margin-top: 0;
        margin-bottom: 15px;
        font-weight: 600;
    }

    .user-info-text {
        background-color: #f8f9fa;
        padding: 10px 12px;
        border-radius: 5px;
        border-left: 3px solid #3498db;
        font-size: 14px;
        margin-bottom: 15px;
    }

    /* Message Banners */
    .msg-info {
        color: #0c5460;
        background-color: #d1ecf1;
        border: 1px solid #bee5eb;
        padding: 12px 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .msg-success {
        color: #155724;
        background-color: #d4edda;
        border: 1px solid #c3e6cb;
        padding: 12px 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .msg-error {
        color: #721c24;
        background-color: #f8d7da;
        border: 1px solid #f5c6cb;
        padding: 12px 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        font-size: 14px;
    }
</style>
</head>
<body>

<div id="top_pane">
    <span class="lis_title">Basic Laboratory Information System</span>
    <div id="menus">
        <ul id="globalnav" style="list-style: none; margin: 0; padding: 0;">
            <span id="backup_div"></span>
        </ul>
    </div>
</div>

<div class="page-container">
    <div class="card">
        <div class="card-header">
            <span class="card-title">OTP Password Reset</span>
            <a href='javascript:history.go(-1);' class="back-link">&laquo; Back</a>
        </div>

        <?php if (!empty($message)): ?>
            <div class="msg-<?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <!-- STEP 1: REQUEST OTP -->
        <?php if (empty($_SESSION['otp_code'])): ?>
            <form method="POST" action="password_reset.php">
                <h3 class="step-heading">Step 1: Request OTP</h3>
                <input type="hidden" name="action" value="generate_otp" />
                
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control" placeholder="Enter your username" required autocomplete="off" />
                </div>
                
                <input type="submit" class="btn-submit" value="Generate OTP" />
            </form>

        <!-- STEP 2: VERIFY OTP -->
        <?php else: ?>
            <form method="POST" action="password_reset.php">
                <h3 class="step-heading">Step 2: Enter OTP</h3>
                <input type="hidden" name="action" value="verify_otp" />
                
                <div class="user-info-text">
                    OTP generated for user: <strong><?php echo htmlspecialchars($_SESSION['otp_username']); ?></strong>
                </div>

                <div class="form-group">
                    <label for="otp">6-Digit Code</label>
                    <input type="text" id="otp" name="otp" class="form-control" maxlength="6" placeholder="e.g. 123456" required autocomplete="off" style="letter-spacing: 2px; font-weight: bold; text-align: center;" />
                </div>

                <input type="submit" class="btn-submit" value="Verify OTP" />
            </form>
        <?php endif; ?>

    </div>
</div>

<?php include("../includes/footer.php"); ?>
</body>
</html>