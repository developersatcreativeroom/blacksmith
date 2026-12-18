{{-- E-Catalogue modal: the PDF is only requested when the modal is opened --}}
<div class="modal" id="catalogueModal" tabindex="-1" aria-labelledby="catalogueModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="catalogueModalLabel">E-Catalogue</h5>
                <div class="d-flex align-items-center gap-2">
                    {{-- <a href="{{ route('catalogues.download') }}" class="btn btn-sm" style="background:#f60;color:#fff;">
                        <i class="bi bi-download"></i>
                        Download
                    </a> --}}
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>

            <div class="modal-body p-0" id="catalogueModalBody" style="height: 80vh;">
                {{-- iframe is injected here on open, removed on close --}}
            </div>

        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        var catalogueModalEl = document.getElementById('catalogueModal');

        if (!catalogueModalEl) {
            return;
        }

        var catalogueModalBody = document.getElementById('catalogueModalBody');
        var catalogueUrl = '{{ route('catalogues.view') }}';
        var cataloguePreloaded = false;

        function preloadCatalogue() {
            if (cataloguePreloaded) {
                return;
            }
            cataloguePreloaded = true;
            fetch(catalogueUrl).catch(function () {
                cataloguePreloaded = false;
            });
        }

        // Start fetching the PDF as soon as the user shows intent (hover/touch),
        // so by the time they actually click, the browser already has it cached.
        document.querySelectorAll('[data-bs-target="#catalogueModal"]').forEach(function (trigger) {
            trigger.addEventListener('mouseenter', preloadCatalogue);
            trigger.addEventListener('touchstart', preloadCatalogue, { passive: true });
        });

        catalogueModalEl.addEventListener('show.bs.modal', function () {

            var iframe = document.createElement('iframe');

            iframe.src = catalogueUrl;
            iframe.width = '100%';
            iframe.height = '100%';
            iframe.style.border = '0';
            iframe.title = 'E-Catalogue';

            catalogueModalBody.innerHTML = '';
            catalogueModalBody.appendChild(iframe);
        });

        catalogueModalEl.addEventListener('hidden.bs.modal', function () {

            // Drop the iframe so the PDF is not kept loaded in the background
            catalogueModalBody.innerHTML = '';
        });
    });
</script>
