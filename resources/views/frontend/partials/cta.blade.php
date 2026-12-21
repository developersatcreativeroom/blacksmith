<section class="cta__area">
    <div class="container">
        <div class="row gx-md-0">
            <div class="col-xl-5 col-lg-6">
                <div class="cta__wrapper black-bg pt-85 pb-80 pl-50">
                    <img class="shapes__1" src="{{ asset('assets/frontend/img/shape/line-12b.svg') }}" alt="Line">
                    <h2 class="section__title__one text-white mb-50">Get in touch with us about anything.
                    </h2>
                    <a href="{{ route('enquiries.index')}}" class="ht_btn"><span>Contact Us <img src="assets/img/icon/arrow1.svg"
                                alt=""></span></a>
                </div>
            </div>
            <div class="col-xl-7 col-lg-6">
                <div class="map__area">
                    <iframe
                        src="https://maps.google.com/maps?q={{ rawurlencode(trim(config('constants.address.add1')) . ', Australia') }}&z=15&output=embed"
                        width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>
