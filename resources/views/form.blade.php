<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Data Mahasiswa</title>
    <style>
        body { font-family: Arial, sans-serif; background: #eef2f7; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .card { background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,.1); width: 340px; }
        h2 { margin-top: 0; text-align: center; }
        label { display: block; margin: 12px 0 4px; font-weight: bold; }
        input { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #bbb; border-radius: 5px; }
        button { margin-top: 18px; width: 100%; padding: 10px; background: #2c5aa0; color: #fff; border: 0; border-radius: 5px; cursor: pointer; }
        button:hover { background: #1f4075; }
        .error { color: #c0392b; font-size: 13px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Input Data Mahasiswa</h2>
        <form action="{{ route('simpan') }}" method="POST">
            @csrf
            <label for="nama">Nama</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama') }}">
            @error('nama') <div class="error">{{ $message }}</div> @enderror

            <label for="nim">NIM</label>
            <input type="text" id="nim" name="nim" value="{{ old('nim') }}">
            @error('nim') <div class="error">{{ $message }}</div> @enderror

            <button type="submit">Simpan</button>
        </form>
    </div>
</body>
</html>
