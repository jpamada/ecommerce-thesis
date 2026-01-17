$(document).on('click', '.update_user_btn', function() {
    var user_id = $(this).attr('value');
    console.log(user_id);

    $.ajax({
        url: "includes/user-update.inc.php",
        method: "POST",
        data: {
            uid: user_id
        },
        dataType: "json",
        success: function(data) {
            $('#user_id').val(data.user_id);
            $('#user_fname').val(data.user_fname);
            $('#user_lname').val(data.user_lname);
            $('#username').val(data.username);
            $('#user_email').val(data.user_email);
            $('#user_contact').val(data.user_contact);
            $('#user_address').val(data.user_address);
            $('#user_password').val(data.user_password);
        }
    });
});
