<?php
session_start();
require_once 'config/koneksi.php';

$error = "";
$stmt = null;

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    try {
        // Cari petugas berdasarkan email (prepared statement, aman dari SQL Injection)
        $stmt = $koneksi->prepare("SELECT id_petugas, nama_petugas, email, password FROM petugas WHERE email = ?");

        if ($stmt === false) {
            $error = "Gagal menyiapkan query login: " . $koneksi->error;
        } else {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $petugas = $result->fetch_assoc();

                // NOTE: Untuk tugas kuliah ini password dibandingkan langsung (plain text).
                // Di sistem sungguhan, password HARUS disimpan dengan password_hash()
                // dan dicek dengan password_verify(). Bisa ditingkatkan nanti kalau diminta.
                if ($password === $petugas['password']) {
                    $_SESSION['id_petugas'] = $petugas['id_petugas'];
                    $_SESSION['nama_petugas'] = $petugas['nama_petugas'];
                    $_SESSION['email_petugas'] = $petugas['email'];

                    header("Location: admin/dashboard.php");
                    exit;
                } else {
                    $error = "Password salah.";
                }
            } else {
                $error = "Email tidak ditemukan.";
            }
        }
    } catch (mysqli_sql_exception $e) {
        $error = "Terjadi masalah koneksi database: " . $e->getMessage();
    } finally {
        if ($stmt instanceof mysqli_stmt) {
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Petugas - SIM Perpustakaan</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    background: #0B0E14;
    background-image:
      linear-gradient(rgba(94,201,232,0.03) 1px, transparent 1px),
      linear-gradient(90deg, rgba(94,201,232,0.03) 1px, transparent 1px),
      radial-gradient(circle at 15% 20%, rgba(94,201,232,0.07) 0%, transparent 45%),
      radial-gradient(circle at 88% 85%, rgba(197,69,61,0.06) 0%, transparent 45%);
    background-size: 28px 28px, 28px 28px, auto, auto;
    color: #E7EAF0;
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .login-box {
    background: #12161F;
    border: 1px solid #232A38;
    border-top: 2px solid #5EC9E8;
    border-radius: 6px;
    width: 380px;
    padding: 34px;
    box-shadow: 0 0 0 1px rgba(94,201,232,0.04), 0 12px 40px rgba(0,0,0,0.55);
  }
  .logo {
    display: flex;
    align-items: center;
    gap: 11px;
    margin-bottom: 26px;
  }
  .logo-icon {
    width: 42px; height: 42px;
    background: #16313A;
    border: 1px solid #2FA8C9;
    border-radius: 4px;
    display: flex; align-items: center; justify-content: center;
    font-size: 19px;
  }
  .logo-text { font-family: 'Orbitron', sans-serif; font-size: 14px; font-weight: 700; color: #E7EAF0; text-transform: uppercase; letter-spacing: 0.06em; }
  .logo-sub { font-size: 11px; color: #D9A23B; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; }
  h1 { font-family: 'Orbitron', sans-serif; font-size: 17px; font-weight: 700; margin-bottom: 6px; color: #E7EAF0; text-transform: uppercase; letter-spacing: 0.04em; }
  p.subtitle { font-size: 13px; color: #8A93A3; margin-bottom: 22px; }
  label { font-size: 11px; font-weight: 700; color: #8A93A3; display: block; margin-bottom: 6px; letter-spacing: 0.05em; text-transform: uppercase; }
  input {
    width: 100%;
    padding: 10px 13px;
    border: 1px solid #2A3244;
    border-radius: 3px;
    font-size: 13.5px;
    margin-bottom: 16px;
    outline: none;
    font-family: inherit;
    color: #E7EAF0;
    background: #0E1219;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
  }
  input::placeholder { color: #5A6172; }
  input:focus { border-color: #5EC9E8; box-shadow: 0 0 0 3px rgba(94,201,232,0.15), 0 0 12px rgba(94,201,232,0.12); }
  button {
    width: 100%;
    background: #1C6B82;
    color: #fff;
    border: 1px solid #5EC9E8;
    padding: 12px;
    border-radius: 3px;
    font-size: 13px;
    font-weight: 700;
    font-family: 'Inter', sans-serif;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    cursor: pointer;
    transition: background 0.15s ease, box-shadow 0.15s ease;
  }
  button:hover { background: #2FA8C9; box-shadow: 0 0 16px rgba(94,201,232,0.35); }
  .error {
    background: #2E1416;
    color: #F08A83;
    border: 1px solid #5A2424;
    box-shadow: inset 3px 0 0 #C5453D;
    padding: 11px 14px;
    border-radius: 4px;
    font-size: 13px;
    font-weight: 500;
    margin-bottom: 16px;
  }
  .hint {
    margin-top: 18px;
    font-size: 11.5px;
    color: #5A6172;
    text-align: center;
  }
</style>
</head>
<body>

<div class="login-box">
  <div class="logo">
    <div class="logo-icon">📚</div>
    <div>
      <div class="logo-text">SIM Perpustakaan</div>
      <div class="logo-sub">Panel Petugas</div>
    </div>
  </div>

  <h1>Login Petugas</h1>
  <p class="subtitle">Masuk untuk mengelola data perpustakaan</p>

  <?php if ($error): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST">
    <label>Email</label>
    <input type="email" name="email" required placeholder="admin@perpustakaan.com">

    <label>Password</label>
    <input type="password" name="password" required placeholder="••••••••">

    <button type="submit">Masuk</button>
  </form>

  <div class="hint">Default: admin@perpustakaan.com / admin123</div>
</div>

</body>
</html>
<?php if (isset($koneksi)) { $koneksi->close(); } ?>