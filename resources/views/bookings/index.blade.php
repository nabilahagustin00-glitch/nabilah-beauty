<!DOCTYPE html>
<html>
<head>
    <title>Data Booking Makeup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #FFF5F8; font-family: 'Segoe UI', sans-serif; }
        .card-pastel { background: white; border-radius: 20px; padding: 25px; box-shadow: 0 5px 20px rgba(255,182,193,0.3); border: 1px solid #FFD6E8; }
        h2 { color: #D63384; font-weight: bold; }
        .btn-pink { background-color: #FF9EBB; border: none; color: white; font-weight: bold; border-radius: 20px; padding: 8px 20px; }
        .btn-pink:hover { background-color: #F778A1; color: white; }
        .btn-mint { background-color: #A8E6CF; border: none; color: #2D6A4F; font-weight: bold; border-radius: 20px; }
        .btn-lilac { background-color: #D5C6FF; border: none; color: #5A3E8C; font-weight: bold; border-radius: 20px; }
        .btn-peach { background-color: #FFDAB9; border: none; color: #8B4513; font-weight: bold; border-radius: 20px; }
        table thead th { background-color: #FFD6E8 !important; color: #D63384; border: none; }
        table tbody tr { background-color: #FFFBFC; }
        .badge-pending { background-color: #FFF3B0; color: #7A6A00; }
        .badge-dp { background-color: #CDEFF8; color: #0A5C7A; }
        .badge-lunas { background-color: #D4F8D4; color: #2D6A4F; }
        .badge-batal { background-color: #FFD1D1; color: #9B2226; }
    </style>
</head>
<body>
<div class="container mt-4">
    <div class="card-pastel">
        <h2>💄 Data Booking Jasa Makeup - Nabilah Beauty</h2>
        <p style="color:#B56576;">Kelola jadwal makeup client kamu disini ✨</p>
        <a href="{{ route('bookings.create') }}" class="btn btn-pink mb-3">+ Tambah Booking</a>

        @if(session('success'))
            <div class="alert alert-success" style="border-radius:15px; background:#D4F8D4; border:none;">{{ session('success') }}</div>
        @endif

        <table class="table" style="border-radius:15px; overflow:hidden;">
            <thead><tr><th>Nama Client</th><th>Jenis</th><th>Tanggal</th><th>Jam</th><th>Lokasi</th><th>Harga</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            @foreach($bookings as $b)
            <tr>
                <td><b>{{ $b->nama_client }}</b><br><small style="color:#888;">{{ $b->no_hp }}</small></td>
                <td>{{ $b->jenis_makeup }}</td>
                <td>{{ $b->tanggal_booking }}</td>
                <td>{{ $b->jam }}</td>
                <td>{{ $b->lokasi }}</td>
                <td><b>Rp {{ number_format($b->harga) }}</b></td>
                <td>
                    @if($b->status=='Pending') <span class="badge badge-pending rounded-pill px-3 py-2">Pending</span>
                    @elseif($b->status=='DP') <span class="badge badge-dp rounded-pill px-3 py-2">DP</span>
                    @elseif($b->status=='Lunas') <span class="badge badge-lunas rounded-pill px-3 py-2">Lunas</span>
                    @else <span class="badge badge-batal rounded-pill px-3 py-2">Batal</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('bookings.edit', $b->id) }}" class="btn btn-lilac btn-sm">Edit</a>
                    <form action="{{ route('bookings.destroy', $b->id) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-peach btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
</body>
</html>