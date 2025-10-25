document.addEventListener("DOMContentLoaded", () => {
  const container = document.querySelector(".auth-container");
  const loginForm = document.getElementById("login-form");
  const registerForm = document.getElementById("register-form");
  const toRegister = document.getElementById("switch-to-register");
  const toLogin = document.getElementById("switch-to-login");

  if (toRegister) {
    toRegister.addEventListener("click", (e) => {
      e.preventDefault();
      container.classList.add("swap");
      loginForm.classList.add("hidden");
      registerForm.classList.remove("hidden");
    });
  }

  if (toLogin) {
    toLogin.addEventListener("click", (e) => {
      e.preventDefault();
      container.classList.remove("swap");
      registerForm.classList.add("hidden");
      loginForm.classList.remove("hidden");
    });
  }
});
