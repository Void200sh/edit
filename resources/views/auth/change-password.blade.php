@extends('layouts.admin')

@section('title', 'Ganti Password')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4 animate-fade-in">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-key text-danger"></i> Ganti Password</h1>
</div>

<div class="row">
    <div class="col-lg-6 mb-4 animate-slide-up">
        <div class="card shadow">
            <div class="card-header py-3 bg-danger text-white">
                <h5 class="mb-0"><i class="fas fa-lock"></i> Form Ganti Password</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label class="small font-weight-bold text-gray-600">Password Lama</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            </div>
                            <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                            @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="small font-weight-bold text-gray-600">Password Baru</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-key"></i></span>
                            </div>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <small class="text-muted">Minimal 8 karakter</small>
                    </div>

                    <div class="form-group">
                        <label class="small font-weight-bold text-gray-600">Konfirmasi Password Baru</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-check-circle"></i></span>
                            </div>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>

                    <hr>

                    <button type="submit" class="btn btn-danger btn-user btn-block">
                        <i class="fas fa-save"></i> Simpan Password
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4 animate-slide-right">
        <div class="card shadow">
            <div class="card-header py-3 bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Tips Keamanan</h5>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-start mb-3">
                    <div class="icon-circle bg-success text-white mr-3" style="width: 40px; height: 40px; min-width: 40px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                        <i class="fas fa-check"></i>
                    </div>
                    <div>
                        <h6 class="font-weight-bold">Gunakan Password Unik</h6>
                        <small class="text-muted">Jangan gunakan password yang sama dengan akun lain Anda.</small>
                    </div>
                </div>
                <div class="d-flex align-items-start mb-3">
                    <div class="icon-circle bg-success text-white mr-3" style="width: 40px; height: 40px; min-width: 40px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                        <i class="fas fa-check"></i>
                    </div>
                    <div>
                        <h6 class="font-weight-bold">Password Kuat</h6>
                        <small class="text-muted">Kombinasikan huruf besar, huruf kecil, angka, dan simbol.</small>
                    </div>
                </div>
                <div class="d-flex align-items-start mb-3">
                    <div class="icon-circle bg-success text-white mr-3" style="width: 40px; height: 40px; min-width: 40px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                        <i class="fas fa-check"></i>
                    </div>
                    <div>
                        <h6 class="font-weight-bold">Ganti Secara Berkala</h6>
                        <small class="text-muted">Disarankan mengganti password setiap 3 bulan sekali.</small>
                    </div>
                </div>
                <div class="d-flex align-items-start">
                    <div class="icon-circle bg-success text-white mr-3" style="width: 40px; height: 40px; min-width: 40px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                        <i class="fas fa-check"></i>
                    </div>
                    <div>
                        <h6 class="font-weight-bold">Jangan Bagikan</h6>
                        <small class="text-muted">Jangan pernah membagikan password kepada siapapun.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
