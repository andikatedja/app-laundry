@extends('auth.main')

@section('title', config('app.name') . ' - ' . __('auth.reg_title'))

@section('container')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card bg-light o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-5">
                    <h3 class="text-center mb-3">@lang('auth.reg_admin_title')</h3>
                    <x-alert />
                    <form action="" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">@lang('auth.name_label')</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                name="name" placeholder="@lang('auth.name_placeholder')" value="{{old('name')}}"
                                required>
                            @error('name')
                            <div class="invalid-feedback">
                                {{$message}}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">@lang('auth.email_label')</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                                name="email" placeholder="@lang('auth.email_placeholder')" value="{{old('email')}}"
                                required>
                            @error('email')
                            <div class="invalid-feedback">
                                {{$message}}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">@lang('auth.password_label')</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                id="password" name="password" placeholder="@lang('auth.password_placeholder')" required>
                            @error('password')
                            <div class="invalid-feedback">
                                {{$message}}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="password2" class="form-label">@lang('auth.confirm_password_label')</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                id="password2" name="password_confirmation"
                                placeholder="@lang('auth.confirm_password_placeholder')" required>
                            @error('password')
                            <div class="invalid-feedback">
                                {{$message}}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="secret" class="form-label">Secret Key</label>
                            <input type="password" class="form-control @error('secret') is-invalid @enderror"
                                id="secret" name="secret"
                                placeholder="@lang('auth.secret_placeholder')" required>
                            @error('secret')
                            <div class="invalid-feedback">
                                {{$message}}
                            </div>
                            @enderror
                        </div>
                        <button class="btn btn-primary w-100" type="submit">@lang('auth.reg_title')</button>
                    </form>
                    <hr>
                    <div class="text-center">
                        <a href="{{url('login')}}">@lang('auth.login_link')</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
