$(document).on('click', '.update_order_btn', function () {
    var order_id = $(this).attr('value');
    console.log(order_id)

    $.ajax({
        url: "includes/orders-update.inc.php",
        method: "POST",
        data: {
            orderid: order_id
        },
        dataType: "json",
        success: function (data) {
            $('#status').val(data.status);
            
            var radioButtons = document.getElementsByName('status');
            radioButtons.forEach(function (radio) {
                if (radio.value === data.status) {
                    radio.checked = true;
                }
            });
        }
    });
});