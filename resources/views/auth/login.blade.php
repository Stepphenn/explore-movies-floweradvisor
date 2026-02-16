@extends('layouts.app')

@push('styles')
<style>
    body {
        background: linear-gradient(135deg, #eef2ff, #f8f9fa);
        min-height: 100vh;
    }

    .login-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .login-card {
        width: 100%;
        max-width: 420px;
        border: none;
        border-radius: 14px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        background: #ffffff;
        overflow: hidden;
    }

    .login-card .card-body {
        padding: 32px 28px;
    }

    .login-title {
        font-weight: 600;
        text-align: center;
        margin-bottom: 24px;
        color: #212529;
    }

    .form-label {
        font-weight: 500;
        font-size: 0.9rem;
        margin-bottom: 6px;
    }

    .form-control {
        height: 44px;
        border-radius: 8px;
        font-size: 0.95rem;
    }

    .form-control:focus {
        box-shadow: 0 0 0 0.15rem rgba(13,110,253,.15);
    }

    .btn-login {
        height: 44px;
        border-radius: 8px;
        font-weight: 600;
        letter-spacing: .3px;
    }

    .alert {
        font-size: 0.9rem;
        padding: 10px 12px;
        border-radius: 8px;
    }
</style>
@endpush

@section('content')
<div class="login-container">

    <div class="card login-card">

        <div class="card-body">

            {{-- Title --}}
            <h4 class="login-title">
                🔐 Login Account
            </h4>

            {{-- Error Message --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ url('login') }}" autocomplete="off">
                {{ csrf_field() }}

                {{-- Username --}}
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input
                        type="text"
                        maxlength="10"
                        name="name"
                        class="form-control"
                        placeholder="Masukkan username"
                        required
                        autofocus
                    >
                </div>

                {{-- Password --}}
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input
                        type="password"
                        maxlength="20"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                {{-- Button --}}
                <button type="submit" class="btn btn-primary w-100 btn-login">
                    Login
                </button>

            </form>

        </div>
    </div>

</div>
@endsection