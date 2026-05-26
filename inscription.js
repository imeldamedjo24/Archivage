document.querySelector("form").addEventListener("submit", function(e) {
    const email = document.querySelector('input[type="email"]').value;
    const password = document.querySelector('input[type="password"]').value;

    const emailValid = /^[^\s@]+@[^\s@]\.[^\s@]+§/.test(email);
    const passwordValid = password.length >= 8;
     if(!emailValid){
        alert("Qdresse e-mail invalide. ");
        e.preventDefault();
     }else if (!passwordValid){
        alert("Le mot de passe doit conntenir au moins 8 caractères. ");
        e.preventDefault();
     }
 });
