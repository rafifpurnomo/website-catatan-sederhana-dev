{{-- 
    View Show - Menampilkan detail catatan
    Dibuat oleh: AMAR
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Catatan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        h1 {
            color: white;
            text-align: center;
            margin-bottom: 30px;
            font-size: 2.5em;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        .detail-card {
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        }
        .catatan-judul {
            font-size: 2em;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 3px solid #667eea;
        }
        .catatan-meta {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            color: #666;
            font-size: 0.9em;
        }
        .catatan-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .catatan-deskripsi {
            color: #444;
            line-height: 1.8;
            font-size: 1.1em;
            white-space: pre-wrap;
            margin-bottom: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }
        .btn {
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: all 0.3s;
            display: inline-block;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }
        .btn-warning {
            background: #ff9800;
            color: white;
        }
        .btn-warning:hover {
            background: #e68900;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        .btn-danger {
            background: #f44336;
            color: white;
        }
        .btn-danger:hover {
            background: #da190b;
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .btn-secondary:hover {
            background: #5a6268;
        }
        .actions {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        .back-link {
            color: white;
            text-align: center;
            display: block;
            margin-bottom: 20px;
            text-decoration: none;
            font-size: 1.1em;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        .team-tag {
            text-align: center;
            color: rgba(255,255,255,0.8);
            margin-bottom: 20px;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📖 Detail Catatan</h1>
        
        <div class="team-tag">Fitur READ dibuat oleh: AMAR</div>
        
        <a href="{{ route('catatan.index') }}" class="back-link">← Kembali ke Daftar Catatan</a>

        <div class="detail-card">
            <h2 class="catatan-judul">{{ $catatan->judul }}</h2>
            
            <div class="catatan-meta">
                <span>
                    📅 <strong>Dibuat:</strong> {{ $catatan->created_at->format('d M Y, H:i') }}
                </span>
                <span>
                    🔄 <strong>Diupdate:</strong> {{ $catatan->updated_at->format('d M Y, H:i') }}
                </span>
            </div>

            <div class="catatan-deskripsi">
                {{ $catatan->deskripsi }}
            </div>

            <div class="actions">
                <a href="{{ route('catatan.edit', $catatan->id) }}" class="btn btn-warning">✏️ Edit</a>
                <form action="{{ route('catatan.destroy', $catatan->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus catatan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">🗑️ Hapus</button>
                </form>
                <a href="{{ route('catatan.index') }}" class="btn btn-secondary">← Kembali</a>
            </div>
        </div>
    </div>
</body>
</html>
