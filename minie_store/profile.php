<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/user_auth.php';

if (session_status() === PHP_SESSION_NONE) session_start();

require_user_login();

$user_id = $_SESSION['user_id'];

// Ambil data user
$stmt = $mysqli->prepare("SELECT name,email,phone,address,photo FROM customers WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) die("Customer tidak ditemukan.");

// Avatar
$avatar = $user['photo'] 
    ? "/minie_store/".$user['photo'] 
    : "/minie_store/img/default-avatar.png";

// Update data profil
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])) {
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $phone   = trim($_POST['phone']);
    $address = trim($_POST['address']);

    $stmt = $mysqli->prepare("UPDATE customers SET name=?, email=?, phone=?, address=? WHERE id=?");
    $stmt->bind_param("ssssi", $name, $email, $phone, $address, $user_id);
    $stmt->execute();

    $_SESSION['user_name'] = $name;

    header("Location: profile.php?updated=1");
    exit;
}
?>

<?php include __DIR__ . '/assets/header_front.php'; ?>

<style>
.spin-circle {
    width: 40px;
    height: 40px;
    border: 4px solid #fbcfe8;
    border-top-color: #ec4899;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}
</style>

<div class="max-w-6xl mx-auto mt-10 grid grid-cols-1 md:grid-cols-2 gap-8">

<!-- FOTO PROFIL -->
<div class="bg-white rounded-xl shadow p-6 text-center">

    <h2 class="text-xl font-bold mb-4">Foto Profil</h2>

    <div class="flex flex-col items-center gap-4">

        <div class="relative">
            <div id="cropArea" 
                 class="relative w-64 h-64 rounded-full overflow-hidden border-4 border-pink-500 shadow-xl bg-gray-100">

                <img id="previewImage"
                     src="<?= $avatar ?>"
                     class="absolute top-0 left-0 select-none cursor-move object-cover"
                     draggable="false">

                <!-- OVERLAY BLUR -->
                <div id="blurOverlay"
                     class="hidden absolute inset-0 bg-white/70 backdrop-blur-lg flex items-center justify-center z-10">
                    <div class="spin-circle"></div>
                </div>

            </div>
        </div>

        <input type="range" min="1" max="3" step="0.05" 
               id="zoomSlider" value="1" 
               class="w-full accent-pink-500">

        <input type="file" id="photoInput" accept="image/*">

        <button onclick="saveCroppedImage()"
                class="bg-pink-500 text-white px-6 py-2 rounded-full hover:bg-pink-600 transition">
            Simpan Foto Profil
        </button>

    </div>
</div>

<!-- FORM PROFIL -->
<div class="bg-white rounded-xl shadow p-6">

    <h2 class="text-xl font-bold mb-4">Profil Saya</h2>

    <?php if(isset($_GET['updated'])): ?>
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            ✅ Profil berhasil diperbarui!
        </div>
    <?php endif; ?>

    <form method="POST" class="space-y-3">

        <div>
            <label>Nama</label>
            <input type="text" name="name" value="<?= e($user['name']) ?>" class="w-full border rounded px-3 py-2">
        </div>

        <div>
            <label>Email</label>
            <input type="email" name="email" value="<?= e($user['email']) ?>" class="w-full border rounded px-3 py-2">
        </div>

        <div>
            <label>No HP</label>
            <input type="text" name="phone" value="<?= e($user['phone']) ?>" class="w-full border rounded px-3 py-2">
        </div>

        <div>
            <label>Alamat</label>
            <textarea name="address" rows="3" class="w-full border rounded px-3 py-2"><?= e($user['address']) ?></textarea>
        </div>

        <button type="submit"
                class="bg-pink-500 text-white px-5 py-2 rounded hover:bg-pink-600 transition">
            Simpan Profil
        </button>
    </form>
</div>

</div>

<!-- JS CROP & UPLOAD -->
<script>
let img = document.getElementById("previewImage");
let fileInput = document.getElementById("photoInput");
let zoomSlider = document.getElementById("zoomSlider");
let blurOverlay = document.getElementById("blurOverlay");

let posX = 0, posY = 0, scale = 1;
let dragging = false;

// Upload image preview
fileInput.addEventListener("change", e => {
    const file = e.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = e => {
        img.src = e.target.result;
        posX = 0; posY = 0; scale = 1;
        zoomSlider.value = 1;
        update();
    }
    reader.readAsDataURL(file);
});

// Drag image
img.onmousedown = e => {
    dragging = true;
    startX = e.clientX - posX;
    startY = e.clientY - posY;
}

document.onmouseup = () => dragging = false;

document.onmousemove = e => {
    if (!dragging) return;
    posX = e.clientX - startX;
    posY = e.clientY - startY;
    update();
}

zoomSlider.oninput = () => {
    scale = zoomSlider.value;
    update();
}

function update() {
    img.style.transform = `translate(${posX}px, ${posY}px) scale(${scale})`;
}

// Save cropped
function saveCroppedImage() {

    blurOverlay.classList.remove("hidden");

    const canvas = document.createElement("canvas");
    const size = 400;
    canvas.width = size;
    canvas.height = size;

    const crop = document.getElementById("cropArea");
    const ctx = canvas.getContext("2d");

    const cropRect = crop.getBoundingClientRect();
    const imgRect = img.getBoundingClientRect();

    const ratio = img.naturalWidth / imgRect.width;

    const sx = (cropRect.left - imgRect.left) * ratio;
    const sy = (cropRect.top - imgRect.top) * ratio;
    const sw = cropRect.width * ratio;

    ctx.drawImage(img, sx, sy, sw, sw, 0, 0, size, size);

    const data = canvas.toDataURL("image/jpeg", 0.95);

    fetch("/minie_store/upload_profile.php", {
        method: "POST",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify({ image: data })
    })
    .then(res => res.json())
    .then(resp => {
        blurOverlay.classList.add("hidden");

        if(resp.status === "success"){
            alert("✅ Foto berhasil diupdate!");
            location.reload();
        } else {
            alert("❌ Gagal simpan foto");
        }
    }).catch(() => {
        blurOverlay.classList.add("hidden");
        alert("❌ Error koneksi");
    });
}
</script>

<?php include __DIR__ . '/assets/footer.php'; ?>
