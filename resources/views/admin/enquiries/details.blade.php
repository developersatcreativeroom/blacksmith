@extends('admin.layouts.app') @section('title', 'Enquiry Details')
@section('content')

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Enquiry Details</h5>

    <a
      href="{{ route('admin.enquiries.index') }}"
      class="btn btn-secondary btn-sm"
    >
      Back
    </a>
  </div>

  <div class="card-body">
    <div
      style="
        background: #f8f9fa;
        border: 1px solid #e1e1e1;
        border-radius: 8px;
        padding: 20px;
      "
    >
      @php($isProduct = $row->type === 'product')

      <h5 class="mb-4">Customer Information</h5>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="fw-bold"> Name </label>

          <p>{{ $row->name }}</p>
        </div>

        <div class="col-md-6 mb-3">
          <label class="fw-bold"> Email </label>

          <p>{{ $row->email }}</p>
        </div>

        <div class="col-md-6 mb-3">
          <label class="fw-bold"> Phone </label>

          <p>{{ $row->phone }}</p>
        </div>

        @if($isProduct)

        <div class="col-md-6 mb-3">
          <label class="fw-bold"> Street Address </label>

          <p>{{ $row->street_address ?? '-' }}</p>
        </div>

        <div class="col-md-6 mb-3">
          <label class="fw-bold"> City </label>

          <p>{{ $row->city ?? '-' }}</p>
        </div>

        <div class="col-md-6 mb-3">
          <label class="fw-bold"> State </label>

          <p>{{ $row->state ?? '-' }}</p>
        </div>

        <div class="col-md-6 mb-3">
          <label class="fw-bold"> Country </label>

          <p>{{ $row->country ?? '-' }}</p>
        </div>

        <div class="col-md-6 mb-3">
          <label class="fw-bold"> ZIP Code </label>

          <p>{{ $row->zip_code ?? '-' }}</p>
        </div>

        @else

        <div class="col-md-6 mb-3">
          <label class="fw-bold"> Subject </label>

          <p>{{ $row->subject ?? '-' }}</p>
        </div>

        @endif

        <div class="col-md-6 mb-3">
          <label class="fw-bold"> Submitted At </label>

          <p>{{ $row->created_at?->format('d M Y h:i A') }}</p>
        </div>

        @unless($isProduct)

        <div class="col-12 mb-3">
          <label class="fw-bold"> Message </label>

          <p>{{ $row->message ?? '-' }}</p>
        </div>

        @endunless
      </div>
    </div>

   @if($isProduct)
   <div class="mt-4"
    style="
        background:#f8f9fa;
        border:1px solid #e1e1e1;
        border-radius:8px;
        padding:20px;
    "
>
    <h5 class="mb-4">
        Enquiry Products
    </h5>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-light">
                <tr>
                    <th width="80">#</th>
                    <th>Image</th>
                    <th>Product Name</th>
                    <!--<th>Price</th>-->
                    <th>Quantity</th>
                    <!--<th>Total Price</th>-->
                </tr>
            </thead>

            <tbody>
                @forelse($row->products as $key => $product)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                         <td>
                                @if ($product->product->image)
                                    <img src="{{ \App\Helper::fileUrl($product->product->image) }}" alt="{{ $product->product->name }}"
                                        width="60" class="rounded">
                                @else
                                    <img src="{{ asset('assets/img/no-image.png') }}" alt="No Image" width="60"
                                        class="rounded">
                                @endif
                            </td>
                        <td>{{ $product->product->name }}</td>
                        <td>{{ $product->pivot->quantity ?? 1 }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">
                            No products found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
   @endif
  </div>
</div>

@endsection
