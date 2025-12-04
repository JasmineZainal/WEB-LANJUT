<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $phone    = trim($_POST['phone'] ?? '');
    $address  = trim($_POST['address'] ?? '');

    if ($name === '' || $email === '' || $password === '') {
        $errors[] = "Nama, email dan password wajib diisi.";
    } else {
        // cek email sudah dipakai belum
        $stmt = $mysqli->prepare("SELECT id FROM customers WHERE email=? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $exists = $stmt->get_result()->fetch_assoc();

        if ($exists) {
            $errors[] = "Email sudah terdaftar, silakan login.";
        }
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $mysqli->prepare("
            INSERT INTO customers (name,email,password,phone,address,created_at)
            VALUES (?,?,?,?,?,NOW())
        ");
        $stmt->bind_param("sssss", $name, $email, $hash, $phone, $address);
        $stmt->execute();

        // login otomatis setelah register
        $user_id = $stmt->insert_id;
        $_SESSION['user_id'] = $user_id;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;

        header("Location: /minie_store/dashboard.php");
        exit;
    }
}

include __DIR__ . '/assets/header_front.php';
?>

<div class="max-w-md mx-auto mt-10 bg-white p-6 rounded shadow">
    <h2 class="text-xl font-bold mb-4">Daftar Akun</h2>

    <?php if ($errors): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
            <?php foreach($errors as $e): ?>
                <div><?= e($e) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="space-y-3">
        <div>
            <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
            <input type="text" name="name" class="w-full border rounded px-3 py-2"
                   value="<?= e($_POST['name'] ?? '') ?>" required>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" class="w-full border rounded px-3 py-2"
                   value="<?= e($_POST['email'] ?? '') ?>" required>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Password</label>
            <input type="password" name="password" class="w-full border rounded px-3 py-2" required>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">No. HP</label>
            <input type="text" name="phone" class="w-full border rounded px-3 py-2"
                   value="<?= e($_POST['phone'] ?? '') ?>">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Alamat</label>
            <textarea name="address" class="w-full border rounded px-3 py-2"
                      rows="3"><?= e($_POST['address'] ?? '') ?></textarea>
        </div>

        <button type="submit"
                class="w-full bg-pink-500 text-white py-2 rounded hover:bg-pink-600">
            Daftar
        </button>

        <p class="text-sm text-center mt-2">
            Sudah punya akun?
            <a href="/minie_store/login.php" class="text-pink-500">Login</a>
        </p>
    </form>
</div>

<?php include __DIR__ . '/assets/footer.php'; ?>
