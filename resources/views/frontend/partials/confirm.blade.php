<div class="modal fade"
    id="enquirySuccessModal"
    tabindex="-1"
    data-bs-backdrop="static"
    data-bs-keyboard="false">

    <div class="modal-dialog modal-xl modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h4 class="modal-title">

                    <i class="fas fa-check-circle me-2"></i>

                    Enquiry Submitted Successfully

                </h4>

            </div>

            <div class="modal-body">

                @if($enquiryDetails)

                    <div class="row mb-4">

                        <div class="col-md-6">

                            <table class="table table-bordered">

                                <tr>
                                    <th>Enquiry ID</th>
                                    <td>{{ $enquiryDetails->uuid }}</td>
                                </tr>

                                <tr>
                                    <th>Name</th>
                                    <td>{{ $enquiryDetails->name }}</td>
                                </tr>

                                <tr>
                                    <th>Email</th>
                                    <td>{{ $enquiryDetails->email }}</td>
                                </tr>

                                <tr>
                                    <th>Phone</th>
                                    <td>{{ $enquiryDetails->phone }}</td>
                                </tr>

                            </table>

                        </div>

                        <div class="col-md-6">

                            <table class="table table-bordered">

                                <tr>
                                    <th>City</th>
                                    <td>{{ $enquiryDetails->city }}</td>
                                </tr>

                                <tr>
                                    <th>State</th>
                                    <td>{{ $enquiryDetails->state }}</td>
                                </tr>

                                <tr>
                                    <th>Country</th>
                                    <td>{{ $enquiryDetails->country }}</td>
                                </tr>

                                <tr>
                                    <th>Zip Code</th>
                                    <td>{{ $enquiryDetails->zip_code }}</td>
                                </tr>

                            </table>

                        </div>

                    </div>

                    <h5 class="products-heading">

                        Requested Products

                    </h5>

                    <div class="table-responsive">

                        <table class="table table-bordered align-middle">

                            <thead>

                                <tr>

                                    <th>#</th>

                                    <th>Image</th>

                                    <th>Product Name</th>

                                    <th>Quantity</th>

                                </tr>

                            </thead>

                            <tbody>

                                @foreach($enquiryDetails->products as $key => $item)

                                    <tr>

                                        <td>{{ $key + 1 }}</td>

                                        <td>

                                            <img
                                                src="{{ \App\Helper::fileUrl($item->product->image) }}"
                                                alt="{{ $item->product->name }}"
                                                class="product-image">

                                        </td>

                                        <td>

                                            {{ $item->product->name }}

                                        </td>

                                        <td>

                                            {{ $item->quantity }}

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @endif

            </div>

            <div class="modal-footer justify-content-center">

                <button
                    type="button"
                    class="btn btn-ok"
                    id="enquiryModalOk">

                    OK

                </button>

            </div>

        </div>

    </div>

</div>