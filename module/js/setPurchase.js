let purchaseId = null;
let supplierName = null;
let purchaseDate = null;
let purchaseOrder = null;

window.addEventListener('DOMContentLoaded', (e) => {
    const purchasePeriod= document.getElementById("purchase_period");
    flatpickr(purchasePeriod, {
        mode: "range",
        locale: "id",
        maxDate: "today",
        dateFormat: "d-m-Y",
        onChange: function(selectedDates, dateStr, instance){
            if (selectedDates.length === 2){
                $.post(base_URL + "/module/crud/crudPurchase.php", {
                    action: "read",
                    periodDate: [formatDate(selectedDates[0]), formatDate(selectedDates[1])],
                }, 
                function (result) {
                    result = JSON.parse(result);
                    document.getElementById("purchase-header").innerHTML = "";
                    if (result.response === 1 && result.data.length > 0) {
                        document.getElementById("purchase-header").innerHTML = showPurchaseHeader(result.data);
                    }
                });
            }
        }
    });

    const tableHeader = document.getElementById("purchase-header");
    tableHeader.addEventListener("click", function(event) {
        const clickedRow = event.target.closest("tr.hoverable");
        if (clickedRow){
            document.querySelectorAll("#table-purchase tbody tr.hoverable").forEach(el => {
                el.classList.remove("selected")
            });
            clickedRow.classList.add("selected");

            $.post(base_URL + "/module/crud/crudPurchase.php", {
                action: "detail",
                purchaseId: clickedRow.dataset.id,
            },
            function (result) {
                console.log(result);
                result = JSON.parse(result);
                document.getElementById("purchase-detail").innerHTML = "";
                if (result.response === 1 && result.data.length > 0) {
                    document.getElementById("purchase-detail").innerHTML = showPurchaseDetail(result.data);
                }
            });
        } 

    }); 
});

$(function () {
    let triggerButton = null;
    // document.querySelectorAll('[data-bs-target="#modalWindow"]').forEach(btn =>{})
    $('[data-bs-target="#modalWindow"]').on('click', function () {
        triggerButton = $(this);
    });

    $('#modalWindow').on('shown.bs.modal', function () {
        if (!triggerButton) return;
        const modal = $(this);
        const modalTitle = modal.find(".modal-header h4");
        const btnId = triggerButton.attr("id");
        modalTitle.text("");

        switch (btnId) {
            case "btn-addPurchase":
                modalTitle.text("Add New Purchase");
                $("#btn-submit").text("Add Purchase");
                // kosongkan field
                $("#purchase-id").val(purchaseId);
                $("#supplier-name").val(supplierName);
                $("#purchase-date").val(purchaseDate);
                $("#purchase-order").val(purchaseOrder);
                break;
            case "btn-editPurchase":
                // const selectedRow = document.querySelector('#table-product tbody tr.selected');
                // const productName = selectedRow.dataset.name;
                $("#purchase-id").val(purchaseId);
                $("#supplier-name").val(supplierName);
                // $("#purchase-date").val(purchaseDate);
                // $("#purchase-order").val(purchaseOrder);
                $("#btn-submit").text("Update Purchase");
                modalTitle.text("Edit Purchase: ");
                break;
            case "btn-deletePurchase":
                $("#purchase-id").val(purchaseId);
                $("#supplier-name").val(supplierName);
                $("#purchase-date").val(purchaseDate);
                $("#purchase-order").val(purchaseOrder);
                modalTitle.text("Delete Purchase");
                $("#btn-submit").text("Delete Purchase");
                break;
            default:
                break;
        }
    });

    $('#modalWindow').on('shown.bs.modal', function () {

    });
})

$("#btn-addPurchase").on("click", function(){
    window.location.href = base_URL + "/module/crud/formPurchase.php";
});

// $("#btn-editPurchase").on("click", function(){
//     window.location.href = base_URL + "/public/module/crud/formPurchase.php";
// });

$("#btn-submit").on("click", () => {
    const btn_action = {
        "Add Purchase": "create",
        "Update Purchase": "update",
        "Delete Purchase": "delete"
    };

    let action = btn_action[$("#btn-submit").text()] || null;
    crudAjaxPurchase(action, null);
});

function showPurchaseHeader(data){
    let html = ``;
    html += `
    <table class="table table-responsive" id="table-purchase">
        <thead><tr>
            <th>Date</th>
            <th>Supplier</th>
            <th>Purchase Order</th>
            <th>Amount</th>
        </tr></thead>
        <tbody>
    `;

    data.forEach(item => {
        const dateParts = item.purchase_date.split("-");
        const formattheDate = `${dateParts[2]} ${dateParts[1]} ${dateParts[0]}`;
        const formattheTotalPurchase = Number(item.totalpurchase).toLocaleString("id-ID", {
            style: 'currency',
            currency: 'IDR',
            useGrouping: true,
            maximumFractionDigits: 0
        });

        html += `
            <tr class='hoverable' data-id='${item.id}'>
                <td>${formattheDate}</td>
                <td>${item.supplier_name}</td>
                <td>${item.purchase_order}</td>
                <td class="text-end">${formattheTotalPurchase}</td>
            </tr>
        `;
    });

    html += `</tbody></table>`;
    return html;
}

function showPurchaseDetail(data){
    let html = ``;
    html += `
    <table class="table table-responsive" id="table-detail">
        <thead><tr>
            <th>Produk</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>UOM</th>
            <th>Total</th>
        </tr></thead>
        <tbody>
    `;

    data.forEach(item => {
        html += `
            <tr class='hoverable' data-id='${item.id}'>
                <td>${item.product_name}</td>
                <td>${item.purchase_price}</td>
                <td>${item.purchase_qty}</td>
                <td>${item.purchase_uom}</td>
                <td class="text-end">${Number(item.purchase_price) * Number(item.purchase_qty)}</td>
            </tr>
        `;
    });

    html += `</tbody></table>`;
    return html;
}

function formatDate(theDate) {
    const formattedDate = [
        theDate.getFullYear(),
        (theDate.getMonth() + 1).toString().padStart(2, '0'),
        theDate.getDate().toString().padStart(2, '0')
    ].join("-"); // gunakan join, bukan json

    return formattedDate;
}

function generateTablePurchase(data) {
    let html = ``;
    html += `
    <table class="table table-responsive">
        <thead><tr>
            <th>Produk</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>UOM</th>
            <th>Total</th>
        </tr></thead>
        <tbody>
    `;

    data.forEach(item => {
        html += `
            <tr class='hoverable' data-id='${item.id}' data-produk='${item.product_name}' data-price='${item.purchase_price}'  data-quantity='${item.purchase_qty}' data-uom='${item.purchase_uom}' data-total='${item.purchase_price * item.purchase_qty}'>
                <td>${item.product_name}</td>
                <td>${item.purchase_price}</td>
                <td>${item.purchase_qty}</td>
                <td>${item.purchase_uom}</td>
                <td class="text-end">${item.purchase_price * item.purchase_qty}</td>
            </tr>
        `;
    });

    html += `</tbody></table>`;
    return html;
}

// function crudPostPurchase(action, purchaseId) {
//     let data = {
//         action: action,
//         purchase: purchaseId
//     }
//     $.post(base_URL + "/public/module/crud/crudPurchase.php", data, function (result) {
//         result = JSON.parse(result);
//         $("tbl-purchase").html("");
//         if (result.response === 1 && result.data.length > 0) {
//             $("#tbl-purchase").html(generateTablePurchase(result.data));
//         }
//     });
// }