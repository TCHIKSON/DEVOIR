<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Banque Sécurisée</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .login-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .login-card {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="login-container d-flex align-items-center justify-content-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-7">
                    <div class="card login-card border-0">
                        <div class="card-header bg-transparent text-center py-4">
                            <h3 class="mb-0">
                                <i class="fas fa-shield-alt text-primary me-2"></i>
                                Banque Sécurisée
                            </h3>
                            <p class="text-muted mb-0">Connexion à votre espace client</p>
                        </div>
                        <div class="card-body px-5 py-4">
                            
                            <?php if (isset($error)): ?>
                                <div class="alert alert-danger">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                                </div>
                            <?php endif; ?>

                            <form method="POST" action="/login">
                                <?= CSRFToken::field() ?>
                                
                                <div class="mb-3">
                                    <label for="login" class="form-label">
                                        <i class="fas fa-user me-1"></i>
                                        Identifiant
                                    </label>
                                    <input type="text" class="form-control" id="login" name="login" required>
                                </div>

                                <div class="mb-4">
                                    <label for="password" class="form-label">
                                        <i class="fas fa-lock me-1"></i>
                                        Mot de passe
                                    </label>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 py-2">
                                    <i class="fas fa-sign-in-alt me-2"></i>
                                    Se connecter
                                </button>
                            </form>

                            <div class="text-center mt-4">
                                <p class="mb-2">
                                    <a href="/register" class="text-decoration-none">
                                        Créer un compte
                                    </a>
                                </p>
                                
                                <div class="mt-3 p-3 bg-light rounded">
                                    <small>
                                        <i class="fas fa-info-circle text-info me-1"></i>
                                        Connexion sécurisée avec chiffrement SSL.
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
