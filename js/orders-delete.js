$(document).on('click', '.delete_order_btn', function () {
    var order_id = $(this).attr('value');
    document.getElementById("delete_order_id").value = order_id;
    $('#order_id').val(data.order_id);

});