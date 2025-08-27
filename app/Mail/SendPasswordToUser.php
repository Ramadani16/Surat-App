<?php

// App\Mail\SendPasswordToUser.php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendPasswordToUser extends Mailable
{
    use Queueable, SerializesModels;

    public $nama;
    public $password;
    public $email; // TAMBAHKAN

    public function __construct($nama, $password, $email)
    {
        $this->nama = $nama;
        $this->password = $password;
        $this->email = $email; // SIMPAN email
    }

    public function build()
    {
        return $this->subject('Akun Anda Telah Dibuat')
                    ->view('emails.send-password')
                    ->with([
                        'nama' => $this->nama,
                        'password' => $this->password,
                        'email' => $this->email, // KIRIM ke view
                    ]);
    }
}

