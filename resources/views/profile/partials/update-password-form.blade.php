<section>

    <div class="mb-4">

        <h4 class="fw-bold mb-1">
            Ubah Password
        </h4>

        <p class="text-muted mb-0">
            Gunakan password yang kuat agar akun administrator tetap aman.
        </p>

    </div>

    <form method="POST"
          action="{{ route('password.update') }}">

        @csrf
        @method('PUT')

        <div class="mb-4">

            <label class="form-label fw-semibold">

                Password Saat Ini

            </label>

            <div class="input-group input-group-lg">

                <span class="input-group-text">

                    <i class="bi bi-lock-fill"></i>

                </span>

                <input
                    type="password"
                    name="current_password"
                    class="form-control @if($errors->updatePassword->has('current_password')) is-invalid @endif">

            </div>

            @if($errors->updatePassword->has('current_password'))

                <div class="invalid-feedback d-block">

                    {{ $errors->updatePassword->first('current_password') }}

                </div>

            @endif

        </div>


        <div class="mb-4">

            <label class="form-label fw-semibold">

                Password Baru

            </label>

            <div class="input-group input-group-lg">

                <span class="input-group-text">

                    <i class="bi bi-shield-lock-fill"></i>

                </span>

                <input
                    type="password"
                    name="password"
                    class="form-control @if($errors->updatePassword->has('password')) is-invalid @endif">

            </div>

            @if($errors->updatePassword->has('password'))

                <div class="invalid-feedback d-block">

                    {{ $errors->updatePassword->first('password') }}

                </div>

            @endif

        </div>


        <div class="mb-4">

            <label class="form-label fw-semibold">

                Konfirmasi Password Baru

            </label>

            <div class="input-group input-group-lg">

                <span class="input-group-text">

                    <i class="bi bi-check-circle-fill"></i>

                </span>

                <input
                    type="password"
                    name="password_confirmation"
                    class="form-control">

            </div>

        </div>


        <div class="d-flex justify-content-end">

            <button
                type="submit"
                class="btn btn-warning rounded-pill px-4">

                <i class="bi bi-key-fill me-2"></i>

                Perbarui Password

            </button>

        </div>

    </form>

</section>