<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Menyiapkan Export</title>
    <meta name="robots" content="noindex,nofollow">
    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fb;
            color: #1f2937;
            margin: 0;
            padding: 24px;
        }

        .card {
            max-width: 560px;
            margin: 40px auto;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
        }

        h1 {
            margin: 0 0 12px;
            font-size: 20px;
        }

        p {
            margin: 0 0 16px;
            line-height: 1.6;
            font-size: 14px;
        }

        ul {
            margin: 0 0 18px;
            padding-left: 20px;
            font-size: 14px;
        }

        a {
            color: #d97706;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <main class="card">
        <h1>Export Sedang Diproses</h1>
        <p>Unduhan akan dimulai otomatis untuk 2 file:</p>
        <ul>
            <li>Data pendaftaran format {{ $formatLabel }}</li>
            <li>PDF foto anak (jika ada foto pada data pendaftaran)</li>
        </ul>
        <p>Jika unduhan tidak berjalan otomatis, klik tautan berikut:</p>
        <ul>
            @foreach ($downloadUrls as $downloadUrl)
                <li><a href="{{ $downloadUrl }}">Download File</a></li>
            @endforeach
        </ul>
    </main>

    <script>
        const downloadUrls = @json($downloadUrls);

        downloadUrls.forEach((url, index) => {
            const delay = 300 + (index * 900);
            window.setTimeout(() => {
                const frame = document.createElement('iframe');
                frame.style.display = 'none';
                frame.src = url;
                document.body.appendChild(frame);
            }, delay);
        });
    </script>
</body>
</html>
