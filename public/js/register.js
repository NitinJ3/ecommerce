const button = document.querySelector('.toggle-password');
const input = document.querySelector('.password-input');
button.addEventListener('click',()=>{
    input.type = input.type === 'password' ? 'text' : 'password';

})


   document.getElementById("registerForm").addEventListener("submit", function (e) {

    const name = document.querySelector('input[name="name"]').value.trim();
    const email = document.querySelector('input[name="email"]').value.trim();
    const password = document.querySelector('input[name="password"]').value.trim();
    const mobile = document.querySelector('input[name="mobile"]').value.trim();

    const errorList = document.querySelector(".errorMsg");
    errorList.innerHTML = ""; // clear old errors

    let errors = [];

    // ✅ Name validation (letters & spaces only, 3-30 chars)
    const nameRegex = /^[A-Za-z ]{3,30}$/;
    if (!nameRegex.test(name)) {
        errors.push(" Frontend: Name must be 3-30 letters only.");
    }

    // ✅ Email validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        errors.push(" Frontend: Please enter a valid email address.");
    }

    // ✅ Password validation
    // Minimum 8 chars, 1 uppercase, 1 lowercase, 1 number
    const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;
    if (!passwordRegex.test(password)) {
        errors.push(" Frontend: Password must be 8+ chars, include uppercase, lowercase & number.");
    }

    // ✅ Mobile validation (10 digits)
    const mobileRegex = /^[0-9]{10}$/;
    if (!mobileRegex.test(mobile)) {
        errors.push("Frontend: Mobile number must be exactly 10 digits.");
    }

    // If errors exist → stop form submit
    if (errors.length > 0) {
        e.preventDefault(); // only prevent if errors exist

        errors.forEach(function(error) {
            const li = document.createElement("li");
            li.textContent = error;
            errorList.appendChild(li);
        });
    }

});
