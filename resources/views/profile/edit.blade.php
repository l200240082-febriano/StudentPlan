<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil mahasiswa · StudentPlan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Lora:wght@500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
</head>
<body>
    <main class="wrap">
        <header class="top">
            <a class="brand" href="{{ route('activities.index') }}">student<span>plan</span></a>
            <a class="button primary back" href="{{ route('activities.index') }}">Kembali ke jadwal</a>
        </header>

        <section class="profile-hero">
            <div class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</div>
            <div>
                <span class="eyebrow">Profil mahasiswa</span>
                <h1>{{ $user->name }}</h1>
                <p class="profile-email">{{ $user->email }}</p><p>Lengkapi profil kampusmu agar semua rencana kuliah tersusun dalam satu tempat.</p>
            </div>
        </section>

        @if (session('success'))
            <div class="flash" role="status">{{ session('success') }}</div>
        @endif

        <form class="profile-form" method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')

            <section class="card">
                <div class="section-heading">
                    <span class="section-icon" aria-hidden="true">01</span>
                    <div>
                        <h2>Informasi akun</h2>
                        <p>Nama dan email untuk akun StudentPlan.</p>
                    </div>
                </div>

                <div class="grid">
                    <div class="field">
                        <label for="name">Nama lengkap *</label>
                        <input id="name" name="name" value="{{ old('name', $user->name) }}" autocomplete="name" maxlength="100" required>
                        @error('name')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="field">
                        <label for="email">Email *</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" autocomplete="email" maxlength="255" required>
                        @error('email')<span class="error">{{ $message }}</span>@enderror
                    </div>

                </div>
            </section>

            <section class="card">
                <div class="section-heading">
                    <span class="section-icon" aria-hidden="true">02</span>
                    <div>
                        <h2>Informasi kampus</h2>
                        <p>Atur detail perkuliahanmu untuk melengkapi profil mahasiswa.</p>
                    </div>
                </div>

                <div class="grid">
                    <div class="field">
                        <label for="university">Universitas</label>
                        <input id="university" name="university" value="{{ old('university', $user->university) }}" maxlength="150" placeholder="Contoh: Universitas Indonesia">
                        @error('university')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="field">
                        <label for="faculty">Fakultas</label>
                        <input id="faculty" name="faculty" value="{{ old('faculty', $user->faculty) }}" maxlength="120" placeholder="Contoh: Fakultas Teknik">
                        @error('faculty')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="field">
                        <label for="study_program">Program studi</label>
                        <input id="study_program" name="study_program" value="{{ old('study_program', $user->study_program) }}" maxlength="120" placeholder="Contoh: Teknik Informatika">
                        @error('study_program')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="field">
                        <label for="semester">Semester</label>
                        <select id="semester" name="semester">
                            <option value="">Pilih semester</option>
                            @for ($semester = 1; $semester <= 14; $semester++)
                                <option value="{{ $semester }}" @selected((string) old('semester', $user->semester) === (string) $semester)>
                                    Semester {{ $semester }}
                                </option>
                            @endfor
                        </select>
                        @error('semester')<span class="error">{{ $message }}</span>@enderror
                    </div>
                </div>
            </section>

            <section class="card">
                <div class="section-heading">
                    <span class="section-icon" aria-hidden="true">03</span>
                    <div>
                        <h2>Tentang saya</h2>
                        <p>Tambahkan catatan singkat tentang dirimu.</p>
                    </div>
                </div>

                <div class="field">
                    <label for="bio">Deskripsi singkat</label>
                    <textarea id="bio" name="bio" rows="4" maxlength="500" placeholder="Ceritakan sedikit tentang dirimu">{{ old('bio', $user->bio) }}</textarea>
                    <span class="hint">Maksimal 500 karakter.</span>
                    @error('bio')<span class="error">{{ $message }}</span>@enderror
                </div>
            </section>

            <div class="actions">
                <a class="button" href="{{ route('activities.index') }}">Batal</a>
                <button class="button primary" type="submit">Simpan profil</button>
            </div>
        </form>
    </main>
</body>
</html>
