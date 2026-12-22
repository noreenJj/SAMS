<style>
    .swal2-container.swal2-top-end { padding: 16px; }
    .swal2-container .swal2-popup.sams-toast {
        font-size: 16px;
        color: #243447;
        background: white;
        border: 2px solid var(--alert-color, #386b98);
        border-radius: 10px;
        box-shadow: 0 6px 24px rgba(24, 41, 62, .13);
    }
    .swal2-popup.sams-toast .swal2-title {
        font-weight: 500;
        line-height: 1.45;
        overflow-wrap: anywhere;
    }
    .swal2-popup.sams-toast .swal2-timer-progress-bar { background: var(--alert-color); opacity: .35; }
    .swal2-popup.sams-confirm { font-size: 16px; border-radius: 12px; }
    .swal2-popup.sams-confirm .swal2-title { font-size: 24px; }
</style>
<script>
    window.samsToast = function (icon, message) {
        if (['danger', 'fail'].includes(icon)) icon = 'error';
        const color = {success: '#198754', error: '#c53030', warning: '#c17a08', info: '#2563b4'}[icon];
        if (!window.Swal) {
            new PNotify({text: message, text_escape: true, type: icon, delay: 5000});
            return;
        }
        return Swal.fire({
            toast: true,
            position: 'top-end',
            width: 'min(460px, calc(100vw - 32px))',
            customClass: {popup: 'sams-toast'},
            icon,
            iconColor: color,
            willOpen: toast => toast.style.setProperty('--alert-color', color),
            titleText: message,
            showConfirmButton: false,
            showCloseButton: true,
            timer: icon === 'error' ? 7000 : 4500,
            timerProgressBar: true,
            didOpen(toast) {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
                toast.addEventListener('focusin', Swal.stopTimer);
                toast.addEventListener('focusout', Swal.resumeTimer);
            }
        });
    };

    document.addEventListener('DOMContentLoaded', async () => {
        @foreach (['fail' => 'error', 'danger' => 'error', 'error' => 'error', 'warning' => 'warning', 'success' => 'success', 'info' => 'info'] as $key => $icon)
            @if (session($key))
                await window.samsToast(@json($icon), @json(session($key)));
            @endif
        @endforeach
    });
</script>
