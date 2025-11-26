let rowCount = 0;
let productSelect = `<option value="">Pilih Produk</option>` +
    productData.map(p => `<option value="${p.id}">${p.product_name}</option> `).join('');
let rowProduct;
let totalRow = [];
let lastSavedData = null;


$(function () {
    $("#sales-date").val(formatDate(new Date()));
    generateRow();
});

function generateRow() {
    rowCount++;
    const row = $(`
        <div class="grid row-line mb-1 align-items-end" data-index="${rowCount}">
            <select name="productId[]" class="col product-select form-select border-0">${productSelect}</select>
            <span name="sales-price[]" class="col sales-price pe-2 text-end"></span>
            <input type="number" name="sales-qty[]" class="col sales-qty text-end pe-2 border-0">
            <span name="uom[]" class="col uom"></span>
            <span name="total[]" class="col total text-end pe-2"></span>
            <button type="button" class="btn btn-danger btn-delete">🗑️</button>
        </div>
    `);
    $("#detail").append(row);
}

$(document).on("change", ".product-select", function () {
    const row = $(this).closest(".row-line");
    rowProduct = productData.find(p => p.id == $(this).val());
    const uom = uomData.find(u => u.id == rowProduct.uom_id);
    if (rowProduct) {
        row.find(".sales-price").text(formatNumber(rowProduct.sales_price));
        row.find(".uom").text(uom.uom_name);
        row.find(".sales-qty").focus();
    }
});

$(document).on("blur", ".sales-qty", function () {
    const row = $(this).closest(".row-line");
    const index = row.data("index");
    const price = parseFloat(rowProduct.sales_price);
    const total = price * $(this).val();
    totalRow[index] = total;
    row.find(".total").text(formatNumber(total));
    updateSummary();
    if (parseFloat($(this).val()) > 0 && row.is(":last-child")) {
        generateRow();
    }
});

$(document).on("click", ".btn-delete", function () {
    const row = $(this).closest(".row-line");
    const index = row.data("index");
    row.remove();
    totalRow[index] = 0;
    updateSummary();
});

$(document).on("click", "#btn-save", (e) => {
    e.preventDefault();
    const rows = [];
    $(".row-line").each(function () {
        const row = $(this);
        const qty = parseFloat(row.find(".sales-qty").val()) || 0;
        if (qty <= 0) return;

        const productId = row.find(".product-select").val();
        const rowProduct = productData.find(p => p.id == productId);
        rows.push({
            productId: productId,
            salesPrice: rowProduct.sales_price,
            salesQty: qty,
            uomId: rowProduct.uom_id
        });
    });

    $.ajax({
        url: base_URL + "/api/classRouter.php",
        method: "POST",
        data: JSON.stringify({
            module: "sales",
            action: "save",
            salesDate: $("#sales-date").val(),
            customerId: $("#customer").val(),
            salesOrder: $("#sales-order").val(),
            items: rows
        }),
        contentType: "application/json",
        dataType: "json",
        success: result => {
            console.log("Server Response: ", result);
            if (result.status === "ok") {
                alert(result.message);
                lastSavedData = {
                    salesId: result.data.sales_id,
                    salesOrder: result.data.sales_order,
                    salesDate: result.data.salesDate,
                    customerId: $("#customer").val()
                }; // tambahkan ini
            } else {
                alert("Gagal: " + result.message);
            }
        },

        error: xhr => {
            console.error("Error:", xhr.responseText);
            alert("Terjadi kesalahan koneksi ke server");
        }
    });
});


$(document).on("click", "#btn-print", (e) => {
    e.preventDefault();

    if (!lastSavedData) {
        alert("Belum ada transaksi yang disimpan!");
        return;
    }

    $.ajax({
        url: base_URL + "/api/classRouter.php",
        method: "POST",
        data: JSON.stringify({
            module: "sales",
            action: "getInvoice",
            salesId: lastSavedData.salesId
        }),
        contentType: "application/json",
        dataType: "json",
        success: (result) => {
            if (result.header) {
                showInvoice(result.header, result.details);
            } else {
                alert("Gagal mengambil data invoice.");
            }
        },
        error: () => {
            alert("Kesalahan koneksi saat mengambil invoice.");
        }
    })
});

