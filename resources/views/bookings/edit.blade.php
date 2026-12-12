
<!DOCTYPE html>
<html>
<head>
<title>Edit Booking</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { background-color: #FFF5F8; font-family: 'Segoe UI', sans-serif; }
    .card-pastel { background: white; border-radius: 20px; padding: 30px; box-shadow: 0 5px 20px rgba(197,182,255,0.3); border: 1px solid #E0D6FF; max-width: 650px; margin: auto; }
    h2 { color: #6A4C93; font-weight: bold; text-align: center; }
    label { color: #7B6D9B; font-weight: 600; margin-bottom: 3px; }
    .form-control { border-radius: 12px; border: 1px solid #E0D6FF; background-color: #FBF8FF; padding: 10px; }
    .form-control:focus { border-color: #C5B3FF; box-shadow: 0 0 0 3px rgba(197,179,255,0.2); }
    .btn-lilac { background-color: #B79CFF; border: none; color: white; font-weight: bold; border-radius: 20px; padding: 10px 25px; width: 100%; }
    .btn-lilac:hover { background-color: #9D7BFF; color: white; }
    .btn-back { background-color: #FFEBF2; color: #D63384; font-weight: bold; border-radius: 20px; padding: 10px 25px; width: 100%; border: none; display: block; text-align: center; text-decoration: none; }
</style>
</head>
<body>
<div class="container mt-4 mb-4">
    <div class="card-pastel">
        <h2>✨ Edit Booking</h2>
        <p style="text-align:center; color:#7B6D9B;">Edit data - {{ $booking->nama_client }}</p>
        <form action="{{ route('bookings.update', $booking->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-2"><label>Nama Client</label><input type="text" name="nama_client" value="{{ $booking->nama_client }}" class="form-control" required></div>
            <div class="mb-2"><label>No HP</label><input type="text" name="no_hp" value="{{ $booking->no_hp }}" class="form-control" required></div>
            <div class="mb-2"><label>Jenis Makeup</label>
                <select name="jenis_makeup" class="form-control">
                    <option {{ $booking->jenis_makeup=='Wedding'?'selected':'' }}>Wedding</option>
                    <option {{ $booking->jenis_makeup=='Wisuda'?'selected':'' }}>Wisuda</option>
                    <option {{ $booking->jenis_makeup=='Engagement'?'selected':'' }}>Engagement</option>
                    <option {{ $booking->jenis_makeup=='Photoshoot'?'selected':'' }}>Photoshoot</option>
                </select>
            </div>
            <div class="row">
                <div class="col-md-6 mb-2"><label>Tanggal</label><input type="date" name="tanggal_booking" value="{{ $booking->tanggal_booking }}" class="form-control" required></div>
                <div class="col-md-6 mb-2"><label>Jam</label><input type="time" name="jam" value="{{ $booking->jam }}" class="form-control" required></div>
            </div>
            <div class="mb-2"><label>Lokasi</label><input type="text" name="lokasi" value="{{ $booking->lokasi }}" class="form-control" required></div>
            <div class="mb-2"><label>Harga</label><input type="number" name="harga" value="{{ $booking->harga }}" class="form-control" required></div>
            <div class="mb-2"><label>Status</label>
                <select name="status" class="form-control">
                    <option {{ $booking->status=='Pending'?'selected':'' }}>Pending</option>
                    <option {{ $booking->status=='DP'?'selected':'' }}>DP</option>
                    <option {{ $booking->status=='Lunas'?'selected':'' }}>Lunas</option>
                    <option {{ $booking->status=='Batal'?'selected':'' }}>Batal</option>
                </select>
            </div>
            <div class="mb-3"><label>Catatan</label><textarea name="catatan" class="form-control">{{ $booking->catatan }}</textarea></div>
            <button class="btn btn-lilac mb-2">💜 Update Booking</button>
            <a href="{{ route('bookings.index') }}" class="btn-back">Kembali</a>
        </form>
    </div>
</div>
</body>
</html>