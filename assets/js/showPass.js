const password = document.getElementById("password");
const showPassword = document.getElementById("showPassword");

showPassword.addEventListener("change", function () {

    if(this.checked){
        password.type = "text";
    }else{
        password.type = "password";
    }

});