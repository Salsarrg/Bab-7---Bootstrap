<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Personal Data - {{ $personalData['name'] ?? 'My Profile' }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .profile-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px 10px 0 0;
        }
        .profile-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
        .skill-badge {
            display: inline-block;
            background-color: #e9ecef;
            color: #495057;
            padding: 0.375rem 0.75rem;
            border-radius: 20px;
            margin: 0.25rem;
            font-size: 0.875rem;
            font-weight: 500;
        }
        .section-title {
            position: relative;
            padding-bottom: 0.5rem;
            margin-bottom: 1.5rem;
            font-weight: bold;
            color: #444;
        }
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .timeline-item {
            position: relative;
            padding-left: 2rem;
            margin-bottom: 2rem;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: 0.5rem;
            top: 0.5rem;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            z-index: 1;
        }
        .timeline-item::after {
            content: '';
            position: absolute;
            left: 0.85rem;
            top: 0.5rem;
            width: 2px;
            height: 100%;
            background: #dee2e6;
        }
        .timeline-item:last-child::after {
            display: none;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                
                <div class="card profile-card position-relative">
                    
                    <div class="position-absolute top-0 end-0 p-3" style="z-index: 10;">
                        <a href="{{ route('profile.edit') }}" class="btn btn-light btn-sm shadow-sm text-primary fw-bold">
                            <i class="fas fa-pen me-1"></i> Edit Profil
                        </a>
                    </div>

                    <div class="profile-header p-4">
                        <div class="row align-items-center">
                            <div class="col-md-2 text-center mb-3 mb-md-0">
                                @if(isset($personalData['photo_path']) && $personalData['photo_path'])
                                    <img src="{{ asset('storage/' . $personalData['photo_path']) }}" 
                                         class="rounded-circle border border-3 border-white shadow" 
                                         style="width: 120px; height: 120px; object-fit: cover;">
                                @else
                                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center border border-3 border-white shadow" 
                                         style="width: 120px; height: 120px;">
                                        <span class="display-4 text-secondary fw-bold">
                                            {{ substr($personalData['name'] ?? 'User', 0, 2) }}
                                        </span>
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-10">
                                <h1 class="mb-1">{{ $personalData['name'] ?? 'Nama Belum Diisi' }}</h1>
                                <h4 class="mb-2 opacity-75">{{ $personalData['title'] ?? 'Web Developer' }}</h4>
                                <p class="mb-0">{{ $personalData['summary'] ?? 'Silakan isi deskripsi diri Anda melalui tombol edit.' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        
                        <div class="row mb-5">
                            <div class="col-md-12">
                                <h3 class="section-title">Contact Information</h3>
                                <div class="row">
                                    <div class="col-md-6">
                                        <ul class="list-unstyled">
                                            <li class="mb-2"><i class="fas fa-envelope me-2 text-primary"></i><strong>Email:</strong> {{ $personalData['email'] ?? '-' }}</li>
                                            <li class="mb-2"><i class="fas fa-phone me-2 text-primary"></i><strong>Phone:</strong> {{ $personalData['phone'] ?? '-' }}</li>
                                            <li class="mb-2"><i class="fas fa-birthday-cake me-2 text-primary"></i><strong>Date of Birth:</strong> {{ $personalData['birth_date'] ?? '-' }}</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <ul class="list-unstyled">
                                            <li class="mb-2"><i class="fas fa-map-marker-alt me-2 text-primary"></i><strong>Address:</strong> {{ $personalData['address'] ?? '-' }}</li>
                                            <li class="mb-2"><i class="fas fa-globe me-2 text-primary"></i><strong>Nationality:</strong> {{ $personalData['nationality'] ?? '-' }}</li>
                                            <li class="mb-2"><i class="fab fa-linkedin me-2 text-primary"></i><strong>LinkedIn:</strong> {{ $personalData['linkedin'] ?? '-' }}</li>
                                            <li class="mb-2"><i class="fab fa-github me-2 text-primary"></i><strong>GitHub:</strong> {{ $personalData['github'] ?? '-' }}</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-5">
                            <div class="col-md-12">
                                <h3 class="section-title">Skills & Expertise</h3>
                                <div>
                                    @if(isset($personalData['skills']) && is_array($personalData['skills']))
                                        @foreach($personalData['skills'] as $skill)
                                            <span class="skill-badge">{{ $skill }}</span>
                                        @endforeach
                                    @else
                                        <p class="text-muted">Belum ada data skill.</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="row mb-5">
                            <div class="col-md-12">
                                <h3 class="section-title">Work Experience</h3>
                                @if(isset($personalData['experience']) && is_array($personalData['experience']))
                                    @foreach($personalData['experience'] as $exp)
                                        <div class="timeline-item">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <h5 class="mb-0 fw-bold">{{ $exp['position'] }}</h5>
                                                    <p class="text-muted mb-1 fw-semibold">{{ $exp['company'] }}</p>
                                                    <p class="text-primary mb-2 small"><i class="far fa-calendar-alt me-1"></i> {{ $exp['period'] }}</p>
                                                    <p class="mb-0 text-secondary">{{ $exp['description'] }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <h3 class="section-title">Education</h3>
                                @if(isset($personalData['education']) && is_array($personalData['education']))
                                    @foreach($personalData['education'] as $edu)
                                        <div class="timeline-item">
                                            <div>
                                                <h5 class="mb-0 fw-bold">{{ $edu['degree'] }}</h5>
                                                <p class="text-muted mb-1 fw-semibold">{{ $edu['institution'] }}</p>
                                                <p class="text-primary mb-2 small"><i class="far fa-calendar-alt me-1"></i> {{ $edu['period'] }}</p>
                                                <p class="mb-0 text-secondary">{{ $edu['description'] }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>

                    </div> </div> </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>