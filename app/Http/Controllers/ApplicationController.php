<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index()
    {
        // In a real application, you would fetch applications from database
        $applications = [
            [
                'id' => 1,
                'job_title' => 'Operator Pabrik',
                'company' => 'ABC Manufacturing Sdn Bhd',
                'country' => 'Malaysia',
                'status' => 'Dalam Review',
                'applied_date' => '2024-01-15',
            ],
            [
                'id' => 2,
                'job_title' => 'Perawat',
                'company' => 'Tokyo General Hospital',
                'country' => 'Jepang',
                'status' => 'Interview',
                'applied_date' => '2024-01-10',
            ],
            [
                'id' => 3,
                'job_title' => 'Teknisi Listrik',
                'company' => 'Dubai Construction LLC',
                'country' => 'Uni Emirat Arab',
                'status' => 'Diterima',
                'applied_date' => '2024-01-05',
            ],
        ];

        return view('applications.index', compact('applications'));
    }
}