<?php

namespace App\Http\Controllers;

use App\Models\PersonalData; // 1. Import Model
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // 2. Import Storage untuk foto

class PersonalDataController extends Controller
{
    public function index()
    {
        // Cek apakah data sudah ada di Database
        $personalData = PersonalData::first();

        // JIKA DATABASE KOSONG (Belum ada data sama sekali)
        // Kita buat data otomatis menggunakan data lama kamu
        if (!$personalData) {
            $personalData = PersonalData::create([
                'name' => 'Salsabila Ramadhani Gusmi',
                'title' => 'Industrial Informatics Engineering Student',
                'email' => 'salsa@gmail.com',
                'summary' => 'Passionate software engineer with 5+ years of experience in web development...',
                // Field lain biarkan default/null dulu
            ]);
        }

        // Data tambahan yang masih berbentuk Array (karena belum masuk database)
        // Kita "tempelkan" manual agar tidak error di View
        $skills = ['Laravel', 'PHP', 'JavaScript', 'Vue.js', 'React', 'MySQL', 'PostgreSQL', 'Git', 'Docker', 'AWS'];
        
        $experience = [
            [
                'position' => 'Senior Web Developer',
                'company' => 'Tech Solutions Inc.',
                'period' => 'Jan 2022 - Present',
                'description' => 'Lead development of customer-facing applications...'
            ],
            // ... tambahkan array experience lainnya di sini jika perlu
        ];

        $education = [
            [
                'degree' => 'Bachelor of Science in Computer Science',
                'institution' => 'University of Technology',
                'period' => '2014 - 2018',
                'description' => 'Graduated with honors...'
            ]
        ];

        // Gabungkan data database dengan data array statis untuk dikirim ke View
        // Kita ubah object database menjadi array agar cocok dengan kodemu sebelumnya
        $data = $personalData->toArray();
        $data['skills'] = $skills;
        $data['experience'] = $experience;
        $data['education'] = $education;
        
        // Kirim sebagai variabel $personalData agar view tidak perlu diubah banyak
        return view('personal-data.index', ['personalData' => $data]);
    }

    // MENAMPILKAN FORM EDIT
    public function edit()
    {
        $personalData = PersonalData::first();
        return view('edit', compact('personalData'));
    }

    // MENYIMPAN PERUBAHAN (UPDATE)
    public function update(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'name' => 'required',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // 2. Ambil Data
        $data = PersonalData::first();
        if (!$data) {
            $data = new PersonalData();
        }
        
        // 3. Cek Upload Foto
        if ($request->hasFile('photo')) {
            // Hapus foto lama jika ada
            if ($data->photo_path && Storage::exists('public/' . $data->photo_path)) {
                Storage::delete('public/' . $data->photo_path);
            }
            // Simpan foto baru
            $path = $request->file('photo')->store('photos', 'public');
            $data->photo_path = $path;
        }

        // 4. Update Data Teks
        $data->name = $request->name;
        $data->title = $request->title;
        $data->email = $request->email;
        $data->summary = $request->summary;
        $data->phone = $request->phone;
        $data->address = $request->address;
        $data->birth_date = $request->birth_date;
        $data->nationality = $request->nationality;
        $data->linkedin = $request->linkedin;
        $data->github = $request->github;
        
        $data->save();

        return redirect()->route('home')->with('success', 'Data berhasil diupdate!');
    }
}