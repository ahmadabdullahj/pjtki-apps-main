<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function index()
    {
        // In a real application, you would fetch documents from database
        $documents = [
            [
                'name' => 'Paspor',
                'type' => 'Identitas',
                'status' => 'Valid',
                'expiry_date' => '2026-05-15',
                'upload_date' => '2024-01-10',
            ],
            [
                'name' => 'CV/Resume',
                'type' => 'Lamaran',
                'status' => 'Diperbarui',
                'expiry_date' => null,
                'upload_date' => '2024-01-12',
            ],
            [
                'name' => 'Ijazah Terakhir',
                'type' => 'Pendidikan',
                'status' => 'Valid',
                'expiry_date' => null,
                'upload_date' => '2024-01-08',
            ],
            [
                'name' => 'Sertifikat Pelatihan',
                'type' => 'Keterampilan',
                'status' => 'Perlu Diperbarui',
                'expiry_date' => '2024-06-30',
                'upload_date' => '2023-12-20',
            ],
        ];

        return view('documents.index', compact('documents'));
    }
}
