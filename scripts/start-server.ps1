# Script de démarrage du serveur de développement
Write-Host "🚀 Démarrage du serveur de développement..." -ForegroundColor Blue
Write-Host "➜ Application disponible sur: http://localhost:8000" -ForegroundColor Green
Write-Host "➜ Appuyez sur Ctrl+C pour arrêter" -ForegroundColor Yellow
Write-Host ""

# Vérifier que PHP est installé
if (-not (Get-Command php -ErrorAction SilentlyContinue)) {
    Write-Host "❌ PHP n'est pas installé ou pas dans le PATH" -ForegroundColor Red
    exit 1
}

# Lancer le serveur
php -S localhost:8000 -t public/
