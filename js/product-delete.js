$(document).on('click', '.delete_product_btn', function () {
    var product_id = $(this).attr('value');

    document.getElementById("delete_product_id").value = product_id;
});