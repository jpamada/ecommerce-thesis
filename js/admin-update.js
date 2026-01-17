$(document).on('click', '.update_admin_btn', function() {
    var admin_id = $(this).attr('value');
    console.log(admin_id);
    $.ajax({
        url: "includes/admin-update.inc.php",
        method: "POST",
        data: {
            aid: admin_id
        },
        dataType: "json",
        success: function(data) {
            $('#admin_id').val(data.admin_id);
            $('#admin_fname').val(data.admin_fname);
            $('#admin_lname').val(data.admin_lname);
            $('#admin_username').val(data.admin_username);
            $('#admin_email').val(data.admin_email);
            $('#admin_contact').val(data.admin_contact);
            $('#admin_password').val(data.admin_password);
        }
    });
});
