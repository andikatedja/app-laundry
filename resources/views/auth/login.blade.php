@extends('auth.main')

@section('title', config('app.name') . ' - ' . __('auth.log_title'))

@section('container')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card bg-light o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-5">
                        <h3 class="text-center mb-3">@lang('auth.log_title')</h3>
                        <x-alert />
                        <form action="" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label">@lang('auth.email_label')</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    id="email" name="email" placeholder="@lang('auth.email_placeholder')"
                                    value="{{ old('email') }}">
                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">@lang('auth.password_label')</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                    id="password" name="password" placeholder="@lang('auth.password_placeholder')">
                                @error('password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                <label class="form-check-label" for="remember">@lang('auth.remember_me')</label>
                            </div>
                            <button class="btn btn-primary w-100" type="submit">@lang('auth.log_title')</button>
                        </form>
                        <hr>
                        <div class="text-center">
                            <a href="{{ url('register') }}">@lang('auth.register_link')</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
