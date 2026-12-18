<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Product Enquiry</title>
</head>

<body>

<h2>New Product Enquiry Received</h2>

<h3>Customer Details</h3>

<table border="1" cellpadding="8" cellspacing="0">

<tr>
    <td><strong>Name</strong></td>
    <td>{{ $enquiry->name }}</td>
</tr>

<tr>
    <td><strong>Email</strong></td>
    <td>{{ $enquiry->email }}</td>
</tr>

<tr>
    <td><strong>Phone</strong></td>
    <td>{{ $enquiry->phone }}</td>
</tr>

<tr>
    <td><strong>Street Address</strong></td>
    <td>{{ $enquiry->street_address }}</td>
</tr>

<tr>
    <td><strong>City</strong></td>
    <td>{{ $enquiry->city }}</td>
</tr>

<tr>
    <td><strong>State</strong></td>
    <td>{{ $enquiry->state }}</td>
</tr>

<tr>
    <td><strong>Country</strong></td>
    <td>{{ $enquiry->country }}</td>
</tr>

<tr>
    <td><strong>ZIP Code</strong></td>
    <td>{{ $enquiry->zip_code }}</td>
</tr>

<tr>
    <td><strong>Submitted At</strong></td>
    <td>{{ $enquiry->created_at->format('d M Y h:i A') }}</td>
</tr>

</table>

<br>

<h3>Products</h3>

<table border="1" cellpadding="8" cellspacing="0" width="100%">

<thead>

<tr>
    <th>#</th>
    <th>Product</th>
    <th>Quantity</th>
</tr>

</thead>

<tbody>

@foreach($enquiry->products as $key => $item)

<tr>

    <td>{{ $key + 1 }}</td>

    <td>{{ $item->product->name ?? '-' }}</td>

    <td>{{ $item->quantity }}</td>

   

</tr>

@endforeach

</tbody>

</table>

</body>
</html>