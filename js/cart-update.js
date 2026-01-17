$(document).ready(function() {
    $(".itemQtr").on('change', function() {
        var $el = $(this).closest('tr');
        var cart_id = $el.find(".cart_id").val();
        var itemQtr = $el.find(".itemQtr").val();

        $.ajax({
            url: 'includes/cart-update.inc.php',
            method: 'POST',
            cache: false,
            data: {
                itemQtr: itemQtr,
                cart_id: cart_id,
            },
            success: function(response) {
                location.reload(true);
            }
        });
    });
});