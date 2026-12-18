<!-- JS here -->
<script src="{{ asset('assets/frontend/js/vendor/jquery-2.2.4.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/vendor/popper.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/vendor/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/js/sweetalert2.all.min.js') }}" defer></script>
<script src="{{ asset('assets/js/jquery.validate.min.js') }}" defer></script>
<script src="{{ asset('assets/frontend/js/jquery.meanmenu.js') }}"></script>
<script src="{{ asset('assets/frontend/js/swiper-bundle.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/jquery.easypiechart.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/jquery.counterup.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/metisMenu.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/wow.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/jquery.waypoints.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/aos.js') }}"></script>
<script src="{{ asset('assets/frontend/js/jquery.nice-select.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/jquery-ui.js') }}"></script>
<script src="{{ asset('assets/frontend/js/jquery.scrollUp.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/plugins.js') }}"></script>

<!-- Custom JS -->
<script src="{{ asset('assets/frontend/js/main.js') }}"></script>

<script>
    $(document).ready(function() {

        @if (session('success'))

            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 5000,
                timerProgressBar: true
            });
        @endif

        @if (session('error'))

            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: "{{ session('error') }}",
                showConfirmButton: false,
                timer: 5000,
                timerProgressBar: true
            });
        @endif

        $('.toggle-password').on('click', function() {

            let target = $(this).data('target');

            let input = $('#' + target);

            if (input.attr('type') === 'password') {

                input.attr('type', 'text');

            } else {

                input.attr('type', 'password');
            }

        });

    });
</script>
