@php
    $quotePhone = config('constants.address.contact2');
    $quotePhoneLink = config('constants.social-links.contact');
    $quoteEmail = config('constants.address.email');
    $quoteWhatsapp = 'https://wa.me/' . preg_replace('/\D/', '', $quotePhone) . '?text=' . rawurlencode('Hello Blacksmith, I would like a quote.');
@endphp

<!-- Product details popup -->
<div class="modal fade bk-pmodal" id="bkProductModal" tabindex="-1" aria-label="Product details" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
        <div class="modal-content">
            <button type="button" class="bk-pmodal__close" data-bs-dismiss="modal" aria-label="Close"><i class="fal fa-times"></i></button>
            <div class="modal-body bk-pmodal__content"></div>
        </div>
    </div>
</div>

<!-- Quote form -->
<section class="bk-section bk-quote-sec bk-pd-quote" id="quote">
    <div class="container">
        <div class="bk-quote-box">
            <div class="row g-0">
                <div class="col-lg-5">
                    <div class="bk-quote-box__info" style="--bk-bg: url('{{ asset('assets/frontend/img/case/project-12d.jpg') }}');">
                        <span class="bk-eyebrow bk-eyebrow--light">Free Quote</span>
                        <h2 class="bk-heading bk-heading--light">Tell us what you <span>need engineered.</span></h2>
                        <p>Share your application, loads and dimensions. Our team will get back to you with a tailored quotation.</p>
                        <ul class="bk-checks">
                            <li><i class="bi bi-check2"></i> Free, no-obligation quotation</li>
                            <li><i class="bi bi-check2"></i> Standard and fully customised solutions</li>
                            <li><i class="bi bi-check2"></i> Your details stay private</li>
                        </ul>
                        <div class="bk-quote-box__contact">
                            <a href="{{ $quotePhoneLink }}"><span><i class="fal fa-phone-alt"></i></span> {{ $quotePhone }}</a>
                            <a href="mailto:{{ $quoteEmail }}"><span><i class="fal fa-envelope"></i></span> {{ $quoteEmail }}</a>
                            {{-- <a href="{{ $quoteWhatsapp }}" target="_blank" rel="noopener"><span><i class="bi bi-whatsapp"></i></span> Chat on WhatsApp</a> --}}
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <form class="bk-form" id="bkQuoteForm" action="{{ route('enquiries.submit') }}" method="POST" novalidate>
                        @csrf
                        <input type="hidden" name="product_id" id="bkQuoteProductId" value="">
                        <div class="bk-form__head">
                            <div>
                                <h3 class="bk-form__title">Request your quote</h3>
                                <p class="bk-form__sub">Takes less than a minute</p>
                            </div>
                            {{-- <span class="bk-form__badge"><i class="bi bi-clock-history"></i> Reply within 1 business day</span> --}}
                        </div>
                        @include('frontend.partials.bk-quote-promise')
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="bk-field">
                                    <span>Full Name *</span>
                                    <input type="text" name="name" placeholder="John Smith" required maxlength="255">
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="bk-field">
                                    <span>Phone Number *</span>
                                    <input type="tel" name="phone" placeholder="10-digit mobile number" required maxlength="10" pattern="\d{10}" inputmode="numeric">
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="bk-field">
                                    <span>Email Address *</span>
                                    <input type="email" name="email" placeholder="you@company.com" required maxlength="255">
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="bk-field">
                                    <span>Company Name</span>
                                    <input type="text" name="company_name" placeholder="Your company" maxlength="255">
                                </label>
                            </div>
                            <div class="col-12">
                                <label class="bk-field">
                                    <span>Product / Requirement *</span>
                                    <input type="text" name="subject" id="bkQuoteSubject" placeholder="e.g. Custom Lifting Frames" required maxlength="255">
                                </label>
                            </div>
                            <div class="col-12">
                                <label class="bk-field">
                                    <span>Message *</span>
                                    <textarea name="message" rows="4" placeholder="Application, quantity, loads, dimensions, delivery location..." required></textarea>
                                </label>
                            </div>
                            @include('frontend.partials.captcha')
                        </div>
                        <div class="bk-form__alert" role="alert" hidden></div>
                        <button type="submit" class="bk-btn bk-btn--primary bk-btn--lg bk-btn--block">
                            <span class="bk-form__label">Send My Quote Request</span> <i class="bi bi-arrow-right"></i>
                        </button>
                        <p class="bk-form__note"><i class="bi bi-shield-lock"></i> We never share your information. No spam, ever.</p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var form = document.getElementById('bkQuoteForm');
            var quoteSection = document.getElementById('quote');
            var subject = document.getElementById('bkQuoteSubject');
            var productId = document.getElementById('bkQuoteProductId');
            var modalEl = document.getElementById('bkProductModal');
            var modalBody = modalEl.querySelector('.bk-pmodal__content');

            // Fill the popup from the clicked product's template
            modalEl.addEventListener('show.bs.modal', function (event) {
                var template = event.relatedTarget && document.getElementById(event.relatedTarget.getAttribute('data-template'));
                modalBody.innerHTML = template ? template.innerHTML : '';
            });

            // Get Quote: prefill the product and scroll to the form
            document.addEventListener('click', function (event) {
                var link = event.target.closest('a[href="#quote"]');
                if (!link) return;
                event.preventDefault();
                if (link.dataset.product) {
                    subject.value = link.dataset.product;
                    productId.value = link.dataset.productId || '';
                }
                var openModal = bootstrap.Modal.getInstance(modalEl);
                var goToForm = function () {
                    quoteSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    setTimeout(function () { form.querySelector('[name="name"]').focus({ preventScroll: true }); }, 600);
                };
                if (openModal && modalEl.classList.contains('show')) {
                    modalEl.addEventListener('hidden.bs.modal', goToForm, { once: true });
                    openModal.hide();
                } else {
                    goToForm();
                }
            });

            // Typing a different requirement clears the linked product
            subject.addEventListener('input', function () { productId.value = ''; });

            // AJAX quote form
            var alertBox = form.querySelector('.bk-form__alert');
            var submitBtn = form.querySelector('button[type="submit"]');
            var label = form.querySelector('.bk-form__label');
            var showAlert = function (type, message) {
                alertBox.hidden = false;
                alertBox.className = 'bk-form__alert bk-form__alert--' + type;
                alertBox.textContent = message;
            };
            form.phone.addEventListener('input', function () {
                this.value = this.value.replace(/\D/g, '').slice(0, 10);
            });
            form.addEventListener('submit', function (event) {
                event.preventDefault();
                if (!form.checkValidity()) {
                    form.classList.add('was-validated');
                    showAlert('error', 'Please fill in all required fields correctly.');
                    return;
                }
                if (window.grecaptcha && !grecaptcha.getResponse()) {
                    showAlert('error', 'Please verify that you are not a robot.');
                    return;
                }
                submitBtn.disabled = true;
                label.textContent = 'Sending...';
                fetch(form.action, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    body: new FormData(form)
                })
                    .then(function (response) {
                        return response.json().then(function (data) { return { ok: response.ok, data: data }; });
                    })
                    .then(function (result) {
                        if (result.ok) {
                            form.reset();
                            productId.value = '';
                            form.classList.remove('was-validated');
                            showAlert('success', 'Thank you! Your quote request has been sent. Our team will contact you shortly.');
                        } else {
                            var errors = result.data.errors ? Object.values(result.data.errors).flat().join(' ') : result.data.message;
                            showAlert('error', errors || 'Something went wrong. Please try again.');
                        }
                    })
                    .catch(function () {
                        showAlert('error', 'Network error. Please try again or call us directly.');
                    })
                    .finally(function () {
                        submitBtn.disabled = false;
                        label.textContent = 'Send My Quote Request';
                        if (window.grecaptcha) grecaptcha.reset();
                    });
            });
        });
    </script>
@endpush
