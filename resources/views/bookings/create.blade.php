
<!DOCTYPE html>
<html>
<head>
<title>Tambah Booking</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { background-color: #FFF5F8; font-family: 'Segoe UI', sans-serif; }
    .card-pastel { background: white; border-radius: 20px; padding: 30px; box-shadow: 0 5px 20px rgba(255,182,193,0.3); border: 1px solid #FFD6E8; max-width: 650px; margin: auto; }
    h2 { color: #D63384; font-weight: bold; text-align: center; }
    label { color: #B56576; font-weight: 600; margin-bottom: 3px; }
    .form-control { border-radius: 12px; border: 1px solid #FFD6E8; background-color: #FFFBFC; padding: 10px; }
    .form-control:focus { border-color: #FF9EBB; box-shadow: 0 0 0 3px rgba(255,158,187,0.2); }
    .btn-pink { background-color: #FF9EBB; border: none; color: white; font-weight: bold; border-radius: 20px; padding: 10px 25px; width: 100%; }
    .btn-pink:hover { background-color: #F778A1; color: white; }
    .btn-back { background-color: #EDE7F6; color: #5A3E8C; font-weight: bold; border-radius: 20px; padding: 10px 25px; width: 100%; border: none; display: block; text-align: center; text-decoration: none; }
</style>
</head>
<body>
<div class="container mt-4 mb-4">
    <div class="card-pastel">
        <h2>💄 Tambah Booking Baru</h2>
        <p style="text-align:center; color:#B56576;">Yuk isi data client baru ✨</p>
        <form action="{{ route('bookings.store') }}" method="POST">
            @csrf
            <div class="mb-2"><label>Nama Client</label><input type="text" name="nama_client" class="form-control" placeholder="Contoh: Sinta" required></div>
            <div class="mb-2"><label>No HP / WA</label><input type="text" name="no_hp" class="form-control" placeholder="08xx..." required></div>
            <div class="mb-2"><label>Jenis Makeup</label>
                <select name="jenis_makeup" class="form-control">
                    <option>Wedding</option><option>Wisuda</option><option>Engagement</option><option>Photoshoot</option>
                </select>
            </div>
            <div class="row">
                <div class="col-md-6 mb-2"><label>Tanggal Booking</label><input type="date" name="tanggal_booking" class="form-control" required></div>
                <div class="col-md-6 mb-2"><label>Jam</label><input type="time" name="jam" class="form-control" required></div>
            </div>
            <div class="mb-2"><label>Lokasi</label><input type="text" name="lokasi" class="form-control" placeholder="Rumah / Gedung / Hotel" required></div>
            <div class="mb-2"><label>Harga</label><input type="number" name="harga" class="form-control" placeholder="500000" required></div>
            <div class="mb-2"><label>Status</label>
                <select name="status" class="form-control"><option>Pending</option><option>DP</option><option>Lunas</option><option>Batal</option></select>
            </div>
            <div class="mb-3"><label>Catatan</label><textarea name="catatan" class="form-control" placeholder="Request client..."></textarea></div>
            <button class="btn btn-pink mb-2">💖 Simpan Booking</button>
            <a href="{{ route('bookings.index') }}" class="btn-back">Kembali</a>
        </form>
    </div>
</div>
</body>
</html>