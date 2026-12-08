<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Card;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;

class AbsensiService
{
    /**
     * Proses satu kali tap kartu.
     *
     * Hasil "jenis":
     *  - datang        : tap pertama hari ini
     *  - pulang        : tap setelah jam pulang
     *  - sudah_datang  : tap ulang terlalu cepat (dobel tap)
     *  - belum_pulang  : tap ulang sebelum jam pulang
     *  - sudah_pulang  : sudah absen pulang hari ini
     */
    public function tap(Card $card, string $sumber, ?Carbon $waktu = null): array
    {
        $waktu ??= now();
        $student = $card->student;
        $hariIni = $waktu->toDateString();
        $jam = $waktu->format('H:i');
        $jamMasuk = $this->jam(config('absensi.jam_masuk'));
        $jamPulang = $this->jam(config('absensi.jam_pulang'));

        $absen = Attendance::firstOrNew([
            'student_id' => $student->id,
            'date' => $hariIni,
        ]);

        // 1) Tap pertama hari ini -> DATANG
        if (! $absen->check_in_at) {
            $absen->fill([
                'check_in_at' => $waktu,
                'status' => $jam > $jamMasuk ? 'terlambat' : 'hadir',
                'check_in_source' => $sumber,
            ]);

            try {
                $absen->save();
            } catch (QueryException) {
                // Dua alat menerima tap yang sama hampir bersamaan: baris sudah dibuat alat lain.
                $tercatat = Attendance::where('student_id', $student->id)->where('date', $hariIni)->first();

                return $this->hasil('sudah_datang', 'Absen datang sudah tercatat.', $card, $tercatat ?? $absen);
            }

            $pesan = $absen->status === 'terlambat'
                ? "Absen datang {$jam} (terlambat)."
                : "Absen datang {$jam}. Selamat belajar!";

            return $this->hasil('datang', $pesan, $card, $absen);
        }

        // 2) Sudah pulang
        if ($absen->check_out_at) {
            return $this->hasil('sudah_pulang', 'Sudah absen pulang jam '.$absen->check_out_at->format('H:i').'.', $card, $absen);
        }

        // 3) Dobel tap
        if ($absen->check_in_at->diffInMinutes($waktu) < config('absensi.jeda_menit')) {
            return $this->hasil('sudah_datang', 'Sudah absen datang jam '.$absen->check_in_at->format('H:i').'.', $card, $absen);
        }

        // 4) Belum waktunya pulang
        if ($jam < $jamPulang) {
            return $this->hasil('belum_pulang', "Belum jam pulang ({$jamPulang}).", $card, $absen);
        }

        // 5) PULANG
        $absen->update([
            'check_out_at' => $waktu,
            'check_out_source' => $sumber,
        ]);

        return $this->hasil('pulang', "Absen pulang {$jam}. Hati-hati di jalan!", $card, $absen);
    }

    /** "7:00" atau "07.00" -> "07:00", supaya perbandingan jam selalu benar. */
    private function jam(string $nilai): string
    {
        return Carbon::createFromTimeString(str_replace('.', ':', trim($nilai)))->format('H:i');
    }

    private function hasil(string $jenis, string $pesan, Card $card, Attendance $absen): array
    {
        $student = $card->student;

        return [
            'ok' => in_array($jenis, ['datang', 'pulang'], true),
            'jenis' => $jenis,
            'pesan' => $pesan,
            'siswa' => [
                'nama' => $student->name,
                'nis' => $student->nis,
                'kelas' => $student->kelas,
                'inisial' => $student->initials(),
                'foto' => $student->photoUrl(),
            ],
            'absen' => [
                'tanggal' => $absen->date,
                'datang' => $absen->check_in_at?->format('H:i'),
                'pulang' => $absen->check_out_at?->format('H:i'),
                'status' => $absen->status,
            ],
        ];
    }
}