function showInvoice(header, details) {
    // Buat isi tabel
    
    let rowsHtml = details.map((item, idx) => {
        const no = idx + 1;
        const total = item.sales_qty * item.sales_price;
        return `
            <tr>
                <td>${no}</td>
                <td>${item.product_name}</td>
                <td class="text-end">${item.sales_qty}</td>
                <td class="text-end">${formatNumber(item.sales_price)}</td>
                <td class="text-end">${formatNumber(total)}</td>
            </tr>
        `;
    }).join("");

    // Hitung total akhir
    let salesTotal = details.reduce((sum, item) => sum + (item.sales_qty * item.sales_price), 0);
    let discountPercent = parseFloat($("#discount-percent").val() || 0);
    let discountValue = salesTotal * (discountPercent / 100);
    let subTotalAfterDiscount = salesTotal - discountValue;
    let taxRate = 0.10;
    let taxValue = subTotalAfterDiscount * taxRate;
    let grandTotal = subTotalAfterDiscount + taxValue;

    // Buat HTML modal
    let html = `
        <div class="modal fade" id="ModalInvoice" tabindex="-1" aria-labelledby="ModalInvoiceLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title w-100 text-center" id="ModalInvoiceLabel">TahsinAqs Store</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p><strong>Sales Order:</strong> ${header.sales_order}</p>
                        <p><strong>Tanggal:</strong> ${header.sales_date}</p>
                        <p><strong>Customer:</strong> ${header.customer_name}</p>
                        
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Produk</th>
                                    <th class="text-end">Qty</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${rowsHtml}
                            </tbody>
                        </table>
                        <div class="invoiceSummary mt-3" style="width: 40%; float: right;">
                            <div class="d-flex justify-content-between">
                                <div><strong>Total Penjualan</strong></div>
                                <div>${formatNumber(salesTotal)}</div>
                            </div>
                            <div class="d-flex justify-content-between">
                                <div>Diskon (${discountPercent}%)</div>
                                <div>-${formatNumber(discountValue)}</div>
                            </div>
                            <div class="d-flex justify-content-between">
                                <div>Pajak (10%)</div>
                                <div>${formatNumber(taxValue)}</div>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between fw-bold">
                                <div>Grand Total</div>
                                <div>${formatNumber(grandTotal)}</div>
                        </div>
                    </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="button" class="btn btn-primary" id="btn-modal-print">Cetak</button>
                    </div>
                </div>
            </div>
        </div>
    `;

    // Pastikan tidak ada modal duplikat
    $("#ModalInvoice").remove();
    $("body").append(html);

    // Tampilkan modal
    setTimeout(() => {
        const modalElement = document.getElementById("ModalInvoice");
        if (!modalElement) {
            console.error("ModalInvoice tidak ditemukan di DOM!");
            return;
        }

        if (typeof bootstrap === "undefined" || !bootstrap.Modal) {
            console.error("Bootstrap Modal belum aktif. Pastikan file JS Bootstrap sudah dimuat.");
            alert("Bootstrap belum aktif di halaman ini.");
            return;
        }

        const modal = new bootstrap.Modal(modalElement);
        modal.show();
    }, 100);

    // Event tombol Cetak
    $(document).off("click", "#btn-modal-print").on("click", "#btn-modal-print", function () {
        // Buat tampilan print sederhana
        let printWindow = window.open("", "_blank");
        printWindow.document.write(`
            <html>
                <head>
                    <title>Invoice ${header.sales_order}</title>
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
                    <style>
                        body { 
                            font-family: Arial, sans-serif; 
                            margin: 20px;
                            color: #333;
                        }

                        .invoice-header {
                            text-align: center;
                            border-bottom: 2px solid #000;
                            padding-bottom: 10px;
                            margin-bottom: 20px;
                        }
                        
                        .store-name {
                            font-size: 24px;
                            font-weight: bold;
                        }

                        .store-info {
                            font-size: 14px;
                            line-height: 1.4;
                        }

                        table { 
                            width: 100%; 
                            border-collapse: collapse; 
                            margin-top: 10px; 
                        }

                        th, td { 
                            border: 1px solid #000; 
                            padding: 8px; 
                        }

                        th { 
                            background-color: #f0f0f0; 
                        }

                        .text-end { 
                            text-align: right; 
                        }
                    </style>
                </head>
                <body>
                    <div class="invoice-header">
                        <div class="store-name">TahsinAqs Store</div>
                        <hr>
                        <div class="store-info">
                            Jl. H. Nawi No. 15, Ciputat, Tangerang Selatan<br> 
                            Email: <a href="mailto:info@tahsinaqsstore.com">info@tahsinaqsstore.com</a> | Telp: +62 812-3456-7890
                        </div>
                    </div>

                    <p><strong>Sales Order:</strong> ${header.sales_order}</p>
                    <p><strong>Tanggal:</strong> ${header.sales_date}</p>
                    <p><strong>Customer:</strong> ${header.customer_name}</p>

                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Produk</th>
                                <th class="text-end">Qty</th>
                                <th class="text-end">Harga</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${rowsHtml}
                        </tbody>
                        
                    </table>
                    <div class="invoiceSummary mt-3" style="width: 40%; float: right;">
                        <div class="d-flex justify-content-between">
                            <div><strong>Total Penjualan</strong></div>
                            <div>${formatNumber(salesTotal)}</div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <div>Diskon (${discountPercent}%)</div>
                            <div>-${formatNumber(discountValue)}</div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <div>Pajak (10%)</div>
                            <div>${formatNumber(taxValue)}</div>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold">
                            <div>Grand Total</div>
                            <div>${formatNumber(grandTotal)}</div>
                        </div>
                    </div>
                </body>
            </html>
        `);
        printWindow.document.close();
        printWindow.focus();
        printWindow.print();
    });
}



function updateSummary() {
    // total penjualan (Total Penjualan, Diskon, Pajak, Graand Total)
    const salesTotal = totalRow.reduce((acc, curr) => acc + curr, 0);
    const discountPercent = parseFloat($("#discount-percent").val() || 0) / 100;

    //Perhitungan Diskon
    const discountValue = salesTotal * discountPercent;

    //perhitungan pajak (10%)
    const subTotalAfterDiscount = salesTotal - discountValue;
    const taxRate = 0.10; //10%
    const taxValue = subTotalAfterDiscount * taxRate;

    //Perhitungan Grand Total
    const grandTotal = subTotalAfterDiscount + taxValue;

    //Tampilan di UI
    $("#sales-total").text(formatNumber(salesTotal));
    $("#discount-value").text(formatNumber(discountValue));
    $("#tax-value").text(formatNumber(taxValue));
    $("#grand-total").text(formatNumber(grandTotal));
};

$(document).on("input", "#discount-percent", function () {
    updateSummary();
});


function formatNumber(theValue) {
    return parseFloat(theValue || 0).toLocaleString("id-ID");
}

function formatDate(theDate) {
    const formattedDate = [
        theDate.getDate().toString().padStart(2, '0'),
        (theDate.getMonth() + 1).toString().padStart(2, '0'),
        theDate.getFullYear()
    ].join("-");

    return formattedDate;
}
