
<script src="{{ asset('assets/backend/vendor/js/helpers.js') }}" defer></script>
<script src="{{ asset('assets/backend/js/config.js') }}" defer></script>
<script src="{{ asset('assets/backend/vendor/libs/jquery/jquery.js') }}" defer></script>
<script src="{{ asset('assets/js/sweetalert2.all.min.js') }}" defer></script>
<script src="{{ asset('assets/js/jquery.validate.min.js') }}" defer></script>
<script src="{{ asset('assets/js/custom.js') }}" defer></script>
<script src="{{ asset('assets/backend/vendor/libs/popper/popper.js') }}" defer></script>
<script src="{{ asset('assets/backend/vendor/js/bootstrap.js') }}" defer></script>
<script src="{{ asset('assets/backend/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}" defer></script>
<script src="{{ asset('assets/backend/vendor/js/menu.js') }}" defer></script>
<script src="{{ asset('assets/backend/vendor/libs/apex-charts/apexcharts.js') }}" defer></script>
<script src="{{ asset('assets/backend/js/main.js') }}" defer></script>
<script src="{{ asset('assets/backend/js/dashboards-analytics.js') }}" defer></script>
<script async src="https://buttons.github.io/buttons.js"></script>

    <script src="{{ asset('assets/plugins/ckeditor/ckeditor.js') }}"></script>
 <script>
        CKEDITOR.replace('short_description', {
        height: 200
    });

    CKEDITOR.replace('description', {
        height: 400
    });
    </script> 
<script>
document.addEventListener('DOMContentLoaded', function() {

    const toastConfig = {
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        customClass: {
            popup: 'swal2-toast-custom'
        }
    };

    @if(session('success'))
        Swal.fire({
            ...toastConfig,
            icon: 'success',
            title: "{{ session('success') }}"
        });
    @endif

    @if(session('error'))
        Swal.fire({
            ...toastConfig,
            icon: 'error',
            title: "{{ session('error') }}"
        });
    @endif

});
</script>

