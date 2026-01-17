$(document).on('click', '.delete_admin_btn', function () {
    var admin_id = $(this).attr('value');
    document.getElementById("delete_admin_id").value = admin_id;
});