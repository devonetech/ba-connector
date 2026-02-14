<?php
require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/core/Database.php';
require_once __DIR__ . '/app/core/Helper.php';

$db = new Database();
$conn = $db->connect();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (strlen($password) < 6) {
        $message = "Password must be at least 6 characters.";
    } else {

        $check = $conn->prepare("SELECT id FROM users WHERE email=?");
        $check->execute([$email]);

        if ($check->rowCount() > 0) {
            $message = "Email already registered.";
        } else {

            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $token = bin2hex(random_bytes(32));

            $stmt = $conn->prepare("INSERT INTO users (name,email,password,verification_token) VALUES (?,?,?,?)");
            $stmt->execute([$name,$email,$hashed,$token]);

            $verifyLink = BASE_URL . "verify.php?token=" . $token;

            $body = "
                <h2>Verify Your Email</h2>
                <p>Click below to verify:</p>
                <a href='$verifyLink'>$verifyLink</a>
            ";

            Helper::sendMail($email, "Verify Your Account - BA Connector", $body);

            $message = "Registration successful. Check your email.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

<div class="bg-white p-8 rounded-xl shadow w-96">
    <h2 class="text-2xl font-bold mb-6 text-center">Create Account</h2>

    <?php if($message): ?>
        <div class="mb-4 text-red-600"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST">
        <input name="name" placeholder="Full Name" required class="w-full mb-3 p-2 border rounded">
        <input name="email" type="email" placeholder="Email" required class="w-full mb-3 p-2 border rounded">
        <input name="password" type="password" placeholder="Password" required class="w-full mb-4 p-2 border rounded">
        <button class="w-full bg-indigo-600 text-white py-2 rounded">Register</button>
    </form>

    <p class="mt-4 text-center text-sm">
        Already have account?
        <a href="login.php" class="text-indigo-600">Login</a>
    </p>
</div>

</body>
</html>
