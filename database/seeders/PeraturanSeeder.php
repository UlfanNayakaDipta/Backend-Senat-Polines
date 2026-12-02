<?php

namespace Database\Seeders;

use App\Models\Peraturan;
use App\Models\PeriodeSenat;
use Illuminate\Database\Seeder;

class PeraturanSeeder extends Seeder
{
    public function run(): void
    {
        $periode = PeriodeSenat::firstOrCreate(
            ['nama_periode' => '2026–2030'],
            ['tanggal_mulai' => '2026-09-01', 'tanggal_selesai' => '2030-08-31']
        );

        $items = [
            [
                'nomor_sk' => 'KEP-SA/04/POLINES/2026',
                'judul' => 'Keputusan Senat Akademik tentang Penetapan Susunan Komisi I–V dan Badan Pekerja Periode 2026–2030',
                'kategori' => 'SK Pertimbangan',
                'tahap_pembentukan' => 'Disahkan',
                'file_dokumen' => 'peraturan/kep-sa-04-polines-2026-susunan-komisi.pdf',
                'tanggal_terbit' => '2026-09-10',
            ],
            [
                'nomor_sk' => 'PER-SA/01/POLINES/2026',
                'judul' => 'Peraturan Senat Akademik tentang Tata Tertib Persidangan dan Pengambilan Keputusan',
                'kategori' => 'Peraturan Senat',
                'tahap_pembentukan' => 'Disahkan',
                'file_dokumen' => 'peraturan/per-sa-01-polines-2026-tata-tertib.pdf',
                'tanggal_terbit' => '2026-09-15',
            ],
            [
                'nomor_sk' => 'STD-SA/01/POLINES/2026',
                'judul' => 'Standar Mutu Pembelajaran Vokasi dan Praktik Bengkel/Laboratorium (SPMI)',
                'kategori' => 'Standar & Pedoman',
                'tahap_pembentukan' => 'Disahkan',
                'file_dokumen' => 'peraturan/std-sa-01-polines-2026-standar-mutu-vokasi.pdf',
                'tanggal_terbit' => '2026-09-25',
            ],
            [
                'nomor_sk' => 'PER-SA/02/POLINES/2026',
                'judul' => 'Peraturan Senat Akademik tentang Kode Etik Dosen dan Integritas Akademik',
                'kategori' => 'Peraturan Senat',
                'tahap_pembentukan' => 'Disahkan',
                'file_dokumen' => 'peraturan/per-sa-02-polines-2026-kode-etik.pdf',
                'tanggal_terbit' => '2026-10-02',
            ],
            [
                'nomor_sk' => 'SK-PTG/07/POLINES/2026',
                'judul' => 'Surat Pertimbangan Senat Akademik atas Penyelarasan Kurikulum Pendidikan Vokasi Berbasis OBE 2026',
                'kategori' => 'SK Pertimbangan',
                'tahap_pembentukan' => 'Disahkan',
                'file_dokumen' => 'peraturan/sk-ptg-07-polines-2026-kurikulum-obe.pdf',
                'tanggal_terbit' => '2026-10-20',
            ],
            [
                'nomor_sk' => 'LPJ-SA/01/POLINES/2026',
                'judul' => 'Laporan Kinerja dan Pertanggungjawaban Tahunan Senat Akademik Polines Tahun Akademik 2025/2026',
                'kategori' => 'Laporan Tahunan',
                'tahap_pembentukan' => 'Disahkan',
                'file_dokumen' => 'peraturan/lpj-sa-01-polines-2026-laporan-tahunan.pdf',
                'tanggal_terbit' => '2026-10-30',
            ],
            [
                'nomor_sk' => 'SOP-SA/03/POLINES/2026',
                'judul' => 'Pedoman Penyusunan Naskah Akademik, Evaluasi Tugas Akhir, dan Uji Kemiripan Karya Ilmiah',
                'kategori' => 'SOP Akademik',
                'tahap_pembentukan' => 'Harmonisasi',
                'file_dokumen' => 'peraturan/sop-sa-03-polines-2026-pedoman-tugas-akhir.pdf',
                'tanggal_terbit' => '2026-11-05',
            ],
            [
                'nomor_sk' => 'RPER-SA/05/POLINES/2026',
                'judul' => 'Rancangan Peraturan Senat tentang Kebijakan Pembelajaran Hibrida Polines',
                'kategori' => 'Peraturan Senat',
                'tahap_pembentukan' => 'Draft',
                'file_dokumen' => 'peraturan/rper-sa-05-polines-2026-pembelajaran-hibrida.pdf',
                'tanggal_terbit' => '2026-11-28',
            ],
        ];

        foreach ($items as $item) {
            Peraturan::updateOrCreate(
                ['nomor_sk' => $item['nomor_sk']],
                [
                    'id_periode_senat' => $periode->id_periode_senat,
                    'judul' => $item['judul'],
                    'kategori' => $item['kategori'],
                    'tahap_pembentukan' => $item['tahap_pembentukan'],
                    'file_dokumen' => $item['file_dokumen'],
                    'tanggal_terbit' => $item['tanggal_terbit'],
                ]
            );
        }
    }
}
