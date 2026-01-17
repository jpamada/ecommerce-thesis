$(document).on('click', '.update_product_btn', function () {
    var product_id = $(this).attr('value');
    console.log(product_id)

    $.ajax({
        url: "includes/product-update.inc.php",
        method: "POST",
        data: {
            pid: product_id
        },
        dataType: "json",
        success: function (data) {
            $('#product_id').val(data.product_id);
            $('#product_name').val(data.product_name);
            $('#product_category').val(data.product_category);
            $('#product_price').val(data.product_price);
            $('#product_quantity').val(data.product_quantity);
            $('#product_desc').val(data.product_desc);
            

            var radioButtons = document.getElementsByName('product_category');
            radioButtons.forEach(function (radio) {
                if (radio.value === data.product_category) {
                    radio.checked = true;
                }
            });
        }
    });
});