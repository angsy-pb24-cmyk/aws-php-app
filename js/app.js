// ============================================================================
// General Functions
// ============================================================================



// ============================================================================
// Page Load (jQuery)
// ============================================================================

$(() => {

    // Autofocus
    $('form :input:not(button):first').focus();
    $('.err:first').prev().focus();
    $('.err:first').prev().find(':input:first').focus();
    
    // Confirmation message
    $('[data-confirm]').on('click', e => {
        const text = e.target.dataset.confirm || 'Are you sure?';
        if (!confirm(text)) {
            e.preventDefault();
            e.stopImmediatePropagation();
        }
    });

    // Initiate GET request
    $('[data-get]').on('click', e => {
        e.preventDefault();
        const url = e.target.dataset.get;
        location = url || location;
    });

    // Initiate POST request
    $('[data-post]').on('click', e => {
        e.preventDefault();
        const url = e.target.dataset.post;
        const f = $('<form>').appendTo(document.body)[0];
        f.method = 'POST';
        f.action = url || location;
        f.submit();
    });

    // Reset form
    $('[type=reset]').on('click', e => {
        e.preventDefault();
        location = location;
    });

    // Auto uppercase
    $('[data-upper]').on('input', e => {
        const a = e.target.selectionStart;
        const b = e.target.selectionEnd;
        e.target.value = e.target.value.toUpperCase();
        e.target.setSelectionRange(a, b);
    });

    // Photo preview
    $('label.upload input[type=file]').on('change', e => {
        const f = e.target.files[0];
        const img = $(e.target).siblings('img')[0];

        if (!img) return;

        img.dataset.src ??= img.src;

        if (f?.type.startsWith('image/')) {
            img.src = URL.createObjectURL(f);
        }
        else {
            img.src = img.dataset.src;
            e.target.value = '';
        }
    });

});
// Modal Functions
function openModal() {
    $("#modalTitle").text("Add New Product");
    $("#productModal form")[0].reset();
    $(".mustMsg").hide();
    $(".pHolder").removeClass("error success");
    $(".hiddens").hide();
    $("#imgPreview").hide();
    $("#npAvailable").show();
    $("#productModal").show();
    $("#isEditing").val("0");
    $("#prodImg").attr('required', true);
    isEditing = false;
}

function closeModal() {
    $("#productModal").hide();
}

// Delete Product
function deleteProduct(prodID, productName) {
    if (confirm(`Delete "${productName}"?`)) {
        window.location.href = `?delete=${prodID}`;
    }
}

// Image Preview
function previewImage() {
    const file = $("#prodImg")[0].files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = (e) => {
            $("#imgPreview").attr("src", e.target.result).show();
            $("#npAvailable").hide();
        };
        reader.readAsDataURL(file);
    } else {
        $("#imgPreview").hide();
        $("#npAvailable").show();
    }
}

// Form Field Validations
function validateName() {
    const name = $("#prodName").val().trim();
    const $error = $("#prodNameError");

    if (!name) {
        $error.text("Product name is required").show();
        return false;
    }
    if (name.length < 3) {
        $error.text("Must be at least 3 characters").show();
        return false;
    }
    $error.hide();
    return true;
}

function validateDescription() {
    const desc = $("#prodDesc").val().trim();
    const $error = $("#prodDescError");

    if (!desc) {
        $error.text("Description is required").show();
        return false;
    }
    if (desc.length < 10) {
        $error.text("Must be at least 10 characters").show();
        return false;
    }
    $error.hide();
    return true;
}

function validatePrice() {
    const price = $("#prodPrice").val().trim();
    const $error = $("#prodPriceError");

    if (!price) {
        $error.text("Price is required").show();
        return false;
    }
    if (price.includes("e")) {
        $error.text("Use numbers only (e.g. 10.99)").show();
        return false;
    }
    if (!/^\d+\.\d{2}$/.test(price)) {
        $error.text("Must have exactly 2 decimal places").show();
        return false;
    }
    if (parseFloat(price) <= 0) {
        $error.text("Must be greater than 0").show();
        return false;
    }
    $error.hide();
    return true;
}

function validateImage() {
    const file = $("#prodImg")[0].files[0];
    const $error = $("#prodImgError");

    if (!isEditing && !file) {
        $error.text("Image is required").show();
        return false;
    }

    if (file) {
        const validTypes = ["image/jpeg", "image/png", "image/webp"];

        if (!validTypes.includes(file.type)) {
            $error.text("Only JPG/PNG/WEBP allowed").show();
            return false;
        }
        if (file.size > 2 * 1024 * 1024) {
            $error.text("Max size 2MB").show();
            return false;
        }
    }
    $error.hide();
    return true;
}

// Real-time validation
$("#prodName").on("input", function () {
    $(this).toggleClass("error", !validateName())
        .toggleClass("success", validateName());
});

$("#prodDesc").on("input", function () {
    $(this).toggleClass("error", !validateDescription())
        .toggleClass("success", validateDescription());
});

$("#prodPrice").on("input", function () {
    $(this).toggleClass("error", !validatePrice())
        .toggleClass("success", validatePrice());
}).on("keypress", function (e) {
    if (e.key === "e" || e.key === "E") e.preventDefault();
});

$("#prodImg").on("change", function () {
    const isValid = validateImage();
    $(this).toggleClass("error", !isValid)
        .toggleClass("success", isValid);
    previewImage();
});

// Form Submission
$("form").submit(function (e) {
    e.preventDefault();

    const isNameValid = validateName();
    const isDescValid = validateDescription();
    const isPriceValid = validatePrice();
    const isImageValid = validateImage();

    // Update UI states
    $("#prodName").toggleClass("success", isNameValid);
    $("#prodDesc").toggleClass("success", isDescValid);
    $("#prodPrice").toggleClass("success", isPriceValid);
    $("#prodImg").toggleClass("success", isImageValid);

    if (isNameValid && isDescValid && isPriceValid && isImageValid) {
        this.submit();
    }
});
$(document).ready(function() {
    // Add to cart functionality
    $('.addToCartBtn').on('click', function() {
        alert('Product added to cart!');
        });
    
    // Buy now functionality
    $('.buyNowBtn').on('click', function() {
        window.open('checkout.php', '_self');
    });
    
    // Quantity buttons
    $('.quantityBtn.plus').on('click', function() {
        const input = $(this).siblings('.quantityInput');
        if (parseInt(input.val()) < 10) {
            input.val(parseInt(input.val()) + 1);
        }
    });
    
    $('.quantityBtn.minus').on('click', function() {
        const input = $(this).siblings('.quantityInput');
        if (parseInt(input.val()) > 1) {
            input.val(parseInt(input.val()) - 1);
        }
    });
});
