// document.addEventListener("DOMContentLoaded", function(){})
// $(document).ready(function(){}) // 2 baris ini udah gk dipake, yang dipake adalah yang di bawah ini
let productId = null;
let productName = null;
let uomId = null;
let categoryId = null;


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
            case "btn-addProduct":
                modalTitle.text("Add New Product");
                $("#btn-submit").text("Add Product");
                break;
            case "btn-editProduct":
                // const selectedRow = document.querySelector('#table-product tbody tr.selected');
                // const productName = selectedRow.dataset.name;
                $("#product-id").val(productId);
                $("#product-name").val(productName);
                $("#product-uom").val(uomId);
                $("#product-category").val(categoryId);
                $("#btn-submit").text("Update Product");
                modalTitle.text("Edit Product: " + productName);
                break;
            case "btn-deleteProduct":
                $("#product-id").val(productId);
                $("#product-name").val(productName);
                $("#product-uom").val(uomId);
                $("#product-category").val(categoryId);
                modalTitle.text("Delete Product");
                $("#btn-submit").text("Delete Product");
                break;
            default:
                break;
        }
    });

    $('#modalWindow').on('shown.bs.modal', function () {

    });
})

document.querySelectorAll("#table-category tbody tr.hoverable").forEach(tr => {
    tr.addEventListener('click', function () {
        document.querySelectorAll("#table-category tbody tr.hoverable").forEach(el => {
            el.classList.remove("selected")
        });
        this.classList.add("selected");
        categoryId = this.dataset.id;
        categoryName = this.dataset.category;
        crudPostProduct('read', categoryId);
    })
});

document.querySelectorAll("#table-product tbody tr.hoverable").forEach(tr => {
    tr.addEventListener('click', function () {
        document.querySelectorAll("#table-product tbody tr.hoverable").forEach(el => {
            el.classList.remove("selected")
        });
        this.classList.add("selected");
        productId = this.dataset.id;
        productName = this.dataset.name;
        uomId = this.dataset.uom;
        categoryId = this.dataset.category;
    })
});

document.getElementById("category").addEventListener("change", function () {
    crudAjaxProduct("read", this.value);
});

$("#btn-submit").on("click", () => {
    const btn_action = {
        "Add Product": "create",
        "Update Product": "update",
        "Delete Product": "delete"
    };

    let action = btn_action[$("#btn-submit").text()] || null;
    crudAjaxProduct(action, null);
});

function crudAjaxProduct(action, categoryId) {
    const formData = $("#formProduct").serialize();
    $.ajax({
        url: base_URL + "/module/crud/crudProduct.php",
        type: "POST",
        dataType: "json",
        data: {
            action: action,
            category: categoryId,
            productData: formData
        },
    })
        .done(function (result) {
            if (result["response"] === 1) {
                $("#tbl-product").html("");
                if (result["data"] != null) {
                    if (Array.isArray(result["data"]) && result["data"].length > 0) {
                        $("#tbl-product").html(generateTableProduct(result["data"]));
                    } else {
                        alert(result["data"]);
                        $('#modalWindow').modal("hide");
                        location.reload(true);
                    }
                } else {
                    $('#modalWindow').modal("hide");
                    location.reload(true);

                }
            } else {
                console.log(result["data"]);

            }
        })
        .fail(function (XHR, status, error) {
            alert(status);
        });
}

function generateTableProduct(data) {
    let html = ``;
    html += `
    <table class="table table-responsive">
        <thead><tr>
            <th>PRODUCT</th>
            <th>UOM</th>
        </tr></thead>
        <tbody>
    `;

    data.forEach(item => {
        html += `
            <tr class='hoverable' data-id='${item.id}' data-name='${item.product_name}' data-uom='${item.uom_id}' data-category='${item.category_id}'>
                <td>${item.product_name}</td>
                <td>${item.uom_name}</td>
            </tr>
        `;
    });

    html += `</tbody></table>`;
    return html;
}

function crudPostProduct(action, categoryId) {
    let data = {
        action: action,
        category: categoryId
    }
    $.post(base_URL + "/module/crud/crudProduct.php", data, function (result) {
        result = JSON.parse(result);
        $("tbl-product").html("");
        if (result.response === 1 && result.data.length > 0) {
            $("#tbl-product").html(generateTableProduct(result.data));
        }
    });
}