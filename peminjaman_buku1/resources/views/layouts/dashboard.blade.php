<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard | Peminjaman Buku</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: radial-gradient(circle at top, #2e1065, #020617);
    color: #e5e7eb;
    overflow-x: hidden;
}

/* NAVBAR */
.topbar {
    background: rgba(2,6,23,0.7);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid #1e293b;
    padding: 1rem 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* SIDEBAR */
.sidebar {
    min-height: 100vh;
    background: linear-gradient(180deg, #020617, #020617cc);
    border-right: 1px solid #1e293b;
    padding: 2rem 1rem;
}

.sidebar h6 {
    color: #64748b;
    letter-spacing: 1px;
    margin-bottom: 1rem;
}

.sidebar a {
    color: #cbd5f5;
    padding: 10px 14px;
    display: flex;
    align-items: center;
    gap: 10px;
    border-radius: 8px;
    text-decoration: none;
    transition: .3s ease;
    margin-bottom: 6px;
}

.sidebar a:hover,
.sidebar a.active {
    background: linear-gradient(135deg, #38bdf8, #f472b6);
    color: #020617;
    font-weight: 600;
}

/* GLASS CARD */
.glass-card {
    background: rgba(2,6,23,0.75);
    backdrop-filter: blur(12px);
    border-radius: 16px;
    border: 1px solid rgba(148,163,184,.2);
    padding: 2rem;
    transition: .3s ease;
}

.glass-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(56,189,248,.3);
}

/* STAT NUMBER */
.stat-number {
    font-size: 2.5rem;
    font-weight: 700;
    background: linear-gradient(90deg, #38bdf8, #f472b6);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-top: 0.5rem;
}

/* GLOW LINE */
.glow {
    height: 4px;
    width: 60px;
    background: linear-gradient(90deg, #38bdf8, #f472b6);
    border-radius: 10px;
    margin-top: 4px;
}

footer {
    color: #94a3b8;
    font-size: 0.85rem;
    margin-top: 3rem;
}

/* Responsive */
@media(max-width:768px){
    .topbar { flex-direction: column; gap: 0.5rem; }
    .sidebar { padding: 1rem; }
}
</style>
</head>
<body>

<!-- TOPBAR -->
<nav class="topbar">
    <span class="fw-bold" style="background: linear-gradient(90deg,#38bdf8,#f472b6);-webkit-background-clip:text;-webkit-text-fill-color:transparent;">📚 Peminjaman Buku</span>
    <span class="text-secondary">Admin Panel</span>
</nav>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <aside class="col-md-2 sidebar">
            <h6>MENU</h6>
            <a href="/dashboard" class="active">🏠 Dashboard</a>
            <a href="/lihat_buku">📘 Buku</a>
            <a href="/lihat_anggota">👥 Anggota</a>
            <a href="/logout" class="text-danger">🚪 Logout</a>
        </aside>

        <!-- CONTENT -->
        <main class="col-md-10 p-4">

            <div class="mb-4">
                <h2 class="fw-bold">Dashboard</h2>
                <div class="glow"></div>
                <p class="text-secondary mt-2">Ringkasan sistem peminjaman buku</p>
            </div>

            <!-- STATS -->
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="glass-card text-center">
                        <small class="text-secondary">Total Anggota</small>
                        <div class="stat-number">{{ $totalanggota }}</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="glass-card text-center">
                        <small class="text-secondary">Total Buku</small>
                        <div class="stat-number">{{ $totalbuku }}</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="glass-card text-center">
                        <small class="text-secondary">Status Sistem</small><br>
                        <span class="badge" style="background: linear-gradient(90deg,#22d3ee,#f472b6);color:#020617;padding:0.5rem 1rem;font-size:0.9rem;">ONLINE</span>
                    </div>
                </div>
            </div>

            <!-- WELCOME -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="glass-card">
                        <h5 class="fw-semibold mb-2">👋 Selamat Datang</h5>
                        <p class="text-secondary mb-0">
                            Kelola data buku, anggota, dan peminjaman dengan mudah melalui dashboard ini.
                            Sistem berjalan stabil dan siap digunakan.
                        </p>
                    </div>
                </div>
            </div>

            <footer class="text-center">
                © {{ date('Y') }} Aplikasi Peminjaman Buku
            </footer>

        </main>
    </div>
</div>

</body>
</html>
