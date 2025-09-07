# 🏦 Banque Sécurisée - Application Bancaire

[![PHP Version](https://img.shields.io/badge/PHP-8.1%2B-blue)](https://php.net)
[![Security](https://img.shields.io/badge/Security-High-green)](https://github.com)

Application bancaire sécurisée développée en PHP avec une architecture MVC et des mesures de sécurité renforcées.

## 🚀 Installation rapide

### Prérequis
- PHP 8.1 ou supérieur
- MySQL 8.0 ou supérieur
- Serveur web (Apache/Nginx) ou PHP built-in server

### Installation

1. **Configuration de l'environnement**
   ```bash
   copy .env.example .env
   # Éditer .env avec vos paramètres de base de données
   ```

2. **Base de données**
   ```sql
   # Créer la base de données et importer le schéma
   mysql -u root -p < database/schema.sql
   ```

3. **Lancement**
   ```bash
   # Serveur de développement PHP
   php -S localhost:8000 -t public/
   
   # Puis accéder à: http://localhost:8000
   ```

## 🔑 Comptes de test

- **Admin** : `admin` / `Admin123!`

## ✨ Fonctionnalités

- ✅ Authentification sécurisée (Argon2ID)
- ✅ Protection CSRF sur tous les formulaires
- ✅ Validation côté serveur robuste
- ✅ Headers de sécurité complets
- ✅ Interface responsive moderne
- ✅ Architecture MVC sécurisée

## 🔒 Sécurité

Cette application implémente les meilleures pratiques de sécurité :
- Requêtes préparées PDO (protection SQL injection)
- Protection XSS avec échappement automatique
- Tokens CSRF pour tous les formulaires
- Headers de sécurité (XSS-Protection, Frame-Options, etc.)
- Validation stricte côté serveur
- Sessions sécurisées

## 📁 Structure

```
banque-secure/
├── config/           # Configuration DB
├── src/
│   ├── Model/        # Modèles (User, Compte)
│   ├── View/         # Templates HTML
│   ├── Controller/   # Logique métier
│   └── Security/     # Classes de sécurité
├── public/           # Point d'entrée web
├── database/         # Scripts SQL
└── storage/          # Logs et cache
```

## 🛠️ Développement

### Tests
```bash
# Tests manuels recommandés :
# 1. Tentative d'injection SQL
# 2. Test protection CSRF  
# 3. Validation des formulaires
# 4. Gestion des sessions
```

### Standards
- Code PSR-12
- Sécurité OWASP
- Architecture MVC

## 📞 Support

Cette application est développée à des fins éducatives avec un niveau de sécurité professionnel.

Pour plus d'informations, consultez les fichiers dans le dossier `docs/`.
