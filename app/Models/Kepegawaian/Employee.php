<?php

namespace App\Models\Kepegawaian;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Employee extends Model
{
    public const STATUSES = ['PNS', 'CPNS', 'PPPK', 'Honorer'];

    public const GRADES = [
        'I/a' => 'Juru Muda', 'I/b' => 'Juru Muda Tingkat I', 'I/c' => 'Juru', 'I/d' => 'Juru Tingkat I',
        'II/a' => 'Pengatur Muda', 'II/b' => 'Pengatur Muda Tingkat I', 'II/c' => 'Pengatur', 'II/d' => 'Pengatur Tingkat I',
        'III/a' => 'Penata Muda', 'III/b' => 'Penata Muda Tingkat I', 'III/c' => 'Penata', 'III/d' => 'Penata Tingkat I',
        'IV/a' => 'Pembina', 'IV/b' => 'Pembina Tingkat I', 'IV/c' => 'Pembina Utama Muda', 'IV/d' => 'Pembina Utama Madya', 'IV/e' => 'Pembina Utama',
    ];

    public const UNITS = ['Pimpinan', 'Subbagian Tata Usaha', 'Seksi Binadik dan Giatja', 'Seksi Administrasi Keamanan dan Ketertiban', 'Kesatuan Pengamanan Lapas (KPLP)'];

    public const DOCUMENT_TYPES = ['SK CPNS', 'SK PNS', 'SK PPPK', 'SK Kenaikan Pangkat', 'SK Jabatan', 'Ijazah', 'Transkrip Nilai', 'SKP', 'Sertifikat Diklat', 'KTP', 'Kartu Keluarga', 'NPWP', 'Karpeg / KARIS / KARSU', 'BPJS', 'Lainnya'];

    protected $fillable = [
        'nip', 'name', 'gender', 'birth_place', 'birth_date', 'employment_status', 'rank', 'grade', 'rank_tmt',
        'position', 'position_tmt', 'unit', 'education', 'phone', 'email', 'address', 'photo', 'retirement_age', 'is_active', 'notes',
    ];

    protected $casts = [
        'birth_date' => 'date', 'rank_tmt' => 'date', 'position_tmt' => 'date', 'is_active' => 'boolean',
    ];

    public function documents(): HasMany
    {
        return $this->hasMany(EmployeeDocument::class)->latest();
    }

    public function getNipFormattedAttribute(): ?string
    {
        $n = $this->nip;

        return $n && strlen($n) === 18 ? substr($n, 0, 8).' '.substr($n, 8, 6).' '.substr($n, 14, 1).' '.substr($n, 15, 3) : $n;
    }

    public function getAgeAttribute(): ?int
    {
        return $this->birth_date?->age;
    }

    /** Batas usia pensiun (BUP): tanggal 1 bulan berikutnya setelah mencapai usia pensiun. */
    public function getRetirementDateAttribute(): ?Carbon
    {
        return $this->birth_date?->copy()->addYears($this->retirement_age ?: 58)->addMonthNoOverflow()->startOfMonth();
    }

    /** Perkiraan kenaikan pangkat reguler: 4 tahun sejak TMT pangkat terakhir. */
    public function getNextPromotionAttribute(): ?Carbon
    {
        return in_array($this->employment_status, ['PNS', 'CPNS'], true) ? $this->rank_tmt?->copy()->addYears(4) : null;
    }

    public function getRankLabelAttribute(): ?string
    {
        if (! $this->grade && ! $this->rank) {
            return null;
        }

        return trim(($this->rank ?: (self::GRADES[$this->grade] ?? '')).($this->grade ? ' ('.$this->grade.')' : ''));
    }
}
