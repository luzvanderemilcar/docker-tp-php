# docker-tp-php

Application PHP conteneurisée avec Docker Compose, déployée via un pipeline Jenkins.

## Environnement

- Windows 11 et WSL 2
- Docker et Docker Compose
- Jenkins
- Dépôt : https://github.com/luzvanderemilcar/docker-tp-php (branche `main`)

## Démarrage rapide

Depuis le dossier du projet, avec les variables d'environnement nécessaires configurées :

```bash
docker compose config --quiet
docker compose up -d --build
docker compose ps
```

Si le service est publié sur le port 8080 et que `health.php` existe :

```bash
curl --fail http://localhost:8080/health.php
```

> Le fichier `.env` n'est pas indispensable si les variables sont fournies par Jenkins, transmises par Compose et si l'application n'exige pas ce fichier.

## Documentation

- [Procédure de déploiement](docs/procedure-deploiement.md)
- [Retour d'expérience](docs/retour-experience.md)
