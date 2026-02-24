<?php
require_once __DIR__ . '/../config/db.php';

if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require __DIR__ . '/../vendor/autoload.php';
}

// Intentionally not loading the legacy PHPMailer-FE bundle found in /phpmailer.
// That bundle is missing required SMTP dependencies (e.g. class.smtp.php) and causes fatal errors.

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class User {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function register($email, $password) {
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            return "Email already registered!";
        }
        $stmt->close();

        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $verificationCode = bin2hex(random_bytes(16));

        $stmt = $this->conn->prepare(
            "INSERT INTO users (email, password, verification_code, is_verified) VALUES (?, ?, ?, 0)"
        );
        $stmt->bind_param("sss", $email, $hashedPassword, $verificationCode);

        if ($stmt->execute()) {
            $baseUrl = $this->getBaseUrl();
            $verificationLink = $baseUrl . "/index.php?action=verify&code=" . urlencode($verificationCode);

            $subject = 'Verify Your Email';
            $htmlBody = "<h3>Email Verification</h3><p>Click below to verify your account:</p><a href='" . htmlspecialchars($verificationLink, ENT_QUOTES, 'UTF-8') . "'>Verify Account</a>";

            if (class_exists(PHPMailer::class)) {
                $mail = new PHPMailer(true);
                try {
                    $smtpUsername = 'dadongalfanta9182@gmail.com';
                    $smtpPassword = 'aveertinffkiujii';
                    $smtpPassword = preg_replace('/\s+/', '', (string)$smtpPassword);

                    if ($smtpUsername === '' || $smtpPassword === '') {
                        return 'Registration created, but SMTP credentials are missing.';
                    }

                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = $smtpUsername;
                    $mail->Password = $smtpPassword;
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;

                    $mail->setFrom($smtpUsername, 'Email Auth System');
                    $mail->addAddress($email);

                    $mail->isHTML(true);
                    $mail->Subject = $subject;
                    $mail->Body = $htmlBody;

                    $mail->send();
                    return true;
                } catch (Exception $e) {
                    $extra = $mail->ErrorInfo ? (": {$mail->ErrorInfo}") : '';
                    return "Mailer Error" . $extra . " (" . $e->getMessage() . ")";
                }
            }

            return "Registration created, but email sending is not configured.";
        }

        return "Registration failed.";
    }

    public function verify($code) {
        $stmt = $this->conn->prepare(
            "UPDATE users SET is_verified = 1, verification_code = NULL WHERE verification_code = ? AND is_verified = 0"
        );
        $stmt->bind_param("s", $code);

        if ($stmt->execute() && $stmt->affected_rows > 0) {
            return true;
        }
        return false;
    }

    public function login($email, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                if ((int)$user['is_verified'] === 1) {
                    return $user;
                }
                return "Please verify your email first.";
            }
            return "Incorrect password.";
        }

        return "Email not found.";
    }

    private function getBaseUrl() {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $dir = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');

        return $scheme . '://' . $host . $dir;
    }
}
?>
