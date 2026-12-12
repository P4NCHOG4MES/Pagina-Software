<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RADIOSHACK</title>
    <link rel="stylesheet" href="iniciodesesion.css">
    <body>
            <header>
                <h1>Iniciar sesion o Registrarse</h1>
            </header>
         <!-- Formulario de pago -->
         <div class="checkout-form">
                <div class="container" id="login-container">
                    <h2>Inicio de Sesión</h2>
                    <form id="loginForm">
                        <label for="login-email">Correo Electrónico</label>
                        <input type="email" id="login-email" name="login-email" required>
                
                        <label for="login-password">Contraseña</label>
                        <input type="password" id="login-password" name="login-password" required>
                
                        <button type="button" onclick="login()">Iniciar Sesión</button>
                        <button type="button" onclick="showRegister()">Crear Cuenta</button>
                    </form>
                    <div class="message" id="login-message"></div>
                </div>
                
                <div class="container" id="register-container" style="display: none;">
                    <h2>Registro</h2>
                    <form id="registerForm">
                        <label for="register-email">Correo Electrónico</label>
                        <input type="email" id="register-email" name="register-email" required>
                
                        <label for="register-password">Contraseña</label>
                        <input type="password" id="register-password" name="register-password" required>
                
                        <button type="button" onclick="register()">Registrar</button>
                        <button type="button" onclick="showLogin()">Cancelar</button>
                    </form>
                    <div class="message" id="register-message"></div>
                </div>
                
                <script>
                    let users = [];
                
                    function showRegister() {
                        document.getElementById('login-container').style.display = 'none';
                        document.getElementById('register-container').style.display = 'block';
                    }
                
                    function showLogin() {
                        document.getElementById('register-container').style.display = 'none';
                        document.getElementById('login-container').style.display = 'block';
                    }
                
                    function register() {
                        const email = document.getElementById('register-email').value;
                        const password = document.getElementById('register-password').value;
                
                        if (email && password) {
                            users.push({ email: email, password: password });
                            document.getElementById('register-message').innerText = 'Registro exitoso. Ahora puedes iniciar sesión.';
                            setTimeout(() => {
                                showLogin();
                            }, 2000);
                        } else {
                            document.getElementById('register-message').innerText = 'Por favor, completa todos los campos.';
                        }
                    }
                
                    function login() {
                        const email = document.getElementById('login-email').value;
                        const password = document.getElementById('login-password').value;
                
                        const user = users.find(user => user.email === email && user.password === password);
                
                        if (user) {
                            document.getElementById('login-message').innerText = 'Inicio de sesión exitoso.';
                        } else {
                            document.getElementById('login-message').innerText = 'Correo electrónico o contraseña incorrectos.';
                        }
                    }
                </script>
            </body>
            </html>