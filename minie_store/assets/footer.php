</main>

<footer style="padding:24px 20px;
               background:#fff;
               border-top:1px solid #eee;
               margin-top:40px;">
  <div style="max-width:1180px;margin:0 auto;
              text-align:center;
              color:#6b7280;
              font-size:14px;">
      &copy; <?= date('Y') ?> minie_store — All rights reserved.
  </div>
</footer>

<!-- SCRIPT DROPDOWN AVATAR -->
<script>
function toggleUserDropdown() {
    const dropdown = document.getElementById("userDropdown");
    dropdown.classList.toggle("hidden");
}

// Klik di luar dropdown => tutup otomatis
document.addEventListener("click", function(event) {
    const dropdown = document.getElementById("userDropdown");
    const button = document.getElementById("user-btn");

    if (!dropdown || !button) return;

    if (!dropdown.contains(event.target) && !button.contains(event.target)) {
        dropdown.classList.add("hidden");
    }
});
</script>

</body>
</html>
