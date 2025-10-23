<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Registro de Emprendedoras</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #686569ff, #767272ff);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .register-card {
            background-color: #fff;
            padding: 2.5rem;
            border-radius: 20px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        .register-card h1 {
            color: #686569ff;
            margin-bottom: 0.5rem;
        }

        .register-card p {
            color: #555;
            margin-bottom: 1.5rem;
        }

        .input-group {
            text-align: left;
            margin-bottom: 1.2rem;
        }

        .input-group label {
            display: block;
            color: #333;
            font-weight: 500;
            margin-bottom: 0.3rem;
        }

        .input-group input,
        .input-group select {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ccc;
            border-radius: 10px;
            font-size: 1rem;
            transition: 0.3s;
        }

        .input-group input:focus,
        .input-group select:focus {
            border-color: #686569ff;
            outline: none;
            box-shadow: 0 0 5px rgba(166, 74, 201, 0.3);
        }

        .btn-register {
            width: 100%;
            background-color: #686569ff;
            color: #fff;
            padding: 0.9rem;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-register:hover {
            background-color: #686569ff;
        }

        .extra-links {
            margin-top: 1rem;
            text-align: center;
        }

        .extra-links a {
            color: #686569ff;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .extra-links a:hover {
            text-decoration: underline;
        }

        /* Mensajes de éxito o error */
        .mensaje {
            padding: 10px;
            margin-bottom: 10px;
            text-align: center;
            border-radius: 5px;
            width: 90%;
            max-width: 400px;
            margin: 15px auto;
            font-weight: 500;
        }

        .exito {
            background: #c8f7c5;
            color: #2e7d32;
        }

        .error {
            background: #ffcdd2;
            color: #c62828;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .register-card {
                margin: 1rem;
                padding: 2rem;
            }
        }
    </style>
    <script>
        function validarFormulario() {
            const pass = document.getElementById("password").value;
            const pass2 = document.getElementById("password2").value;

            if (pass !== pass2) {
                alert("Las contraseñas no coinciden");
                return false;
            }
            if (pass.length < 8) {
                alert("La contraseña debe tener al menos 8 caracteres");
                return false;
            }
            return true;
        }
    </script>
</head>

<body>
    <?php if (isset($_GET['exito'])): ?>
        <div class="mensaje exito">¡Registro exitoso!</div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="mensaje error">Ocurrió un error al registrar.</div>
    <?php endif; ?>

    <div class="container">
        <div class="register-card">
            <h1>Registro de Usuario</h1>
            <p>Completa tus datos para unirte a la comunidad</p>

            <form action="../controlador/usuarias_c.php?accion=registrar" method="POST" onsubmit="return validarFormulario()">
                <input type="hidden" name="rol" value="">
                <div class="input-group">
                    <label>Tipo de Identificación</label>
                    <select name="tipo_identificacion" required>
                        <option disabled selected value="">Selecciona una opción</option>
                        <option value="CC">Cédula de Ciudadanía</option>
                        <option value="TI">Tarjeta de Identidad</option>
                        <option value="CE">Cédula de Extranjería</option>
                    </select>
                </div>

                <div class="input-group">
                    <label>Número de identificación</label>
                    <input type="text" name="numero_identificacion" required>
                </div>

                <div class="input-group">
                    <label>Nombre completo</label>
                    <input type="text" name="nombre" required>
                </div>

                <div class="input-group">
                    <label>Correo electrónico</label>
                    <input type="email" name="correo" required>
                </div>

                <div class="input-group">
                    <label>Número de celular</label>
                    <input type="text" name="celular" required>
                </div>

                <div class="input-group">
                    <label>Intereses</label>
                    <input type="text" name="intereses" placeholder="Ej: Finanzas, Marketing" required>
                </div>

                <div class="input-group">
                    <label>Contraseña</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="input-group">
                    <label>Confirmar contraseña</label>
                    <input type="password" id="password2" required>
                </div>

                <button type="submit" class="btn-register">Registrarse</button>

                <div class="extra-links">
                    <a href="login.php">¿Ya tienes cuenta? Inicia sesión</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>