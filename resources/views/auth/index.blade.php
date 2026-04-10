@extends('layouts.auth')

@section('content')
    @php
        $activeMode = $errors->getBag('register')->any()
            ? 'register'
            : ($errors->getBag('login')->any()
                ? 'login'
                : $mode ?? 'login');
    @endphp

    <div class="auth-page">
        <div class="auth-container {{ $activeMode === 'register' ? 'right-panel-active' : '' }}" id="authContainer">

            {{-- formulario login --}}
            <div class="form-container sign-in-container">
                <form action="{{ route('login.attempt') }}" method="POST" class="auth-form">
                    @csrf

                    <span class="form-badge">Acceso</span>
                    <h1>Iniciar sesión</h1>
                    <p class="form-subtitle">
                        Entra a tu sistema para administrar lotes y vendedores.
                    </p>

                    @if (session('success'))
                        <div class="alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="input-group">
                        <label for="login_email">Correo</label>
                        <input type="email" id="login_email" name="email"
                            value="{{ $activeMode === 'login' ? old('email') : '' }}" placeholder="correo@ejemplo.com">
                        @error('email', 'login')
                            <small class="error-text">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="input-group">
                        <label for="login_password">Contraseña</label>
                        <input type="password" id="login_password" name="password" placeholder="Ingresa tu contraseña">
                        @error('password', 'login')
                            <small class="error-text">{{ $message }}</small>
                        @enderror
                    </div>

                    <label class="check-row">
                        <input type="checkbox" name="remember" value="1">
                        <span>Recordarme</span>
                    </label>

                    <button type="submit" class="btn-primary">
                        Entrar
                    </button>
                </form>
            </div>

            {{-- formulario register --}}
            <div class="form-container sign-up-container">
                <form action="{{ route('register.store') }}" method="POST" class="auth-form">
                    @csrf

                    <span class="form-badge">Registro</span>
                    <h1>Crear cuenta</h1>
                    <p class="form-subtitle">
                        Registra tu usuario y comienza a usar la plataforma.
                    </p>

                    <div class="input-group">
                        <label for="register_name">Nombre</label>
                        <input type="text" id="register_name" name="name"
                            value="{{ $activeMode === 'register' ? old('name') : '' }}" placeholder="Tu nombre completo">
                        @error('name', 'register')
                            <small class="error-text">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="input-group">
                        <label for="register_email">Correo</label>
                        <input type="email" id="register_email" name="email"
                            value="{{ $activeMode === 'register' ? old('email') : '' }}" placeholder="correo@ejemplo.com">
                        @error('email', 'register')
                            <small class="error-text">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="input-group">
                        <label for="register_password">Contraseña</label>
                        <input type="password" id="register_password" name="password" placeholder="Mínimo 8 caracteres">
                        @error('password', 'register')
                            <small class="error-text">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="input-group">
                        <label for="register_password_confirmation">Confirmar contraseña</label>
                        <input type="password" id="register_password_confirmation" name="password_confirmation"
                            placeholder="Repite tu contraseña">
                    </div>

                    <button type="submit" class="btn-primary">
                        Crear cuenta
                    </button>
                </form>
            </div>

            {{-- panel que se desliza --}}
            <div class="overlay-container">
                <div class="overlay">
                    <div class="overlay-panel overlay-left">
                        <span class="panel-badge">Fuerza Ventas</span>
                        <h1>¡Bienvenido otra vez!</h1>
                        <p>
                            Inicia sesión para continuar con la administración de lotes y vendedores.
                        </p>
                        <button class="btn-ghost" id="signIn" type="button">Iniciar sesión</button>
                    </div>

                    <div class="overlay-panel overlay-right">
                        <span class="panel-badge">Fuerza Ventas</span>
                        <h1>¿Nuevo por aquí?</h1>
                        <p>
                            Crea tu cuenta y comienza a trabajar con la plataforma.
                        </p>
                        <button class="btn-ghost" id="signUp" type="button">Crear cuenta</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- botones móviles --}}
        <div class="mobile-toggle">
            <button type="button" class="mobile-btn {{ $activeMode === 'login' ? 'active' : '' }}" id="mobileLogin">
                Iniciar sesión
            </button>
            <button type="button" class="mobile-btn {{ $activeMode === 'register' ? 'active' : '' }}" id="mobileRegister">
                Crear cuenta
            </button>
        </div>
    </div>

    <script>
        const container = document.getElementById('authContainer');
        const signUpButton = document.getElementById('signUp');
        const signInButton = document.getElementById('signIn');
        const mobileLogin = document.getElementById('mobileLogin');
        const mobileRegister = document.getElementById('mobileRegister');

        // cambiar a registro
        function openRegister() {
            container.classList.add('right-panel-active');
            mobileRegister?.classList.add('active');
            mobileLogin?.classList.remove('active');
        }

        // cambiar a login
        function openLogin() {
            container.classList.remove('right-panel-active');
            mobileLogin?.classList.add('active');
            mobileRegister?.classList.remove('active');
        }

        signUpButton?.addEventListener('click', openRegister);
        signInButton?.addEventListener('click', openLogin);
        mobileRegister?.addEventListener('click', openRegister);
        mobileLogin?.addEventListener('click', openLogin);
    </script>
@endsection
