@extends($user->role == \App\Enums\Role::Member ? 'member.template.main' : 'admin.template.main')

@section('main-content')
    <!-- Content Header (Page header) -->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Edit Profil</h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <x-alert />
                    <div class="card">
                        <div class="card-body">
                            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('patch')
                                <div class="row">
                                    <div class="col-md-4 text-center">
                                        <img id="profil_preview" class="img-fit rounded-circle" width="200" height="200"
                                            src="{{ $user->getFileAsset() }}" alt="Foto Profil">
                                        <div class="mb-3 mt-3">
                                            <label for="foto_profil" class="form-label">Pilih Foto Profil</label>
                                            <input type="file" class="form-control" accept="image/*" id="foto_profil" name="profile_picture">
                                        </div>
                                        <a href="{{ route('profile.photo.destroy') }}"
                                            onclick="return confirm('Apakah anda yakin ingin reset foto profil?')"
                                            class="btn btn-danger">Reset Foto</a>
                                    </div>
                                    <div class="col-md-1">
                                    </div>
                                    <div class="col-md-7">
                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="email" class="form-control" id="email"
                                                value="{{ $user->email }}" disabled>
                                        </div>
                                        <div class="mb-3">
                                            <label for="name" class="form-label">@lang('auth.name_label')</label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                                id="name" name="name" placeholder="@lang('auth.name_placeholder')"
                                                value="{{ $user->name }}" required>
                                            @error('name')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                            <select class="form-select" id="jenis_kelamin" name="gender" required>
                                                @if ($user->gender == 'L')
                                                    <option value="L" selected>Laki - Laki</>
                                                    <option value="P">Perempuan</option>
                                                @elseif ($user->gender == 'P')
                                                    <option value="P" selected>Perempuan</option>
                                                    <option value="L">Laki - Laki</>
                                                    @else
                                                    <option value="">Pilih Jenis Kelamin</option>
                                                    <option value="L">Laki - Laki</>
                                                    <option value="P">Perempuan</option>
                                                @endif
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="alamat" class="form-label">Alamat</label>
                                            <input type="text" class="form-control @error('alamat') is-invalid @enderror"
                                                id="alamat" name="address" placeholder="Masukkan alamat anda"
                                                value="{{ $user->address }}" required>
                                            @error('alamat')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="telp" class="form-label">No Telp</label>
                                            <input type="text" class="form-control @error('telp') is-invalid @enderror"
                                                id="telp" name="phone_number" placeholder="Masukkan no telp"
                                                value="{{ $user->phone_number }}" required>
                                            @error('telp')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <button class="btn btn-primary" type="submit">Simpan Profil</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <h3 class="mt-2">Ubah Kata Sandi</h3>
                    <div class="card">
                        <div class="card-body">
                            <form action="{{ route('profile.password.update') }}" method="POST">
                                @csrf
                                @method('patch')
                                <div class="mb-3">
                                    <label for="current-password" class="form-label">Kata Sandi Sekarang</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                                        id="current-password" name="current_password"
                                        placeholder="Masukkan kata sandi sekarang" required autocomplete="off">
                                    @error('password')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Kata Sandi Baru</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                                        id="password" name="password" placeholder="@lang('auth.password_placeholder')" required>
                                    @error('password')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="password2" class="form-label">Konfirmasi Kata Sandi Baru</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                                        id="password2" name="password_confirmation" placeholder="@lang('auth.confirm_password_placeholder')"
                                        required>
                                    @error('password')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <button class="btn btn-primary" type="submit">Ubah Kata Sandi</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
@endsection
