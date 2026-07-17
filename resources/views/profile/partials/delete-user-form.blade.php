<section>

    <div class="mb-4">

        <h4 class="fw-bold text-danger mb-1">
            Zona Berbahaya
        </h4>

        <p class="text-muted mb-0">
            Menghapus akun akan menghapus seluruh data administrator secara permanen.
            Tindakan ini tidak dapat dibatalkan.
        </p>

    </div>

    <form id="deleteAccountForm"
          method="POST"
          action="{{ route('profile.destroy') }}">

        @csrf
        @method('DELETE')

        <div class="mb-4">

            <label class="form-label fw-semibold">

                Konfirmasi Password

            </label>

            <input
                type="password"
                name="password"
                class="form-control form-control-lg rounded-3 @if($errors->userDeletion->has('password')) is-invalid @endif"
                placeholder="Masukkan password">

            @if($errors->userDeletion->has('password'))

                <div class="invalid-feedback d-block">

                    {{ $errors->userDeletion->first('password') }}

                </div>

            @endif

        </div>

        <button
            type="button"
            id="btnDeleteAccount"
            class="btn btn-danger rounded-pill px-4">

            <i class="bi bi-trash-fill me-2"></i>

            Hapus Akun

        </button>

    </form>

</section>

<script>

document.addEventListener('DOMContentLoaded', function(){

    const btn = document.getElementById('btnDeleteAccount');

    if(btn){

        btn.addEventListener('click', function(){

            Swal.fire({

                title: 'Hapus akun?',

                text: 'Akun administrator akan dihapus permanen.',

                icon: 'warning',

                showCancelButton: true,

                confirmButtonColor: '#dc3545',

                cancelButtonColor: '#6c757d',

                confirmButtonText: 'Ya, hapus',

                cancelButtonText: 'Batal'

            }).then((result)=>{

                if(result.isConfirmed){

                    document.getElementById('deleteAccountForm').submit();

                }

            });

        });

    }

});

</script>