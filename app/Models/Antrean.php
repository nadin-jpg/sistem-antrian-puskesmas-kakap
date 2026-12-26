<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Antrean extends Model
{
    protected $fillable = ['poli_id', 'tanggal', 'nomor', 'nama_pasien', 'status', 'dipanggil_at'];
    protected $casts = ['dipanggil_at' => 'datetime'];

    public static function hariIni(): string { return now('Asia/Pontianak')->toDateString(); }
    public function poli() { return $this->belongsTo(Poli::class); }
    public function getKodeAttribute(): string { return sprintf('%s-%03d', $this->poli->kode, $this->nomor); }

    // Kunci baris poli agar dua pasien tidak mendapat nomor yang sama
    public static function ambil(int $poliId, string $nama): self
    {
        return DB::transaction(function () use ($poliId, $nama) {
            Poli::whereKey($poliId)->lockForUpdate()->firstOrFail();
            $tanggal = self::hariIni();
            $nomor = self::where('poli_id', $poliId)->where('tanggal', $tanggal)->max('nomor') + 1;
            return self::create(['poli_id' => $poliId, 'tanggal' => $tanggal, 'nomor' => $nomor, 'nama_pasien' => $nama]);
        });
    }

    public function panggil(): void
    {
        self::where('poli_id', $this->poli_id)->where('tanggal', $this->tanggal)
            ->where('status', 'dipanggil')->whereKeyNot($this->id)->update(['status' => 'selesai']);
        $this->update(['status' => 'dipanggil', 'dipanggil_at' => now()]);
    }
}
