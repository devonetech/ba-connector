<?php
require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/core/Database.php';
require_once __DIR__ . '/app/core/Auth.php';
require_once __DIR__ . '/app/core/Captcha.php';

$db = new Database();
$conn = $db->connect();

$message = '';

/* If already logged in, redirect appropriately */
if (Auth::check()) {
    if (($_SESSION['role'] ?? '') === 'admin') {
        header("Location: admin/");
    } else {
        header("Location: dashboard.php");
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'];
    $password = $_POST['password'];
    if (!Captcha::verifyFromPost($conn)) {
        $message = "Captcha verification failed.";
    } else {

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        if (!empty($user['suspended'])) {
            $message = "Your account has been suspended. Contact support.";
        } else {
            Auth::login($user);
            if ($user['role'] === 'admin') {
                header("Location: admin/");
            } else {
                header("Location: dashboard.php");
            }
            exit;
        }
    } else {
        $message = "Invalid credentials.";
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
            <div class="text-sm text-indigo-700/70">Secure access to your account</div>
          </div>
        </div>
        <ul class="space-y-3 text-sm text-indigo-900">
          <li class="flex items-center gap-2"><span class="w-2 h-2 bg-emerald-500 rounded-full"></span>Manage licenses and domains</li>
          <li class="flex items-center gap-2"><span class="w-2 h-2 bg-emerald-500 rounded-full"></span>View payments and plans</li>
          <li class="flex items-center gap-2"><span class="w-2 h-2 bg-emerald-500 rounded-full"></span>Get priority support</li>
        </ul>
      </div>
    </div>
    <div>
      <div class="bg-white border border-gray-200 rounded-2xl shadow-xl p-8 max-w-md mx-auto">
        <div class="text-center mb-6">
          <h1 class="text-2xl font-bold">Welcome back</h1>
          <p class="text-gray-500 text-sm mt-1">Sign in to continue</p>
        </div>
        <?php if($message): ?>
          <div class="mb-4 rounded-lg bg-red-50 text-red-700 px-4 py-3 text-sm"><?php echo $message; ?></div>
        <?php endif; ?>
        <form method="POST" class="space-y-4">
          <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input name="email" type="email" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="you@example.com">
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Password</label>
            <input name="password" type="password" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="••••••••">
          </div>
          <div class="flex items-center justify-between">
            <label class="inline-flex items-center gap-2 text-sm text-gray-600">
              <input type="checkbox" class="rounded border-gray-300"> Remember me
            </label>
            <a href="#" class="text-sm text-indigo-600 hover:text-indigo-700">Forgot password?</a>
          </div>
          <div>
            <?php echo Captcha::render($conn); ?>
          </div>
          <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 rounded-lg font-semibold">Sign In</button>
        </form>
        <p class="mt-6 text-center text-sm text-gray-600">
          New here?
          <a href="register.php" class="text-indigo-600 hover:text-indigo-700 font-medium">Create an account</a>
        </p>
      </div>
    </div>
  </div>
</section>

</body>
</html>
