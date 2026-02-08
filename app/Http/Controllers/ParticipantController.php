<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ParticipantController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'nullable|email',
            'phone'      => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
            'gender'     => 'nullable|in:male,female',
            'address'    => 'nullable|string',
        ]);

        $user = Auth::user();

        // Default referral kosong
        $referredBy = null;
        $salesPartnerId = null;

        // 🔥 JIKA YANG LOGIN ADALAH SALES
        if (
            in_array($user->role, ['sales', 'sales_partner']) &&
            $user->salesPartner
        ) {
            $referredBy = $user->salesPartner->code;
            $salesPartnerId = $user->salesPartner->id;
        }

        $participant = Participant::create([
            'name'        => $request->name,
            'email'       => $request->email,
            'phone'       => $request->phone,
            'birth_date'  => $request->birth_date,
            'gender'      => $request->gender,
            'address'     => $request->address,

            // Relasi user (jika kandidat login sendiri)
            'user_id'     => $user->role === 'candidate' ? $user->id : null,

            // Agency / Training (jika login sebagai mitra)
            'agency_id'   => ($user->role === 'agency_partner' && $user->agency) ? $user->agency->id : null,
            'training_center_id' => ($user->role === 'training_partner' && $user->trainingCenter) ? $user->trainingCenter->id : null,

            // STATUS AWAL
            'status'      => Participant::STATUS_REGISTER,

            // 🔑 KUNCI DASHBOARD SALES
            'referred_by' => $referredBy,
            'sales_partner_id' => $salesPartnerId,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Peserta berhasil ditambahkan');
    }
}
