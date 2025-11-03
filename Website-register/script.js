document.addEventListener("DOMContentLoaded", () => {
  const registerForm = document.getElementById("registerForm");

  registerForm.addEventListener("submit", e => {
    e.preventDefault();

    const email = document.getElementById("email").value;
    const fullname = document.getElementById("fullname").value;
    const password = document.getElementById("password").value;

    if (!email || !fullname || !password) {
      alert("Mohon isi semua kolom sebelum mendaftar.");
      return;
    }

    alert("Pendaftaran berhasil! Anda akan diarahkan ke halaman masuk.");
    window.location.href = "masuk.html";
  });
});
