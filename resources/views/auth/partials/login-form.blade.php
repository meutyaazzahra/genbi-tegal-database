<div class="login-wrapper w-100">

    <div class="login-card bg-white rounded-4 shadow-lg p-5">

        {{-- Logo Mobile --}}
        <div class="text-center d-lg-none mb-4">

            <img src="{{ asset('images/bi.png') }}"
                 alt="Bank Indonesia"
                 style="height:65px;">

        </div>

        {{-- Heading --}}
        <div class="mb-5">

            <h2 class="fw-bold mb-2 text-dark">

                Selamat Datang 👋

            </h2>

            <p class="text-muted mb-0">

                Silakan login menggunakan akun administrator
                untuk mengakses Sistem Informasi Digitalisasi
                Database Penerima Beasiswa GenBI.

            </p>

        </div>

        {{-- Session --}}
        <x-auth-session-status
            class="alert alert-success"
            :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">

            @csrf

            {{-- EMAIL --}}
            <div class="mb-4">

                <label class="form-label fw-semibold">

                    Email

                </label>

                <div class="input-group input-group-lg">

                    <span class="input-group-text bg-white border-end-0">

                        <i class="bi bi-envelope-fill text-primary"></i>

                    </span>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="Masukkan email"
                        class="form-control border-start-0 @error('email') is-invalid @enderror">

                </div>

                @error('email')

                    <small class="text-danger">

                        {{ $message }}

                    </small>

                @enderror

            </div>

            {{-- PASSWORD --}}
            <div class="mb-4">

                <label class="form-label fw-semibold">

                    Password

                </label>

                <div class="input-group input-group-lg">

                    <span class="input-group-text bg-white border-end-0">

                        <i class="bi bi-lock-fill text-primary"></i>

                    </span>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan password"
                        class="form-control border-start-0 border-end-0 @error('password') is-invalid @enderror">

                    <button
                        type="button"
                        class="btn btn-outline-secondary border-start-0"
                        id="togglePassword">

                        <i class="bi bi-eye"></i>

                    </button>

                </div>

                @error('password')

                    <small class="text-danger">

                        {{ $message }}

                    </small>

                @enderror

            </div>

            {{-- Remember --}}
            <div class="d-flex justify-content-between align-items-center mb-4">

                <div class="form-check">

                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="remember"
                        id="remember_me">

                    <label
                        class="form-check-label"
                        for="remember_me">

                        Remember me

                    </label>

                </div>

                @if (Route::has('password.request'))

                    <a
                        href="{{ route('password.request') }}"
                        class="text-decoration-none small">

                        Lupa Password?

                    </a>

                @endif

            </div>

            {{-- BUTTON --}}
            <button
                class="btn btn-primary btn-lg w-100 rounded-3 py-3 fw-semibold">

                <i class="bi bi-box-arrow-in-right me-2"></i>

                Login

            </button>

        </form>

        <div class="text-center mt-5">

            <small class="text-muted">

                © {{ date('Y') }}

                <br>

                Bank Indonesia • KPw Tegal

            </small>

        </div>

    </div>

</div>

<style>

.login-wrapper{

    width:100%;
    padding:40px;

}

.login-card{

    max-width:480px;
    margin:auto;
    border:none;

}

.input-group-text{

    border-radius:14px 0 0 14px;

}

.form-control{

    border-radius:0;

}

.btn-outline-secondary{

    border-radius:0 14px 14px 0;

}

.form-control:focus{

    box-shadow:none;
    border-color:#2563EB;

}

.btn-primary{

    background:#2563EB;
    border:none;
    transition:.3s;

}

.btn-primary:hover{

    background:#1E40AF;

}

</style>

<script>

const togglePassword=document.getElementById('togglePassword');

const password=document.getElementById('password');

togglePassword.addEventListener('click',()=>{

    if(password.type==='password'){

        password.type='text';

        togglePassword.innerHTML='<i class="bi bi-eye-slash"></i>';

    }else{

        password.type='password';

        togglePassword.innerHTML='<i class="bi bi-eye"></i>';

    }

});

</script>