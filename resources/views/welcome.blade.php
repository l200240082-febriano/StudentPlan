<!doctype html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>StudentPlan — Atur hari, capai tujuan</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Lora:wght@500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/studentplan.css') }}">
    </head>
    <body>
        <main class="shell">
            <header class="top">
    <a class="brand" href="{{ route('activities.index') }}">student<span>plan</span><small>ruang kecil untuk rencana besarmu</small></a>
    <div class="header-actions">
        <span class="today">{{ now()->translatedFormat('l, d F Y') }}</span>
        <a class="profile-chip" href="{{ route('profile.edit') }}" aria-label="Buka profil {{ auth()->user()->name }}">
            <span class="profile-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
            <span class="profile-copy"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->email }}</small></span>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="logout-button" type="submit"><svg aria-hidden="true" viewBox="0 0 20 20"><path d="M8 3H4.5A1.5 1.5 0 0 0 3 4.5v11A1.5 1.5 0 0 0 4.5 17H8M12 14l4-4-4-4m4 4H7"/></svg>Keluar</button>
        </form>
    </div>
</header>
            @if (session('completion'))
    <div class="completion-toast" role="status" aria-live="polite">
        <span class="completion-mark" aria-hidden="true">✓</span>
        <span class="completion-copy">
            <strong>{{ session('completion.completed') ? 'Aktivitas selesai' : 'Aktivitas dikembalikan' }}</strong>
            <small>{{ session('completion.title') }}</small>
        </span>
        @if (session('completion.completed'))
            <form method="POST" action="{{ route('activities.toggle', session('completion.id')) }}">
                @csrf
                @method('PATCH')
                <button class="undo-button" type="submit">Urungkan</button>
            </form>
        @endif
    </div>
@elseif (session('success'))
    <div class="flash" role="status">{{ session('success') }}</div>
