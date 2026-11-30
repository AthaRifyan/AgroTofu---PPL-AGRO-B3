<?php

namespace App\Services;

use App\Enums\StatusProduksi;
use App\Models\PrediksiAi;
use App\Models\Produksi;
use DomainException;
use Illuminate\Support\Facades\DB;

class PrediksiAiService
{
    public function __construct(
        private readonly SoybeanAiClient $client
    ) {
    }

    /**
     * Menjalankan prediksi untuk satu kali scan kedelai.
     *
     * Setiap scan disimpan sebagai record PrediksiAi tersendiri.
     * Berat, hasil tahu, dan durasi dapat dijumlahkan untuk mendapatkan
     * total prediksi seluruh batch.
     *
     * @param array<int, \Illuminate\Http\UploadedFile> $files
     */
    public function jalankan(
        Produksi $produksi,
        float $berat,
        array $files,
        int $userId
    ): PrediksiAi {
        if (! $produksi->mode_laporan) {
            throw new DomainException(
                'Prediksi AI hanya tersedia untuk laporan batch.'
            );
        }

        if ($produksi->status !== StatusProduksi::Berjalan) {
            throw new DomainException(
                'Prediksi AI hanya dapat dilakukan pada batch berjalan.'
            );
        }

        $beratBatch = (float) $produksi->berat_kedelai_kg;

        if ($berat <= 0) {
            throw new DomainException(
                'Berat kedelai untuk scan harus lebih dari nol.'
            );
        }

        if ($beratBatch <= 0) {
            throw new DomainException(
                'Berat kedelai batch tidak valid.'
            );
        }

        if (empty($files)) {
            throw new DomainException(
                'Upload minimal satu gambar kedelai.'
            );
        }

        // Pemeriksaan awal agar tidak memanggil AI jika berat sudah melebihi batch.
        $totalBeratSebelumnya = (float) $produksi->prediksiAi()
            ->sum('berat_kedelai_kg');

        if (($totalBeratSebelumnya + $berat) > ($beratBatch + 0.01)) {
            $sisaBerat = max(0, $beratBatch - $totalBeratSebelumnya);

            throw new DomainException(
                'Berat scan melebihi sisa kedelai batch. Sisa berat yang belum discan: ' .
                number_format($sisaBerat, 2, ',', '.') . ' kg.'
            );
        }

        // Kirim berat scan ini, bukan total berat seluruh batch.
        // Pemanggilan AI dilakukan di luar transaksi database.
        $hasil = $this->client->prediksi($berat, $files);

        return DB::transaction(function () use (
            $produksi,
            $berat,
            $beratBatch,
            $files,
            $hasil,
            $userId
        ) {
            $batch = Produksi::query()
                ->lockForUpdate()
                ->findOrFail($produksi->id);

            if (
                ! $batch->mode_laporan ||
                $batch->status !== StatusProduksi::Berjalan
            ) {
                throw new DomainException(
                    'Batch sudah tidak berjalan. Hasil AI tidak dapat disimpan.'
                );
            }

            // Hitung ulang di dalam transaksi untuk menghindari scan bersamaan
            // yang menyebabkan total berat melebihi berat batch.
            $totalBeratTersimpan = (float) $batch->prediksiAi()
                ->sum('berat_kedelai_kg');

            if (($totalBeratTersimpan + $berat) > ($beratBatch + 0.01)) {
                $sisaBerat = max(0, $beratBatch - $totalBeratTersimpan);

                throw new DomainException(
                    'Scan tidak dapat disimpan karena beratnya melebihi sisa kedelai batch. Sisa berat: ' .
                    number_format($sisaBerat, 2, ',', '.') . ' kg.'
                );
            }

            return PrediksiAi::create([
                'produksi_id' => $batch->id,
                'user_id' => $userId,

                // Berat untuk scan ini saja.
                'berat_kedelai_kg' => $berat,
                'jumlah_gambar' => count($files),

                'good_percent' =>
                    $hasil['yolo_classification']['good_percent'],

                'bad_percent' =>
                    $hasil['yolo_classification']['bad_percent'],

                'uncertain_count' =>
                    $hasil['yolo_classification']['uncertain_count'] ?? 0,

                'coverage_percent' =>
                    $hasil['yolo_classification']['coverage_percent'] ?? 0,

                'hasil_tahu_kg' =>
                    $hasil['random_forest_prediction']['hasil_tahu_kg'],

                'waktu_memasak_menit' =>
                    $hasil['random_forest_prediction']['waktu_memasak_menit'],

                'durasi_sebelumnya_menit' => null,
                'diterapkan' => false,

                'response_json' => $hasil,
            ]);
        }, 3);
    }
}
