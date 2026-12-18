<x-mail::message>

{{-- <p align="center">
    <img
        src="{{ url('assets/frontend/img/logo/blacksmith-logo.png') }}"
        alt="Blacksmith Engineering"
        width="220">
</p> --}}

# New Enquiry Received

A new enquiry has been submitted through the website. Below are the complete details shared by the customer for your review and further communication.

<x-mail::panel>

## Customer Information

**Name:** {{ $enquiry->name }}

**Email Address:** {{ $enquiry->email }}

**Phone Number:** {{ $enquiry->phone }}

**Company Name:** {{ $enquiry->company_name ?? 'N/A' }}

**Subject:** {{ $enquiry->subject }}

@if (!empty($enquiry->product_name))
**Interested Product:** {{ $enquiry->product_name }}
@endif

</x-mail::panel>

<x-mail::panel>

## Customer Message

{{ $enquiry->message }}

</x-mail::panel>

We recommend responding to this enquiry as soon as possible to provide the customer with the required information and assistance regarding their interest.

<x-mail::button :url="url('/')">
Visit Website
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}

</x-mail::message>