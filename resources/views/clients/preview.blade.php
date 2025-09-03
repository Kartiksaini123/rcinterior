<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RC Interior - Quotation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f9f9f9; font-family: Arial, sans-serif; }
        .header { display: flex; justify-content: space-between; align-items: center; padding: 20px; border-bottom: 2px solid #007bff; }
        .header h2 { margin: 0; font-weight: bold; color: #1b3a8a; }
        .btn-group-custom button { margin-right: 10px; }
        .card { border-radius: 10px; margin-bottom: 20px; }
        .section-title { font-weight: bold; margin-bottom: 15px; }
        .terms-box { padding: 15px; border-radius: 10px; margin-bottom: 15px; }
        .signature { margin-top: 30px; display: flex; justify-content: space-between; }
        .signature .box { text-align: center; }
        .important-notice { background: #fff3cd; padding: 15px; border-radius: 8px; margin-top: 15px; }
    </style>
</head>
<body>

<div class="container bg-white shadow-lg p-4 mt-3 mb-5 rounded">

    <!-- Header -->
     @include('partials.header', ['settings' => $settings])

    {{-- BUTTON GROUP --}}
    <div class="text-center my-3 btn-group-custom no-print">
    <a href="{{ route('welcome') }}" class="btn btn-primary">⌂ Home</a>
    <button onclick="window.print()" class="btn btn-purple text-white" style="background:#9c27b0; margin-left:10px;">
        🖨 Print Quotation
    </button>
    <a href="{{ route('clients.download', $client->id) }}" class="btn btn-success">⬇ Download PDF</a>
</div>
<style>
@media print {
    .no-print {
        display: none !important;
    }
}
</style>

    <!-- Client Info + Project Info -->
    <div class="row">
        <!-- Client Info -->
        <div class="col-md-6">
            <div class="card p-3">
                <h5 class="section-title">Client Information</h5>
                <p><b>Name:</b> {{ $client->client_name }}</p>
                <p><b>Phone:</b> {{ $client->phone }}</p>
                <p><b>Address:</b> {{ $client->address }}</p>
            </div>
        </div>

        <!-- Project Details -->
        <div class="col-md-6">
            <div class="card p-3">
                <h5 class="section-title">Project Details</h5>
                <p><b>Project Type:</b> {{ $client->project_type }}</p>
                <p><b>Duration:</b> {{ $client->duration }} Months</p>
                <p><b>Quatation Id:</b> {{ $client->quotation_id }} </p>
            </div>
        </div>
    </div>

   <!-- Quotation Items -->
<div class="mt-3">
    <div class="card p-3">
        <h5 class="section-title">Quotation Details</h5>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Item</th>
                    <th>Notes</th>
                    <th>Unit</th>
                    <th>Quantity</th>
                    <th>Rate</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
               @forelse($items as $index => $item)
    <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $item->item_name }}</td>
        <td>{{ $item->notes }}</td>
        <td>{{ $item->unit }}</td>
        <td>{{ $item->quantity }}</td>
        <td>₹{{ number_format($item->rate, 2) }}</td>
        <td>₹{{ number_format($item->total, 2) }}</td>
    </tr>
@empty
    <tr>
        <td colspan="7" class="text-center">No items available</td>
    </tr>
@endforelse
            </tbody>
        </table>

        <div class="text-end">
            <h5 class="mb-1">Grand Total: ₹{{ number_format($grandTotal, 2) }}</h5>
        </div>
    </div>
</div>



  <!-- Terms & Conditions -->
    <div class="mt-4">
        <h4 class="text-center fw-bold">TERMS & CONDITIONS</h4>
        <p class="text-center">Please read carefully before proceeding with the project</p>

      <div class="row g-3">
  <div class="col-md-6">
    <div class="terms-box border-start border-success">
      <h6 class="text-success">💰 {{ $FinancialTerm->title }}</h6>
      {!! $FinancialTerm->description !!}
      
      <p><strong>{{ $FinancialTerm->heading1 }}</strong> {{ $FinancialTerm->subheading1 }}</p>
      <p><strong>{{ $FinancialTerm->heading2 }}</strong> {{ $FinancialTerm->subheading2 }}</p>
    </div>
  </div>

  <div class="col-md-6">
    <div class="terms-box border-start border-primary">
      <h6 class="text-primary">📋 {{ $ProjectExecutionTerm->title }}</h6>
      <p> <strong>{{ $ProjectExecutionTerm->heading1 }}:</strong> {{ $ProjectExecutionTerm->subheading1 }}</p>
      <p><strong>{{ $ProjectExecutionTerm->heading2 }}:</strong> {{ $ProjectExecutionTerm->subheading2 }}</p>
      <p><strong>{{ $ProjectExecutionTerm->heading3 }}:</strong> {{ $ProjectExecutionTerm->subheading3 }}</p>
      <p><strong>{{ $ProjectExecutionTerm->heading4 }}:</strong> {{ $ProjectExecutionTerm->subheading4 }}</p>
    </div>
  </div>

  <div class="col-md-6">
    <div class="terms-box border-start border-secondary">
      <h6 class="text-purple">📑 {{  $ScopeMaterialTerm->title  }}</h6>
      <p><strong>{{  $ScopeMaterialTerm->heading1 }}:</strong> {{  $ScopeMaterialTerm->subheading1 }}</p>
      <p><strong>{{  $ScopeMaterialTerm->heading2 }}:</strong> {{  $ScopeMaterialTerm->subheading2 }}</p>
      <p><strong>{{  $ScopeMaterialTerm->heading3 }}:</strong> {{  $ScopeMaterialTerm->subheading3 }}</p>
      <p><strong>{{  $ScopeMaterialTerm->heading4 }}:</strong> {{  $ScopeMaterialTerm->subheading4 }}</p>
    </div>
  </div>

  <div class="col-md-6">
    <div class="terms-box border-start border-danger">
      <h6 class="text-danger">🛡 {{  $WarrantyLegalTerm->title}}</h6>
      <p><strong>{{  $WarrantyLegalTerm->heading1}}:</strong> {{  $WarrantyLegalTerm->subheading1}}</p>
      <p><strong>{{  $WarrantyLegalTerm->heading2}}:</strong> {{  $WarrantyLegalTerm->subheading2}}</p>
      <p><strong>{{  $WarrantyLegalTerm->heading3}}:</strong> {{  $WarrantyLegalTerm->subheading3}}</p>
      <p><strong>{{  $WarrantyLegalTerm->heading4}}:</strong> {{  $WarrantyLegalTerm->subheading4}}</p>
    </div>
  </div>
</div>

<div class="terms-box border-start border-warning mt-3 ">
  <h6 class="text-danger">⚠ {{  $ForceMajeureTerm->title}}</h6>
  <div class="d-flex justify-content-between gap-10">
   <p><strong>{{  $ForceMajeureTerm->heading1}}:</strong> {{  $ForceMajeureTerm->subheading1}}</p>
      <p><strong>{{  $ForceMajeureTerm->heading2}}:</strong> {{  $ForceMajeureTerm->subheading2}}</p>
  </div>

</div>

<div class="important-notice mt-3">
  <b>{{  $ImportantNotice->heading}}</b> : {{  $ImportantNotice->subheading}}
</div>

<style>
    .terms-box {
  background: #fff;
  border-radius: 12px;
  padding: 20px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.08);
  border-width: 0 0 0 6px !important; /* Only left border */
  height: 100%;
}

.terms-box h6 {
  font-weight: 600;
  margin-bottom: 12px;
}

.important-notice {
  background: #fff3cd;
  border: 1px solid #ffeeba;
  border-radius: 8px;
  padding: 15px;
  font-weight: 600;
  color: #856404;
  box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}
.text-purple{
    color: #76449a;
}
</style>


    <!-- Signature Section -->
    <div class="row mt-5">
        <div class="col-md-6 text-start">
            <p>Client Signature</p>
            <hr style="width: 70%; border: 1px solid #000;">
            <p>Date: __________</p>
        </div>
        <div class="col-md-6 text-end">
            <div style="border: 2px dashed #bbb; width: 150px; height: 100px; display: flex; align-items: center; justify-content: center; margin-left: auto; margin-bottom: 5px;">
                <span style="color: #888;">STAMP</span>
            </div>
            <p class="text-center" style="width:150px; margin-left:auto; margin-right:0;">
                <b>RC INTERIOR</b><br>
                <small>Authorized Signature</small>
            </p>
        </div>
    </div>

    <!-- Footer -->
     @include('partials.footer', ['settings' => $settings])
</div>

</body>
</html>
