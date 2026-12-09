<?php
// Start session
session_start();

// Database connection
$servername = getenv('DB_HOST') ?: 'localhost';
$username = getenv('DB_USER');
$password = getenv('DB_PASS');
$dbname = getenv('DB_NAME');

if ($username === false || $password === false || $dbname === false) {
    die("Database configuration missing.");
}

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Login function
function login($username, $password, $conn) {
    // Query to fetch user from database
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        // Verify password
        if (password_verify($password, $row['password'])) {
            // Check if user has an active session
            $user_id = $row['id'];
            $device_info = $_SERVER['HTTP_USER_AGENT']; // Get device info
            $stmt_session = $conn->prepare("SELECT * FROM sessions WHERE user_id = ? AND is_active = 1");
            $stmt_session->bind_param("s", $user_id);
            $stmt_session->execute();
            $result_session = $stmt_session->get_result();
            if ($result_session->num_rows > 0) {
                // User already has an active session, deny login
                return "User already logged in from another device.";
            } else {
                // Create new session
                $session_id = session_id();
                $current_time = time();
                $expiry_time = $current_time + 3600; // Session expiry time (1 hour)
                $stmt_insert = $conn->prepare("INSERT INTO sessions (user_id, session_id, device_info, expiry_time, is_active) VALUES (?, ?, ?, ?, 1)");
                $stmt_insert->bind_param("sssi", $user_id, $session_id, $device_info, $expiry_time);
                if ($stmt_insert->execute() === TRUE) {
                    return "Login successful!";
                } else {
                    return "Error creating session: " . $conn->error;
                }
            }
        } else {
            return "Invalid password.";
        }
    } else {
        return "User not found.";
    }
}

// Logout function
function logout($conn) {
    // Delete session from database
    $session_id = session_id();
    $stmt_del = $conn->prepare("DELETE FROM sessions WHERE session_id = ?");
    $stmt_del->bind_param("s", $session_id);
    if ($stmt_del->execute() === TRUE) {
        // Destroy session
        session_unset();
        session_destroy();
        return "Logout successful!";
    } else {
        return "Error deleting session: " . $conn->error;
    }
}

// Expire sessions function
function expireSessions($conn) {
    // Current time
    $current_time = time();
    // Query to delete expired sessions
    $stmt_exp = $conn->prepare("DELETE FROM sessions WHERE expiry_time <= ?");
    $stmt_exp->bind_param("i", $current_time);
    if ($stmt_exp->execute() === TRUE) {
        return "Expired sessions deleted!";
    } else {
        return "Error deleting expired sessions: " . $conn->error;
    }
}

// Example usage
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    echo login($username, $password, $conn);
} elseif (isset($_POST['logout'])) {
    echo logout($conn);
}

// Check and expire sessions every hour (you can adjust the interval as needed)
if (time() % 3600 == 0) {
    echo expireSessions($conn);
}
?>
