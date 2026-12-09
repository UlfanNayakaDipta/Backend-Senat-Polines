<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class BeritaController extends CrudController
{
    protected string $model = Berita::class;
    protected array $with = ['user'];

    protected function rules(?int $id = null): array
    {
        return [
            'id_user' => ['required','exists:users,id_user'],
            'judul' => ['required','string','max:255'],
            'kategori' => ['nullable','string','max:100'],
            'ringkasan' => ['nullable','string','max:1000'],
            'isi' => ['required','string'],
            'gambar' => ['nullable','string','max:2048'],
            'galeri' => ['nullable','array','max:12'],
            'galeri.*' => ['required','string','max:2048','url:http,https'],
            'lampiran' => ['nullable','array','max:12'],
            'lampiran.*.name' => ['required','string','max:255'],
            'lampiran.*.url' => ['required','string','max:2048','url:http,https'],
            'tanggal_publish' => ['nullable','date'],
        ];
    }

    #[OA\Get(
        path: '/berita',
        summary: 'Daftar Berita Senat Akademik',
        tags: ['Berita'],
        responses: [
            new OA\Response(response: 200, description: 'Daftar berita terpaginasi')
        ]
    )]
    public function index()
    {
        return parent::index();
    }

    #[OA\Post(
        path: '/berita',
        summary: 'Publikasi Berita Baru',
        tags: ['Berita'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['id_user', 'judul', 'isi'],
                properties: [
                    new OA\Property(property: 'id_user', type: 'integer', example: 1),
                    new OA\Property(property: 'judul', type: 'string', example: 'Sosialisasi Kebijakan Baru Kurikulum Terapan Polines'),
                    new OA\Property(property: 'isi', type: 'string', example: 'Senat Akademik menyelenggarakan sosialisasi kebijakan penyesuaian kurikulum...'),
                    new OA\Property(property: 'gambar', type: 'string', nullable: true),
                    new OA\Property(property: 'galeri', type: 'array', items: new OA\Items(type: 'string')),
                    new OA\Property(
                        property: 'lampiran',
                        type: 'array',
                        items: new OA\Items(
                            type: 'object',
                            required: ['name', 'url'],
                            properties: [
                                new OA\Property(property: 'name', type: 'string', example: 'Risalah Sidang'),
                                new OA\Property(property: 'url', type: 'string', format: 'uri', example: 'https://example.test/risalah.pdf'),
                            ]
                        )
                    ),
                    new OA\Property(property: 'tanggal_publish', type: 'string', format: 'date', example: '2026-10-28')
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Berita berhasil dipublikasikan'),
            new OA\Response(response: 422, description: 'Validasi gagal')
        ]
    )]
    public function store(Request $request)
    {
        return parent::store($request);
    }

    #[OA\Get(
        path: '/berita/{id}',
        summary: 'Detail Berita',
        tags: ['Berita'],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 200, description: 'Detail berita'),
            new OA\Response(response: 404, description: 'Berita tidak ditemukan')
        ]
    )]
    public function show($id)
    {
        return parent::show($id);
    }

    #[OA\Put(
        path: '/berita/{id}',
        summary: 'Perbarui Berita',
        tags: ['Berita'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'judul', type: 'string'),
                    new OA\Property(property: 'isi', type: 'string'),
                    new OA\Property(property: 'gambar', type: 'string'),
                    new OA\Property(property: 'galeri', type: 'array', items: new OA\Items(type: 'string')),
                    new OA\Property(
                        property: 'lampiran',
                        type: 'array',
                        items: new OA\Items(
                            type: 'object',
                            required: ['name', 'url'],
                            properties: [
                                new OA\Property(property: 'name', type: 'string', example: 'Risalah Sidang'),
                                new OA\Property(property: 'url', type: 'string', format: 'uri', example: 'https://example.test/risalah.pdf'),
                            ]
                        )
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Berita berhasil diperbarui')
        ]
    )]
    public function update(Request $request, $id)
    {
        return parent::update($request, $id);
    }

    #[OA\Delete(
        path: '/berita/{id}',
        summary: 'Hapus Berita',
        tags: ['Berita'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 204, description: 'Berita berhasil dihapus')
        ]
    )]
    public function destroy($id)
    {
        return parent::destroy($id);
    }
}
