<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="/">Мой Профиль</a>
            <a href="/logout" class="btn btn-outline-light btn-sm">Выйти</a>
        </div>
    </nav>

    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                
                <?php if (!empty($message)): ?>
                    <div class="alert alert-success"><?= $message ?></div>
                <?php endif; ?>
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white"><strong>Личные данные</strong></div>
                    <div class="card-body">
                        <form action="/account/info/change" method="POST">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Имя:</label>
                                    <input type="text" name="login" class="form-control" value="<?= $user['login'] ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Телефон:</label>
                                    <input type="tel" name="phone" class="form-control" value="<?= $user['phone'] ?>">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Электронная почта:</label>
                                <input type="email" name="email" class="form-control" value="<?= $user['email'] ?>" required>
                            </div>
                            <button type="submit" class="btn btn-success">Сохранить изменения</button>
                        </form>
                    </div>
                </div>

                <div class="card shadow-sm border-warning">
                    <div class="card-header bg-white"><strong>Безопасность</strong></div>
                    <div class="card-body">
                        <p class="text-muted small">Оставьте поля пустыми, если не хотите менять пароль</p>
                        <form action="/account/password/change" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Текущий пароль:</label>
                                <input type="password" name="current_password" class="form-control">
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Новый пароль:</label>
                                    <input type="password" name="new_password" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Подтверждение пароля:</label>
                                    <input type="password" name="password_confirmation" class="form-control">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-warning">Обновить пароль</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
</html>