$('#loginForm').submit(function(e){
    e.preventDefault();
    $.ajax({
        type: 'POST',
        url: 'php/login.php',
        data: $(this).serialize(),
        success: function(response){
            let res = JSON.parse(response);
            if(res.status === 'success'){
                localStorage.setItem('session', res.token);
                window.location.href = "profile.html";
            } else {
                alert('Login failed!');
            }
        }
    });
});
