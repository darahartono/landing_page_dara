<?php

class BookingController extends Controller
{
    public function store()
    {
        // 1️⃣ Pastikan request POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL);
            exit;
        }

        // 2️⃣ Validasi sederhana (wajib diisi)
        $required = ['full_name', 'email', 'origin', 'destination', 'departure', 'passengers'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                header('Location: ' . BASE_URL . '/?error=1#booking');
                exit;
            }
        }

        // 3️⃣ Panggil model
        $bookingModel = $this->model('Booking');

        // 4️⃣ Simpan ke database
        $bookingModel->create([
            'full_name'   => htmlspecialchars($_POST['full_name']),
            'email'       => htmlspecialchars($_POST['email']),
            'origin'      => htmlspecialchars($_POST['origin']),
            'destination' => htmlspecialchars($_POST['destination']),
            'departure'   => $_POST['departure'],
            'passengers'  => (int) $_POST['passengers']
        ]);

        // 5️⃣ Redirect kembali ke halaman utama + anchor booking
        header('Location: ' . BASE_URL . '/?success=1#booking');
        exit;
    }
}