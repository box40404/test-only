<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://smartcaptcha.cloud.yandex.ru/captcha.js" defer></script>
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-body p-4">
                        <h3 class="card-title text-center mb-4">Вход</h3>

                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger small"><?= $error ?></div>
                        <?php endif; ?>

                        <form action="" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Почта или телефон:</label>
                                <input type="text" name="phone_or_email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Пароль:</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            
                            <div id="captcha-container" class="smart-captcha mb-3" 
                                 data-sitekey="ysc1_njwT4A4DzNxx0vTpsf3WQi1iLH8tbFQIxGhA3unr72f36921"></div>

                            <button type="submit" class="btn btn-primary w-100">Войти</button>
                        </form>
                        <div class="mt-3 text-center">
                            <small>Нет аккаунта? <a href="/register">Регистрация</a></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>