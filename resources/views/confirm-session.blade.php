<!DOCTYPE html>
<html>
<head>
  <title>Konfirmasi Login</title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
<script>
document.addEventListener("DOMContentLoaded", function() {
    Swal.fire({
        title: 'Sesi Aktif Terdeteksi',
        text: 'Akun Anda sedang aktif di perangkat lain. Ingin logout sesi sebelumnya?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Lanjut Login',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (result.isConfirmed) {
            fetch("{{ route('force.login') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    email: "{{ $email }}",
                    password: "{{ $password }}",
                    session_id: "{{ $session_id }}",
                    redirect: "{{ $redirect }}"
                })
            }).then(response => {
                if (response.ok) {
                    response.json().then(data => {
                        window.location.href = data.redirect;
                    });
                } else {
                    window.location.href = "{{ $cancel }}";
                }
            });
        } else {
            window.location.href = "{{ $cancel }}";
        }
    });
});
</script>
</body>
</html>
