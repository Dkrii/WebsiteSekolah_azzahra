<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Kontak Baru</title>
</head>
<body style="font-family: Arial, sans-serif; color: #1f2937; line-height: 1.5;">
    <h2 style="margin-bottom: 12px;">Pesan Kontak Baru</h2>

    <p style="margin: 0 0 8px;"><strong>Nama:</strong> {{ $contactMessage->name }}</p>
    <p style="margin: 0 0 8px;"><strong>Email:</strong> {{ $contactMessage->email ?: '-' }}</p>
    <p style="margin: 0 0 8px;"><strong>Telepon/WhatsApp:</strong> {{ $contactMessage->phone ?: '-' }}</p>
    <p style="margin: 0 0 8px;"><strong>Subjek:</strong> {{ $contactMessage->subject ?: '-' }}</p>
    <p style="margin: 0 0 12px;"><strong>Tanggal:</strong> {{ $contactMessage->created_at?->format('d-m-Y H:i') }}</p>

    <hr style="border: 0; border-top: 1px solid #e5e7eb; margin: 12px 0;">

    <p style="margin: 0 0 6px;"><strong>Isi Pesan:</strong></p>
    <p style="margin: 0; white-space: pre-line;">{{ $contactMessage->message }}</p>
</body>
</html>
