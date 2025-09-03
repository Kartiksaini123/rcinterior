<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RC Interior - Quotation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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
    <!-- SweetAlert JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<div class="container bg-white shadow-lg p-4 mt-3 mb-5 rounded">

    <!-- Header -->
     <!-- Header -->
    @include('partials.header', ['settings' => $settings])



<script>
function setAction(action) {
    document.getElementById('formAction').value = action;
    document.getElementById('quotationForm').submit();
}
</script>

<form id="quotationForm" action="{{ route('clients.store') }}" method="POST">
    @csrf
    <input type="hidden" name="action" id="formAction">

    {{-- BUTTON GROUP --}}
    <div class="text-center my-3 btn-group-custom no-print">
        <button onclick="window.print()" class="btn btn-purple text-white" style="background:#9c27b0; margin-left:10px;">
        🖨 Print Quotation
    </button>
        <a href="{{ route('clients.download', $client->id ?? 0) }}" class="btn btn-success">⬇ Download PDF</a>
    </div>

    <!-- Form Section -->
    <div class="row">
        <!-- Client Info -->
        <div class="col-md-6">
            <div class="card p-3">
                <h5 class="section-title">Client Information</h5>
                <div class="mb-2">
                    <label>Client Name</label>
                    <input type="text" name="client_name" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label>Phone Number</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label>Address</label>
                    <textarea name="address" class="form-control"></textarea>
                </div>
            </div>
        </div>

        <!-- Project Details -->
        <div class="col-md-6">
            <div class="card p-3">
                <h5 class="section-title">Project Details</h5>
                <div class="mb-2">
                    <label>Project Type</label>
                    <select class="form-control" name="project_type" required>
                        <option value="">Select Project Type</option>
                        @foreach($projectTypes as $type)
                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label>Duration (Months)</label>
                    <input type="number" name="duration" class="form-control">
                </div>
            </div>
        </div>
    </div>

    <!-- Item Pricing -->
    <div class="mt-3">
        <!-- Tab Buttons -->
        <div class="btn-group w-100 mb-3">
            <button class="btn btn-primary tab-btn active" type="button" data-tab="detailed">Detailed Quotation</button>
            <button class="btn btn-light tab-btn" type="button" data-tab="itemwise">Item-wise Pricing</button>
            <button class="btn btn-light tab-btn" type="button" data-tab="items">Items Only</button>
        </div>

        <!-- Detailed Quotation -->
        <div class="card p-3 tab-content active" id="detailed">
            <h5 class="section-title">Detailed Quotation with Grand Total</h5>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Notes</th>
                        <th>Unit</th>
                        <th>Quantity</th>
                        <th>Rate</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <select class="form-control item-select" name="item[]">
                                <option value="">Select Item</option>
                                @foreach($items as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                                <option value="custom">Custom Item</option>
                            </select>
                            <input type="text" name="custom_item[]" class="form-control mt-2 custom-input" placeholder="Enter Custom Item" style="display:none;">
                        </td>
                        <td><textarea class="form-control" name="notes[]" rows="1"></textarea></td>
                        <td>
                            <select class="form-control" name="unit[]">
                                <option>Sq.Ft</option><option>Sq.m</option><option>Inches</option>
                                <option>Centimeters</option><option>Meters</option><option>Pieces</option>
                                <option>Linear Ft</option><option>Lump Sum</option>
                            </select>
                        </td>
                        <td><input type="number" class="form-control qty" name="qty[]" value="0"></td>
                        <td><input type="number" class="form-control rate" name="rate[]" value="0"></td>
                        <td class="total">₹0</td>
                        <td><button type="button" class="btn btn-danger">🗑</button></td>
                    </tr>
                </tbody>
            </table>
            <div class="d-flex justify-content-between align-items-center mt-3">
                <button class="btn btn-success" type="button">+ Add Item</button>
                <div class="text-end">
                    <h5 class="mb-1">Grand Total: ₹0</h5>
                </div>
            </div>
        </div>

        <!-- Item-wise Pricing -->
        <div class="card p-3 tab-content" id="itemwise">
            <h5 class="section-title">Item-wise Pricing (Individual Totals)</h5>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Notes</th>
                        <th>Unit</th>
                        <th>Quantity</th>
                        <th>Rate</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <select class="form-control item-select" name="item[]">
                                <option value="">Select Item</option>
                                @foreach($items as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                                <option value="custom">Custom Item</option>
                            </select>
                            <input type="text" name="custom_item[]" class="form-control mt-2 custom-input" placeholder="Enter Custom Item" style="display:none;">
                        </td>
                        <td><textarea class="form-control" name="notes[]" rows="1"></textarea></td>
                        <td>
                            <select class="form-control" name="unit[]">
                                <option>Sq.Ft</option><option>Sq.m</option><option>Inches</option>
                                <option>Centimeters</option><option>Meters</option><option>Pieces</option>
                                <option>Linear Ft</option><option>Lump Sum</option>
                            </select>
                        </td>
                        <td><input type="number" class="form-control qty" name="qty[]" value="0"></td>
                        <td><input type="number" class="form-control rate" name="rate[]" value="0"></td>
                        <td class="total">₹0</td>
                        <td><button type="button" class="btn btn-danger">🗑</button></td>
                    </tr>
                </tbody>
            </table>
            <button class="btn btn-success" type="button">+ Add Item</button>
        </div>

        <!-- Items List Only -->
        <div class="card p-3 tab-content" id="items">
            <h5 class="section-title">Items List Only</h5>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Notes</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <select class="form-control item-select" name="item[]">
                                <option value="">Select Item</option>
                                @foreach($items as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                                <option value="custom">Custom Item</option>
                            </select>
                            <input type="text" name="custom_item[]" class="form-control mt-2 custom-input" placeholder="Enter Custom Item" style="display:none;">
                        </td>
                        <td><textarea class="form-control" name="notes[]" rows="1" placeholder="Add notes..."></textarea></td>
                        <td><button type="button" class="btn btn-danger">🗑</button></td>
                    </tr>
                </tbody>
            </table>
            <button class="btn btn-success mt-2" type="button">+ Add Item</button>
        </div>
    </div>

    <div class="text-center my-3">
        <button type="submit" class="btn btn-primary"
                onclick="document.getElementById('formAction').value='save'">
            💾 Save Quotation
        </button>
        {{-- <button type="submit" class="btn btn-warning"
                onclick="document.getElementById('formAction').value='preview'">
            👁 Preview Quotation
        </button> --}}
    </div>
</form>





<!-- Styles -->
<style>
    .tab-content { display: none; }
    .tab-content.active { display: block; }
    .tab-btn {
  border-radius: 12px !important;
}
</style>

<!-- Script -->
<script>
document.addEventListener("DOMContentLoaded", () => {

    // === TAB SWITCHING ===
    const tabButtons = document.querySelectorAll(".tab-btn");
    const tabContents = document.querySelectorAll(".tab-content");

    tabButtons.forEach(btn => {
        btn.addEventListener("click", () => {
            tabButtons.forEach(b => b.classList.remove("btn-primary", "active"));
            tabButtons.forEach(b => b.classList.add("btn-light"));
            tabContents.forEach(c => c.classList.remove("active"));

            btn.classList.remove("btn-light");
            btn.classList.add("btn-primary", "active");
            document.getElementById(btn.dataset.tab).classList.add("active");
        });
    });

    // === INITIALIZE TABLES ===
    document.querySelectorAll(".tab-content").forEach(tab => {
        const addBtn = tab.querySelector(".btn-success"); 
        const tbody = tab.querySelector("tbody");

        if (addBtn && tbody) {
            addBtn.addEventListener("click", () => addNewRow(tbody));
        }

        // Init existing rows
        tbody?.querySelectorAll("tr").forEach(row => {
            attachEvents(row, tab.id);
        });
    });

    // === FUNCTIONS ===
    function addNewRow(tbody) {
        let newRow = tbody.rows[0].cloneNode(true);

        newRow.querySelectorAll("input, textarea, select").forEach(el => {
            if (el.classList.contains("qty") || el.classList.contains("rate")) {
                el.value = 0;
            } else {
                el.value = "";
                if (el.tagName === "SELECT") el.selectedIndex = 0;
            }
        });

        let totalCell = newRow.querySelector(".total");
        if (totalCell) totalCell.textContent = "₹0";

        tbody.appendChild(newRow);
        attachEvents(newRow, tbody.closest(".tab-content").id);
    }

    function attachEvents(row, tabId) {
        // Delete button
        const delBtn = row.querySelector(".btn-danger");
        if (delBtn) {
            delBtn.onclick = () => {
                const tbody = row.closest("tbody");
                if (tbody.rows.length > 1) {
                    row.remove();
                } else {
                    resetRow(row);
                }
                if (tabId === "detailed") updateGrandTotal();
            };
        }

        // Qty & Rate inputs
        const qty = row.querySelector(".qty");
        const rate = row.querySelector(".rate");
        if (qty && rate) {
            function updateTotal() {
                let total = (parseFloat(qty.value) || 0) * (parseFloat(rate.value) || 0);
                row.querySelector(".total").textContent = "₹" + total.toLocaleString();
                if (tabId === "detailed") updateGrandTotal();
            }
            qty.oninput = updateTotal;
            rate.oninput = updateTotal;
        }

        // Custom item select
        const select = row.querySelector(".item-select");
        const customInput = row.querySelector(".custom-input");
        if (select && customInput) {
            select.onchange = () => {
                customInput.style.display = select.value === "custom" ? "block" : "none";
            };
        }
    }

    function resetRow(row) {
        row.querySelectorAll("input, textarea, select").forEach(el => {
            if (el.classList.contains("qty") || el.classList.contains("rate")) el.value = 0;
            else if (el.tagName === "TEXTAREA") el.value = "";
            else if (el.tagName === "SELECT") el.selectedIndex = 0;
        });
        let totalCell = row.querySelector(".total");
        if (totalCell) totalCell.textContent = "₹0";
        const customInput = row.querySelector(".custom-input");
        if (customInput) customInput.style.display = "none";
    }

    // === GRAND TOTAL (Detailed Tab only) ===
   function updateGrandTotal(tabId) {
    let grandTotal = 0;
    document.querySelectorAll(`#${tabId} tbody tr`).forEach(row => {
        let totalText = row.querySelector(".total")?.textContent.replace(/[₹,]/g, "");
        grandTotal += parseFloat(totalText) || 0;
    });
    const totalBox = document.querySelector(`#${tabId} h5.mb-1`);
    if (totalBox) totalBox.textContent = "Grand Total: ₹" + grandTotal.toLocaleString();
}

});
</script>




    <!-- Terms & Conditions -->
    <div class="mt-4">
        <h4 class="text-center fw-bold">TERMS & CONDITIONS</h4>
        <p class="text-center">Please read carefully before proceeding with the project</p>

      <div class="row g-3">
  <div class="col-md-6">
    <div class="terms-box border-start border-success">
      <h6 class="text-success">💰 {{ $financialTerm->title }}</h6>
      {!! $financialTerm->description !!}
      
      <p><strong>{{ $financialTerm->heading1 }}</strong> {{ $financialTerm->subheading1 }}</p>
      <p><strong>{{ $financialTerm->heading2 }}</strong> {{ $financialTerm->subheading2 }}</p>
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
  
  <!-- center text below the box -->
  <p class="text-center" style="width:150px; margin-left:auto; margin-right:0;">
    <b>RC INTERIOR</b><br>
    <small>Authorized Signature</small>
  </p>
</div>

</div>


    <!-- Footer -->
    @include('partials.footer', ['settings' => $settings])
</div>



  @include('flash::message')
    <script>
        $('div.alert').not('.alert-important').delay(3000).fadeOut(350);
    </script>

</body>
</html>
<style>
@media print {
    .no-print {
        display: none !important;
    }
}
</style>
