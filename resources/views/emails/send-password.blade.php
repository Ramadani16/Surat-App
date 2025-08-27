<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Akun Login</title>
</head>
<body>
    <p>Halo {{ $nama }},</p>
    <p>Akun login Anda telah dibuat. Berikut adalah detailnya:</p>
    <ul>
        <li>Email: <strong>{{ $email }}</strong></li>
        <li>Password: <strong>{{ $password }}</strong></li>
    </ul>
    <p>Silakan login dan ubah password Anda segera demi keamanan.</p>
    <p>Terima kasih.</p>
</body>
</html>
