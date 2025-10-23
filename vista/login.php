<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Mujeres Emprendedoras</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #737273ff, #474344ff);
            height: 100vh;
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

        .login-card {
            background-color: #fff;
            padding: 2.5rem;
            border-radius: 20px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        .login-card h1 {
            color: #686569ff;
            margin-bottom: 0.5rem;
        }

        .login-card p {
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

        .input-group input {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ccc;
            border-radius: 10px;
            font-size: 1rem;
            transition: 0.3s;
        }

        .input-group input:focus {
            border-color: #686569ff;
            outline: none;
            box-shadow: 0 0 5px rgba(166, 74, 201, 0.3);
        }

        .btn-login {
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

        .btn-login:hover {
            background-color: #686569ff;
        }

        .extra-links {
            margin-top: 1rem;
            display: flex;
            justify-content: space-between;
        }

        .extra-links a {
            color: #686569ff;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .extra-links a:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .login-card {
                margin: 1rem;
                padding: 2rem;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="login-card">
            <h1>Bienvenido</h1>
            <p>Accede a tu cuenta para continuar</p>
            <?php if (isset($_GET['error'])): ?>
                <div class="mensaje exito">¡Contraseña incorrecta!</div>
                <br>
            <?php elseif (isset($_GET['no'])): ?>
                <div class="mensaje error">Usuario no registrado.</div>
                <br>
            <?php endif; ?>

            <!-- Formulario listo para procesar con PHP -->
            <form action="../controlador/usuarias_c.php?accion=ingresar" method="POST">
                <div class="input-group">
                    <label for="correo">Correo electrónico</label>
                    <input type="email" id="correo" name="correo" placeholder="ejemplo@correo.com" required>
                </div>

                <div class="input-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn-login">Iniciar sesión</button>

                <div class="extra-links">
                    <a href="registrar.php">Crear una cuenta</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>