<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PortfolioController extends Controller
{
    public function home()
    {
        $data = DB::table('tbl_data_pribadi')->first();
        return view('home', compact('data'));
    }

    public function about()
    {
        $data = DB::table('tbl_data_pribadi')->first();
        $pendidikan = DB::table('tbl_pendidikan')->get();
        $skills = DB::table('tbl_skill')->get();
        return view('about', compact('data', 'pendidikan', 'skills'));
    }

    public function contact()
    {
        $data = DB::table('tbl_data_pribadi')->first();
        return view('contact', compact('data'));
    }

    public function projects()
    {
        $data = DB::table('tbl_data_pribadi')->first();
        $proyek = DB::table('tbl_portofolio')->get();
        return view('projects', compact('data', 'proyek'));
    }

    public function storeContact(Request $request)
    {
        $request->validate([
            'nama'  => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'pesan' => 'required|string',
        ]);

        DB::table('tbl_kontak')->insert([
            'nama'       => $request->nama,
            'email'      => $request->email,
            'subjek'     => $request->subjek,
            'pesan'      => $request->pesan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('/contact')->with('success', 'Message sent successfully!');
    }
}