$(document).on('click', '.delete_cart_btn', function () {
    var cart_id = $(this).attr('value');
    document.getElementById("delete_cart_id").value = cart_id;
});