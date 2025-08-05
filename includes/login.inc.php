<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"];
    $pwd = $_POST["pwd"];

    try {
        require_once 'dbh.inc.php';
        require_once 'login_model.inc.php';
        require_once 'login_contr.inc.php';
        require_once 'admin_db.inc.php'; // NEW: Separate admin DB connection
        require_once 'admin_model.inc.php'; // NEW: Admin model functions

        // ERROR HANDLERS
        $errors = [];

        if (is_input_empty($username, $pwd)) {
            $errors["empty_input"] = "Fill in all fields!";
        }

        // NEW: First check if it's an admin login attempt
        $admin_result = get_admin($admin_pdo, $username); // NEW: Check admin DB
        
        if ($admin_result && password_verify($pwd, $admin_result["pwd"])) {
            // ADMIN LOGIN SUCCESS
            require_once 'config_session.inc.php';
            session_regenerate_id(true);
            
            $_SESSION["admin_id"] = $admin_result["id"]; // NEW: Separate admin session
            $_SESSION['admin_username'] = htmlspecialchars($admin_result["username"]);
            $_SESSION['admin_role'] = $admin_result["role"] ?? 'admin';
            $_SESSION["last_regeneration"] = time();

            header("Location: ../admin/dashboard.html");
            exit();
        }
        
        // Continue with regular user flow if not admin
        $result = get_user($pdo, $username);

        if (is_username_wrong($result)) {
            $errors["login_incorrect"] = "Incorrect login info";
        }
        if (!is_username_wrong($result) && is_password_wrong($pwd, $result["pwd"])) {
            $errors["login_incorrect"] = "Incorrect login info";
        }

        require_once 'config_session.inc.php';

        if ($errors) {
            $_SESSION["errors_login"] = $errors;
            header("Location: ../login_page.php");
            exit();
        }

        // USER LOGIN SUCCESS
        session_regenerate_id(true);
        
        $_SESSION["user_id"] = $result["id"];
        $_SESSION['username'] = htmlspecialchars($result["username"]);
        $_SESSION['email'] = $result["email"] ?? '';
        $_SESSION['phone'] = $result["phone"] ?? '';
        $_SESSION["last_regeneration"] = time();

        header("Location: ../new/newindex.php?login=success");
        exit();

    } catch (PDOException $e) {
        error_log("Login error: " . $e->getMessage());
        header("Location: ../login_page.php?error=db_error");
        exit();
    }
} else {
    header("Location: ../login_page.php");
    exit();
}