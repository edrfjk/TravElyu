/*=============== SHOW HIDE PASSWORD LOGIN ===============*/
const passwordAccess = (loginPass, loginEye) =>{
   const input = document.getElementById(loginPass),
         iconEye = document.getElementById(loginEye)

   iconEye.addEventListener('click', () =>{
      // Change password to text
      input.type === 'password' ? input.type = 'text'
						              : input.type = 'password'

      // Icon change
      iconEye.classList.toggle('ri-eye-fill')
      iconEye.classList.toggle('ri-eye-off-fill')
   })
}
passwordAccess('password','loginPassword')

/*=============== SHOW HIDE PASSWORD CREATE ACCOUNT ===============*/
const passwordRegister = (loginPass, loginEye) =>{
   const input = document.getElementById(loginPass),
         iconEye = document.getElementById(loginEye)

   iconEye.addEventListener('click', () =>{
      // Change password to text
      input.type === 'password' ? input.type = 'text'
						              : input.type = 'password'

      // Icon change
      iconEye.classList.toggle('ri-eye-fill')
      iconEye.classList.toggle('ri-eye-off-fill')
   })
}
passwordRegister('passwordCreate','loginPasswordCreate')

/*=============== SHOW HIDE LOGIN & CREATE ACCOUNT ===============*/
const loginAcessRegister = document.getElementById('loginAccessRegister'),
      buttonRegister = document.getElementById('loginButtonRegister'),
      buttonAccess = document.getElementById('loginButtonAccess')

buttonRegister.addEventListener('click', () => {
   loginAcessRegister.classList.add('active')
})

buttonAccess.addEventListener('click', () => {
   loginAcessRegister.classList.remove('active')
})

document.querySelector(".login__register form").addEventListener("submit", function (e) {
    e.preventDefault();

    let names = document.getElementById("names").value;
    let surnames = document.getElementById("surnames").value;
    let email = document.getElementById("emailCreate").value;
    let password = document.getElementById("passwordCreate").value;

    let formData = new FormData();
    formData.append("names", names);
    formData.append("surnames", surnames);
    formData.append("email", email);
    formData.append("password", password);

    fetch("register.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        if (data === "success") {
            alert("Account created successfully! Please log in.");
            document.getElementById("loginButtonAccess").click(); // Switch to login form
        } else if (data === "email_exists") {
            alert("Email already registered! Try logging in.");
        } else {
            alert("Registration failed. Please try again.");
        }
    });
});

document.querySelector(".login__form").addEventListener("submit", function (event) {
    event.preventDefault();

    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;

    fetch("login.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `email=${email}&password=${password}`,
    })
    .then(response => response.text())
    .then(data => {
        if (data.trim() === "admin_success") {
            window.location.href = "admin/index.php"; // Redirect to admin panel
        } else if (data.trim() === "user_success") {
            window.location.href = "index.html"; // Redirect to user homepage
        } else {
            alert("Invalid email or password.");
        }
    });
});
