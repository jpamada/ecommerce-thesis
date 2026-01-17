$(document).on('click', '.cartbtn', function() {
    var pid = $(this).attr('value');
    var $el = $(this).closest('span');
    var product_quantity = $el.find(".product_quantity").val();

    $.ajax({
        url: "includes/cart.inc.php",
        method: "POST",
        data: {id:pid, product_quantity:product_quantity},
        dataType: "json",
        success: function () {
        }
    });
});