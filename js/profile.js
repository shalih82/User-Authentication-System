$(document).ready(function(){
    let token = localStorage.getItem('session');
    if(!token){
        window.location.href = "login.html";
    }
    $.ajax({
        type: 'POST',
        url: 'php/profile.php',
        data: {token: token, action: 'view'},
        success: function(response){
            let data = JSON.parse(response);
            let html = `
                <form id='profileUpdateForm'>
                    Username: ${data.username}<br>
                    Age: <input name='age' value='${data.age}'><br>
                    DOB: <input type='date' name='dob' value='${data.dob}'><br>
                    Contact: <input name='contact' value='${data.contact}'><br>
                    <button type='button' onclick='updateProfile()'>Update</button>
                </form>
            `;
            $('#profileContainer').html(html);
        }
    });
});

function updateProfile(){
    let token = localStorage.getItem('session');
    // Collect updated fields here
    $.ajax({
        type: 'POST',
        url: 'php/profile.php',
        data: $('#profileUpdateForm').serialize() + '&token=' + token + '&action=update',
        success: function(response){
            let res = JSON.parse(response);
            if(res.status === 'success'){
                alert('Profile updated!');
                // Optionally refresh the profile data
                location.reload();
            } else {
                alert('Update failed: ' + res.message);
            }
        }
    });
}
