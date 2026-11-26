{{-- Pesan flash + gaya kartu auth + tombol Lihat/Sembunyi password --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-5" style="z-index:1080" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif
<style>
    .card-auth { max-width:440px; margin:32px auto; border:0; box-shadow:0 6px 24px rgba(0,0,0,.07); }
</style>
<script>
    document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.querySelector(btn.getAttribute('data-toggle-password'));
            var tampil = input.type === 'password';
            input.type = tampil ? 'text' : 'password';
            btn.textContent = tampil ? 'Sembunyi' : 'Lihat';
        });
    });
</script>
