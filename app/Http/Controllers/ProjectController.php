<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function show($id)
    {
        // Simulasi data project (nanti bisa ambil dari DB kalau sudah ada)
        $projects = [
            1 => [
                'title' => 'Laravel Web',
                'description' => 'Website toko online Akun ML dengan Laravel.',
                'images' => [
                    asset('images/akunwebbb.png'),
                    asset('images/akunwebbb.png'),
                    asset('images/akunwebbb.png'),
                ],
            ],
            2 => [
                'title' => 'WordPress',
                'description' => 'Website untuk masjid menggunakan WordPress.',
                'images' => [
                    asset('images/masjid.png'),
                    asset('images/masjid.png'),
                    asset('images/masjid.png'),
                ],
            ],
            3 => [
                'title' => 'Portfolio Website',
                'description' => 'Website portofolio pribadi dengan Laravel & Tailwind.',
                'images' => [
                    asset('images/tampil.png'),
                    asset('images/tampil.png'),
                    asset('images/tampil.png'),
                ],
            ],
        ];

        $project = $projects[$id] ?? abort(404);

        return view('projects.show', compact('project'));
    }
}

