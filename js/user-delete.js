$(document).on('click', '.delete_user_btn', function () {
    var user_id = $(this).attr('value');
    document.getElementById("delete_user_id").value = user_id;
});