@endif
            <section class="welcome">
                <div>
                    <div class="eyebrow">Rencanakan dengan tenang
                    </div>
                    <h1>Hai, {{ auth()->user()->name }}! Siap atur harimu?
                    </h1>
                    <p>Satu tempat untuk semua hal penting dalam kehidupan kampusmu.
                    </p>
                </div>
                <button class="primary" onclick="openCreate()">+ &nbsp;Tambah aktivitas</button>
            </section>
            <section class="stats">
                <div class="stat">
                    <div class="statlabel">Semua aktivitas
                    </div>
                    <div class="statnum">{{ $total }}<em>tercatat</em>
                    </div>
                </div>
                <div class="stat">
                    <div class="statlabel">Perlu perhatian · 48 jam
                    </div>
                    <div class="statnum">{{ $upcoming }}<em>mendekat</em>
                    </div>
                </div>
                <div class="stat">
                    <div class="statlabel">Sudah diselesaikan
                    </div>
                    <div class="statnum">{{ $done }}<em>dari {{ $total }}</em>
                    </div>
                </div>
            </section>
            <div class="content">
                <section class="panel">
                    <div class="panelhead">
                        <h2>Daftar aktivitas
                        </h2><span class="count">{{ $activities->count() }} aktivitas</span>
                    </div>
                    <section class="activity-progress" aria-label="Progres aktivitas selesai">
                        <div class="activity-progress-copy">
                            <span class="activity-progress-label">Progres selesai</span>
                            <strong>{{ $done }} <small>dari {{ $total }} aktivitas</small></strong>
                        </div>
                        <span class="activity-progress-percent">{{ $total ? round($done/$total*100) : 0 }}%</span>
                        <div class="activity-progress-track" role="progressbar" aria-label="Aktivitas terselesaikan" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $total ? round($done/$total*100) : 0 }}">
                            <i style="width:{{ $total ? round($done/$total*100) : 0 }}%"></i>
                        </div>
                    </section>
                    <form class="filters" method="GET">
                        <input type="search" name="q" placeholder="Cari aktivitas..." value="{{ request('q') }}">
                        <select name="category">
                            <option value="">Semua kategori</option>
                            @foreach (['Tugas', 'Kuliah', 'Organisasi', 'Praktikum', 'Janji temu', 'Lainnya'] as $cat)
                                <option @selected(request('category') === $cat)>{{ $cat }}</option>
                            @endforeach
                        </select>
                        <input aria-label="Filter tanggal" type="date" name="date" value="{{ request('date') }}">
                        <select name="status" aria-label="Filter status">
                        <option value="">Semua status</option>
                        <option value="active" @selected(request('status')==='active')>Belum selesai</option>
                        <option value="done" @selected(request('status')==='done')>Selesai</option>
                        </select>
                        <button type="submit">Terapkan</button>
                        @if (request()->hasAny(['q', 'category', 'date', 'status']))
                            <a href="{{ route('activities.index') }}">Reset</a>
                        @endif
                    </form>
                    @forelse ($activities as $activity)
                        <article class="activity {{ session('completion.completed') && (int) session('completion.id') === $activity->id ? 'just-completed' : '' }}">
                            <form method="POST" action="{{ route('activities.toggle', $activity) }}">
                                @csrf
                                @method('PATCH')
                                <button
                                    class="check {{ $activity->is_done ? 'done' : '' }}"
                                    aria-label="{{ $activity->is_done ? 'Tandai belum selesai' : 'Tandai selesai' }}"
                                >@if ($activity->is_done)&#10003;@endif</button>
                            </form>
                            <div class="activity-main">
                                <div class="activity-title {{ $activity->is_done ? 'isdone' : '' }}">{{ $activity->title }}</div>
                                <div class="meta">
                                    <span class="badge">{{ $activity->category }}</span>
                                    <span class="badge priority-{{ $activity->priority }}">{{ $activity->priority }}</span>
                                    @if ($activity->due_at)
                                        <span class="badge {{ $activity->urgency === 'Terlambat' ? 'urgent' : ($activity->urgency === 'Segera' ? 'soon' : '') }}">
                                            {{ $activity->urgency === 'Terlambat' ? 'Terlambat' : ($activity->urgency === 'Segera' ? 'Segera · ' : 'Deadline · ').$activity->due_at->translatedFormat('d M, H:i') }}
                                        </span>
                                    @endif
                                </div>
                                @if ($activity->description)
                                    <div class="meta">{{ $activity->description }}</div>
                                @endif
                            </div>
                            <div class="rowactions">
                                <button class="iconbtn" type="button" onclick="editActivity({{ Js::from($activity) }})" title="Edit">Edit</button>
                                <form method="POST" action="{{ route('activities.destroy', $activity) }}" onsubmit="return confirm('Hapus aktivitas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="iconbtn" title="Hapus">Hapus</button>
                                </form>
                            </div>
                        </article>
                    @empty
                        <div class="empty">
                            <strong>Belum ada aktivitas di sini</strong>
                            Tambahkan tugas atau kegiatan supaya semua rencanamu tercatat.
                        </div>
                    @endforelse
                </section>
                <aside class="panel side">
                    <div>
                        <h3>Rencana lebih ringan
                        </h3>
                        <div class="tip">
                            <b>Mulai dari yang penting</b>
                            <p>Beri prioritas tinggi pada tugas dengan deadline dekat agar mudah terlihat.
                            </p>
                        </div>
                        <div class="tip">
                            <b>Catat selagi ingat</b>
                            <p>Masukkan kuliah, praktikum, rapat, dan janji temu di satu daftar.
                            </p>
                        </div>
                    </div>
                    <section class="week-agenda" aria-labelledby="week-agenda-title">
                        <div class="week-heading">
                            <div><h3 id="week-agenda-title">Agenda 7 hari</h3><p>Yang perlu kamu siapkan</p></div>
                            <span class="week-count">{{ $weekActivities->count() }}</span>
                        </div>
                        @forelse ($weekActivities as $weekActivity)
                            @php($agendaAt = $weekActivity->starts_at ?? $weekActivity->due_at)
                            <article class="week-item">
                                <div class="week-date"><span>{{ $agendaAt->translatedFormat('D') }}</span><strong>{{ $agendaAt->format('d') }}</strong></div>
                                <div class="week-item-copy">
                                    <strong>{{ $weekActivity->title }}</strong>
                                    <small>{{ $weekActivity->category }} · {{ $weekActivity->starts_at ? 'Jadwal' : 'Deadline' }} · {{ $agendaAt->translatedFormat('d M, H:i') }}</small>
                                </div>
                            </article>
                        @empty
                            <p class="week-empty">Belum ada agenda untuk 7 hari ke depan. Waktunya sedikit lebih lega.</p>
                        @endforelse
                    </section>                </aside>
            </div>
            <footer class="footnote">StudentPlan · sedikit lebih teratur, satu hari pada satu waktu.
            </footer>
        </main>
        <div class="modal" id="activityModal" onclick="if(event.target===this)closeModal()">
            <section class="dialog">
                <div class="dialogtop">
                    <h2 id="formTitle">Tambah aktivitas
                    </h2>
                    <button class="close" type="button" onclick="closeModal()">&times;</button>
                </div>
                @if ($errors->any())
                    <p class="error">
                        Data belum tersimpan: {{ $errors->first() }} Periksa kembali formulir; isian deadline tetap tersimpan.
                    </p>
                @endif
                <form
                    id="activityForm"
                    data-mode="{{ $editingActivity ? 'edit' : 'create' }}"
                    data-store-url="{{ route('activities.store') }}"
                    data-has-errors="{{ $errors->any() ? 'true' : 'false' }}"
                    method="POST"
                    action="{{ $editingActivity ? route('activities.update', $editingActivity) : route('activities.store') }}"
                >
                    @csrf
                    <input type="hidden" name="_method" id="formMethod" value="{{ $editingActivity ? 'PUT' : 'POST' }}">
                    <input type="hidden" name="_activity_id" id="activityId" value="{{ old('_activity_id', $editingActivity?->id) }}">
                    <div class="formgrid">
                        <div class="field full">
                            <label>Nama aktivitas</label>
                            <input name="title" id="title" value="{{ old('title', $editingActivity?->title) }}" required maxlength="120" placeholder="Contoh: Kumpulkan laporan praktikum">
                        </div>
                        <div class="field">
                            <label>Kategori</label>
                            <select name="category" id="category" required>
                                @foreach (['Tugas', 'Kuliah', 'Organisasi', 'Praktikum', 'Janji temu', 'Lainnya'] as $category)
                                    <option value="{{ $category }}" @selected(old('category', $editingActivity?->category ?? 'Tugas') === $category)>
                                        {{ $category }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label>Prioritas</label>
                            <select name="priority" id="priority">
                                <option @selected(old('priority', $editingActivity?->priority ?? 'Normal') === 'Normal')>Normal</option>
                                <option @selected(old('priority', $editingActivity?->priority) === 'Tinggi')>Tinggi</option>
                                <option @selected(old('priority', $editingActivity?->priority) === 'Rendah')>Rendah</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Waktu kegiatan</label>
                            <div class="datecontrol">
                                <input type="datetime-local" name="starts_at" id="starts_at" value="{{ old('starts_at', $editingActivity?->starts_at?->format('Y-m-d\\TH:i')) }}">
                                <p class="datehelp">Atur tanggal dan waktu kegiatan di sini.</p>
                                <button type="button" class="dateok" data-confirm-for="starts_at">Oke</button>
                            </div>
                        </div>
                        <div class="field">
                            <label>Deadline</label>
                            <div class="datecontrol">
                                <input type="datetime-local" name="due_at" id="due_at" value="{{ old('due_at', $editingActivity?->due_at?->format('Y-m-d\\TH:i')) }}">
                                <p class="datehelp">Atur tanggal dan waktu deadline di sini.</p>
                                <button type="button" class="dateok" data-confirm-for="due_at">Oke</button>
                            </div>
                        </div>
                        <div class="field full">
                            <label>Catatan (opsional)</label>
                            <textarea name="description" id="description" rows="3" maxlength="1000" placeholder="Lokasi, bahan yang perlu disiapkan, atau detail lain">{{ old('description', $editingActivity?->description) }}</textarea>
                        </div>
                    </div>
                    <div class="submitrow">
                        <button type="button" class="secondary" onclick="closeModal()">Batal</button>
                        <button class="primary">Simpan aktivitas</button>
                    </div>
                </form>
            </section>
        </div>
        <script src="{{ asset('js/studentplan.js') }}" defer></script>
    </body>
</html>
