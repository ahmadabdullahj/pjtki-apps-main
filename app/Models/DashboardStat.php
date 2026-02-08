<?php

namespace App\Models;

use App\Models\User;
use App\Models\Participant;
use App\Models\TrainingEnrollment;
use Illuminate\Database\Eloquent\Model;

class DashboardStat extends Model
{
    // Model ini tidak menggunakan tabel database secara langsung
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    /**
     * Get statistics for Sales Partner
     *
     * @param User $user
     * @return array
     */
    public static function getSalesStats($user)
    {
        // Default stats
        $stats = [
            'participants' => 0,
            'verifikasi' => 0,
            'training' => 0,
            'flown' => 0,
            'commission' => 0,
            'mitra_bergabung' => 0,
        ];

        // 1. Jika Role adalah 'sales' (Internal), Tampilkan GLOBAL Stats
        //    (Sesuai logika PartnerController: hanya sales_partner yang difilter)
        if ($user->role === 'sales') {
            // Hitung statistik Global menggunakan Model langsung untuk akurasi maksimal
            
            // Total Peserta: Semua User dengan role candidate
            $stats['participants'] = User::where('role', 'candidate')->count();
            
            // Peserta Masuk: Participant dengan status verifikasi
            $stats['verifikasi'] = Participant::where('status', Participant::STATUS_VERIFICATION)->count();
            
            // Peserta Training: Hitung dari TrainingEnrollment (lebih akurat jika Participant belum update status)
            // Mengambil jumlah unik kandidat yang sedang training (active/pending)
            $stats['training'] = TrainingEnrollment::whereIn('status', ['active', 'pending'])
                ->distinct('candidate_id')
                ->count('candidate_id');

            // Peserta Terbang: Participant dengan status flown
            $stats['flown'] = Participant::where('status', Participant::STATUS_FLOWN)->count();
            
            // Mitra Bergabung (Global)
            $stats['mitra_bergabung'] = User::whereIn('role', ['agency_partner', 'training_partner', 'sales_partner'])->count();

            $stats['commission'] = 0; // Internal tidak dapat komisi di sini

            return $stats;
        }

        // 2. Pastikan user punya profil sales partner (untuk role sales_partner)
        $salesPartner = $user->salesPartner;
        if (!$salesPartner) {
            return $stats;
        }

        $salesPartnerId = $salesPartner->id;
        $code = $salesPartner->code;

        // Query dasar: Ambil peserta yang terhubung via ID atau Kode Referral
        $query = Participant::query()->where(function($q) use ($salesPartnerId, $code) {
            if ($salesPartnerId) {
                $q->where('sales_partner_id', $salesPartnerId);
            }
            if ($code) {
                $q->orWhere('referred_by', $code);
            }
        });

        // Hitung statistik
        $stats['participants'] = (clone $query)->count();
        
        // Peserta Masuk (Verifikasi)
        $stats['verifikasi'] = (clone $query)->where('status', Participant::STATUS_VERIFICATION)->count();
        
        // Peserta Training - Cek status Participant ATAU punya Enrollment aktif
        $stats['training'] = (clone $query)->where(function($q) {
            $q->where('status', Participant::STATUS_TRAINING)
              ->orWhereHas('trainingEnrollments', function($sq) {
                  $sq->whereIn('status', ['active', 'pending']);
              });
        })->count();
        
        // Peserta Terbang
        $stats['flown'] = (clone $query)->where('status', Participant::STATUS_FLOWN)->count();
        
        // Komisi
        $stats['commission'] = $salesPartner->total_earned ?? 0;

        // Mitra Bergabung (Agency, Training, Sales yang direferensikan)
        $stats['mitra_bergabung'] = User::where(function($q) use ($salesPartnerId, $code) {
             if ($salesPartnerId) $q->where('sales_partner_id', $salesPartnerId);
             if ($code) $q->orWhere('referred_by', $code);
        })
        ->whereIn('role', ['agency_partner', 'training_partner', 'sales_partner'])
        ->count();

        return $stats;
    }

    /**
     * Get statistics for Agency Partner
     *
     * @param User $user
     * @return array
     */
    public static function getAgencyStats($user)
    {
        $stats = [
            'total' => 0,
            'process' => 0,
            'training' => 0,
            'flown' => 0,
        ];

        $agency = $user->agency;
        if (!$agency) {
            return $stats;
        }

        // Query participants associated with this agency
        $query = Participant::where('agency_id', $agency->id);

        $stats['total'] = (clone $query)->count();
        $stats['process'] = (clone $query)->whereIn('status', ['register', 'verifikasi', 'proses'])->count();
        $stats['training'] = (clone $query)->where('status', 'training')->count();
        $stats['flown'] = (clone $query)->whereIn('status', ['flown', 'berangkat', 'terbang'])->count();

        return $stats;
    }

    /**
     * Get statistics for Training Partner
     *
     * @param User $user
     * @return array
     */
    public static function getTrainingStats($user)
    {
        $stats = [
            'total' => 0,
            'active' => 0,
            'completed' => 0,
            'pending' => 0,
        ];

        $trainingCenter = $user->trainingCenter;
        if (!$trainingCenter) {
            return $stats;
        }

        $trainingCenterId = $trainingCenter->id;
        
        // Logic enrollments
        $enrollments = TrainingEnrollment::whereHas('training', function($q) use ($trainingCenterId) {
            $q->where('training_center_id', $trainingCenterId);
        });

        $stats['total'] = (clone $enrollments)->count();
        $stats['active'] = (clone $enrollments)->where('status', 'active')->count();
        $stats['completed'] = (clone $enrollments)->where('status', 'completed')->count();
        $stats['pending'] = (clone $enrollments)->where('status', 'pending')->count();

        return $stats;
    }
}
