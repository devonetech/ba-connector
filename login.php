<?php
require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/core/Database.php';
require_once __DIR__ . '/app/core/Auth.php';

$db = new Database();
$conn = $db->connect();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
Auth::login($user);
		
		if($user['suspended']){
    die("Your account has been suspended. Contact support.");
}


     if ($user['role'] === 'admin') {
               header("Location: admin/");
       } else {
               header("Location: dashboard.php");
     }
         exit();

        if (!$user['email_verified']) {
            $message = "Please verify your email first.";
        } else {
            Auth::login($user);
            header("Location: dashboard.php");
            exit;
        }

    } else {
        $message = "Invalid credentials.";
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
    <h2 class="text-2xl font-bold mb-6 text-center">Login</h2>

    <?php if($message): ?>
        <div class="mb-4 text-red-600"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST">
        <input name="email" type="email" placeholder="Email" required class="w-full mb-3 p-2 border rounded">
        <input name="password" type="password" placeholder="Password" required class="w-full mb-4 p-2 border rounded">
        <button class="w-full bg-indigo-600 text-white py-2 rounded">Login</button>
    </form>

    <p class="mt-4 text-center text-sm">
        No account?
        <a href="register.php" class="text-indigo-600">Register</a>
    </p>
</div>

</body>
</html>
