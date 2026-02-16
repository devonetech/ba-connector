<?php
require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/core/Database.php';
require_once __DIR__ . '/app/core/Helper.php';
require_once __DIR__ . '/app/core/Captcha.php';

$db = new Database();
$conn = $db->connect();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    if (!Captcha::verifyFromPost($conn)) {
        $message = "Captcha verification failed.";
    } else {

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

            require_once __DIR__ . '/app/core/EmailTemplate.php';
            list($subjectV, $htmlV) = EmailTemplate::get('verify_email', ['verify_link' => $verifyLink]);
            Helper::sendMail($email, $subjectV, $htmlV);

            list($subjectW, $htmlW) = EmailTemplate::get('welcome', ['name' => $name]);
            Helper::sendMail($email, $subjectW, $htmlW);

            $message = "Registration successful. Check your email.";
        }
    }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-indigo-50 to-white text-gray-900 overflow-x-hidden">

<?php
$__header = __DIR__ . '/partials/site_header.php';
if (file_exists($__header)) {
    include $__header;
} else {
    require_once __DIR__ . '/app/core/Auth.php';
    $isLoggedIn = Auth::check();
    $role = $_SESSION['role'] ?? null;
    ?>
    <header class="bg-white/80 backdrop-blur sticky top-0 z-40 border-b">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="/" class="flex items-center gap-2">
                <span class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-indigo-600 text-white text-xl">B</span>
                <span class="text-2xl font-bold text-indigo-700"><?php echo APP_NAME; ?></span>
            </a>
            <nav class="hidden md:flex items-center gap-8 text-sm">
                <a href="features.php" class="text-gray-700 hover:text-indigo-700">Features</a>
                <a href="/#how" class="text-gray-700 hover:text-indigo-700">How it works</a>
                <a href="/#testimonials" class="text-gray-700 hover:text-indigo-700">Testimonials</a>
                <a href="/#faq" class="text-gray-700 hover:text-indigo-700">FAQ</a>
                <a href="/pricing.php" class="text-gray-700 hover:text-indigo-700">Pricing</a>
            </nav>
            <div class="flex items-center gap-3">
                <?php if($isLoggedIn): ?>
                    <?php if($role === 'admin'): ?>
                        <a href="/admin/" class="text-gray-700 hover:text-indigo-700">Admin</a>
                    <?php else: ?>
                        <a href="/dashboard.php" class="text-gray-700 hover:text-indigo-700">Dashboard</a>
                    <?php endif; ?>
                    <a href="/logout.php" class="hidden sm:inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Logout</a>
                <?php else: ?>
                    <a href="/login.php" class="text-gray-700 hover:text-indigo-700">Login</a>
                    <a href="/register.php" class="hidden sm:inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Get Started</a>
                <?php endif; ?>
            </div>
        </div>
    </header>
    <?php
}
?>

<section class="min-h-[calc(100vh-80px)]">
  <div class="max-w-6xl mx-auto px-6 py-10 grid md:grid-cols-2 gap-10 items-center">
    <div class="hidden md:block">
      <div class="bg-indigo-600/10 border border-indigo-200 rounded-2xl p-8">
        <div class="flex items-center gap-3 mb-4">
          <span class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-indigo-600 text-white text-2xl">B</span>
          <div>
            <div class="text-2xl font-extrabold text-indigo-700"><?php echo APP_NAME; ?></div>
            <div class="text-sm text-indigo-700/70">Create your account</div>
          </div>
        </div>
        <ul class="space-y-3 text-sm text-indigo-900">
          <li class="flex items-center gap-2"><span class="w-2 h-2 bg-emerald-500 rounded-full"></span>Start syncing immediately</li>
          <li class="flex items-center gap-2"><span class="w-2 h-2 bg-emerald-500 rounded-full"></span>Secure license management</li>
          <li class="flex items-center gap-2"><span class="w-2 h-2 bg-emerald-500 rounded-full"></span>Cancel anytime</li>
        </ul>
      </div>
    </div>
    <div>
      <div class="bg-white border border-gray-200 rounded-2xl shadow-xl p-8 max-w-md mx-auto">
        <div class="text-center mb-6">
          <h1 class="text-2xl font-bold">Create your account</h1>
          <p class="text-gray-500 text-sm mt-1">It takes less than a minute</p>
        </div>
        <?php if($message): ?>
          <div class="mb-4 rounded-lg bg-red-50 text-red-700 px-4 py-3 text-sm"><?php echo $message; ?></div>
        <?php endif; ?>
        <form method="POST" class="space-y-4">
          <div>
            <label class="block text-sm font-medium mb-1">Full Name</label>
            <input name="name" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Jane Doe">
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input name="email" type="email" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="you@example.com">
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Password</label>
            <input name="password" type="password" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="••••••••">
          </div>
          <div>
            <?php echo Captcha::render($conn); ?>
          </div>
          <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 rounded-lg font-semibold">Create Account</button>
        </form>
        <p class="mt-6 text-center text-sm text-gray-600">
          Already have an account?
          <a href="login.php" class="text-indigo-600 hover:text-indigo-700 font-medium">Sign in</a>
        </p>
      </div>
    </div>
  </div>
</section>

</body>
</html>
