<!DOCTYPE html>
<html>
<head>
    <title>Edit Profil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Edit Biodata</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf 
                            
                            <div class="mb-3">
                                <label class="form-label">Foto Profil</label>
                                <input type="file" name="photo" class="form-control">
                                <small class="text-muted">Biarkan kosong jika tidak ingin mengubah foto.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control" value="{{ $personalData->name ?? '' }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Judul / Pekerjaan</label>
                                <input type="text" name="title" class="form-control" value="{{ $personalData->title ?? '' }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ $personalData->email ?? '' }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tentang Saya (Summary)</label>
                                <textarea name="summary" class="form-control" rows="4">{{ $personalData->summary ?? '' }}</textarea>
                            </div>

                            <hr class="my-4">
                            <h5 class="mb-3 text-primary">Informasi Kontak & Pribadi</h5>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">No. Telepon</label>
                                    <input type="text" name="phone" class="form-control" value="{{ $personalData->phone ?? '' }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tanggal Lahir</label>
                                    <input type="text" name="birth_date" class="form-control" placeholder="Contoh: 6 Oktober 2005" value="{{ $personalData->birth_date ?? '' }}">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <textarea name="address" class="form-control" rows="2">{{ $personalData->address ?? '' }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Kewarganegaraan</label>
                                <input type="text" name="nationality" class="form-control" value="{{ $personalData->nationality ?? '' }}">
                            </div>

                            <hr class="my-4">
                            <h5 class="mb-3 text-primary">Social Media</h5>

                            <div class="mb-3">
                                <label class="form-label">LinkedIn</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fab fa-linkedin"></i></span>
                                    <input type="text" name="linkedin" class="form-control" placeholder="linkedin.com/in/username" value="{{ $personalData->linkedin ?? '' }}">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">GitHub</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fab fa-github"></i></span>
                                    <input type="text" name="github" class="form-control" placeholder="github.com/username" value="{{ $personalData->github ?? '' }}">
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('home') }}" class="btn btn-secondary">Batal</a>
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>