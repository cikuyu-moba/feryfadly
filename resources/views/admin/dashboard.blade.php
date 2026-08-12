@extends('layouts.app')

@section('title', 'Admin Dashboard | CMS Personal Website')

@section('content')
<div class="admin-layout">
    <!-- Admin Header -->
    <div class="admin-header">
        <h1>CMS Website Personal</h1>
        <div style="display: flex; align-items: center; gap: 1.5rem;">
            <span style="color: rgba(255,255,255,0.8); font-weight: 500;">
                <i class="fa-solid fa-user-tie"></i> {{ Auth::user()->name }}
            </span>
            <a href="{{ route('home') }}" target="_blank" style="color: var(--accent-color); font-weight: 600;"><i class="fa-solid fa-globe"></i> Lihat Web</a>
            <form action="{{ route('admin.logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" style="background: none; border: none; color: #ff6b6b; font-weight: 600; cursor: pointer;"><i class="fa-solid fa-power-off"></i> Keluar</button>
            </form>
        </div>
    </div>

    <!-- Admin Content -->
    <div class="admin-container">
        
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul style="margin: 0; padding-left: 1.25rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Profile Settings Card -->
        <div class="admin-section-card">
            <h2><i class="fa-solid fa-user-edit text-accent"></i> Edit Informasi Profil Diri</h2>
            <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
                    <div>
                        <div class="form-group">
                            <label for="name">Nama Lengkap</label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $profile->name) }}" required>
                        </div>
                        <div class="form-group">
                            <label for="title">Gelar / Jabatan Profesional</label>
                            <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $profile->title) }}" required>
                        </div>
                        <div class="form-group">
                            <label for="about_me">Tentang Saya / Deskripsi Ringkas</label>
                            <textarea name="about_me" id="about_me" rows="6" class="form-control">{{ old('about_me', $profile->about_me) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="photo">Foto Profil Baru (Maks 2MB)</label>
                            <input type="file" name="photo" id="photo" class="form-control" accept="image/*">
                            @if($profile->photo_path)
                                <div style="margin-top: 1rem;">
                                    <p style="font-size: 0.85rem; color: var(--text-muted);">Foto saat ini:</p>
                                    <img src="{{ asset($profile->photo_path) }}" class="preview-thumbnail">
                                </div>
                            @endif
                        </div>
                    </div>
                    <div>
                        <div class="form-group">
                            <label for="email">Email Kontak</label>
                            <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $profile->email) }}">
                        </div>
                        <div class="form-group">
                            <label for="phone">Telepon / WhatsApp</label>
                            <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $profile->phone) }}">
                        </div>
                        <div class="form-group">
                            <label for="office_address">Alamat Kantor Jasa</label>
                            <textarea name="office_address" id="office_address" rows="3" class="form-control">{{ old('office_address', $profile->office_address) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="instagram_url">Link Profil Instagram</label>
                            <input type="url" name="instagram_url" id="instagram_url" class="form-control" value="{{ old('instagram_url', $profile->instagram_url) }}">
                        </div>
                        <div class="form-group">
                            <label for="company_url">Link Web Perusahaan</label>
                            <input type="url" name="company_url" id="company_url" class="form-control" value="{{ old('company_url', $profile->company_url) }}">
                        </div>
                    </div>
                </div>
                <div style="margin-top: 2rem; text-align: right;">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan Profil</button>
                </div>
            </form>
        </div>

        <!-- Ganti Password Card -->
        <div class="admin-section-card">
            <h2><i class="fa-solid fa-key text-accent"></i> Ganti Password Admin</h2>
            <form action="{{ route('admin.password.update') }}" method="POST">
                @csrf
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
                    <div>
                        <div class="form-group">
                            <label for="current_password">Password Sekarang</label>
                            <div style="position: relative;">
                                <input type="password" name="current_password" id="current_password" class="form-control" style="padding-right: 2.75rem;" required>
                                <button type="button" class="toggle-password" data-target="current_password" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: var(--text-muted); font-size: 1.1rem; padding: 0.25rem;">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="new_password">Password Baru</label>
                            <div style="position: relative;">
                                <input type="password" name="new_password" id="new_password" class="form-control" style="padding-right: 2.75rem;" required>
                                <button type="button" class="toggle-password" data-target="new_password" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: var(--text-muted); font-size: 1.1rem; padding: 0.25rem;">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="new_password_confirmation">Konfirmasi Password Baru</label>
                            <div style="position: relative;">
                                <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-control" style="padding-right: 2.75rem;" required>
                                <button type="button" class="toggle-password" data-target="new_password_confirmation" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: var(--text-muted); font-size: 1.1rem; padding: 0.25rem;">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div style="margin-top: 2rem; text-align: right;">
                    <button type="submit" class="btn btn-primary">Perbarui Password</button>
                </div>
            </form>
        </div>

        <!-- Instagram Feed Management Card -->
        <div class="admin-section-card">
            <h2><i class="fa-brands fa-instagram text-accent"></i> Kelola Manual Preview Instagram (3 Postingan)</h2>
            <p style="color: var(--text-muted); margin-bottom: 2rem; font-size: 0.95rem;">
                Tuliskan URL postingan Instagram dan unggah gambar tangkapan layar (screenshot) postingan Anda di sini untuk memunculkannya di halaman depan.
            </p>
            
            <form action="{{ route('admin.instagram.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="ig-admin-grid">
                    @foreach($instagramPosts as $index => $post)
                        <div class="ig-admin-item">
                            <h3 style="font-size: 1.1rem; margin-bottom: 1rem; color: var(--primary-color);">Postingan #{{ $index + 1 }}</h3>
                            <input type="hidden" name="posts[{{ $index }}][id]" value="{{ $post->id }}">
                            
                            <div class="form-group">
                                <label for="post_url_{{ $index }}">URL Postingan Instagram</label>
                                <input type="url" name="posts[{{ $index }}][post_url]" id="post_url_{{ $index }}" class="form-control" value="{{ old('posts.'.$index.'.post_url', $post->post_url) }}" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="caption_{{ $index }}">Caption Singkat</label>
                                <textarea name="posts[{{ $index }}][caption]" id="caption_{{ $index }}" rows="3" class="form-control">{{ old('posts.'.$index.'.caption', $post->caption) }}</textarea>
                            </div>
                            
                            <div class="form-group">
                                <label for="image_{{ $index }}">Unggah Gambar Baru (Maks 2MB)</label>
                                <input type="file" name="posts[{{ $index }}][image]" id="image_{{ $index }}" class="form-control" accept="image/*">
                                <div style="margin-top: 1rem;">
                                    <p style="font-size: 0.85rem; color: var(--text-muted);">Gambar saat ini:</p>
                                    @if($post->image_path)
                                        @if(str_starts_with($post->image_path, 'http'))
                                            <img src="{{ $post->image_path }}" class="preview-thumbnail">
                                        @else
                                            <img src="{{ asset($post->image_path) }}" class="preview-thumbnail">
                                        @endif
                                    @else
                                        <p style="font-size: 0.85rem; color: red;">Belum ada gambar</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div style="margin-top: 2.5rem; text-align: right;">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan Instagram</button>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            const icon = this.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });
</script>
@endsection
