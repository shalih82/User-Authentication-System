$('#registerForm').submit(function(e){
    e.preventDefault();
    $.ajax({
        type: 'POST',
        url: 'php/register.php',
        data: $(this).serialize(),
        success: function(response){
            if(response.trim() === "Registered successfully"){
                alert(response);
                window.location.href = "login.html";
            } else {
                alert("Registration failed: " + response);
            }
        }
    });
});
