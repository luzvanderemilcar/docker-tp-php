# Procédure de déploiement

## Prérequis

- Un agent Jenkins avec accès à Git, Docker et Docker Compose.
- Accès au dépôt `https://github.com/luzvanderemilcar/docker-tp-php.git`, branche `main`.
- Variables d'environnement définies dans Jenkins et transmises aux services par `compose.yaml` ; secrets conservés dans Jenkins Credentials.
- Un service Compose nommé `web`, un port `8080` publié et `/health.php` disponible pour les contrôles prévus.

## Étapes du pipeline

1. **Initialisation** : afficher le début du traitement.
2. **Récupération** : cloner la branche `main` avec les identifiants GitHub configurés dans Jenkins.
3. **Validation** : `docker compose config --quiet`.
4. **Construction et lancement** : `docker compose up -d --build`.
5. **Contrôle** : `docker compose ps`, puis `docker compose logs --tail 30 web`.
6. **Test HTTP** : interroger `http://localhost:8080/health.php` depuis l'agent Jenkins.
7. **Résultat** : afficher « Succès du déploiement » dans `post { success { ... } }`, sinon « Échec du déploiement » dans `post { failure { ... } }`.

## Commandes PowerShell du stage Build

```powershell
$ErrorActionPreference = 'Stop'

docker compose config --quiet
if ($LASTEXITCODE -ne 0) { throw 'Configuration Compose invalide' }

docker compose up -d --build
if ($LASTEXITCODE -ne 0) { throw 'Construction ou démarrage impossible' }

docker compose ps
if ($LASTEXITCODE -ne 0) { throw 'Échec du contrôle des conteneurs' }

docker compose logs --tail 30 web
if ($LASTEXITCODE -ne 0) { throw 'Échec de lecture des journaux' }

Invoke-RestMethod -Uri 'http://localhost:8080/health.php' -ErrorAction Stop
```

Dans un Jenkinsfile, placer ce bloc dans `powershell ''' ... '''` **sur un agent Windows**. Si l'agent est Linux/WSL 2, utiliser `pwsh` avec PowerShell 7 installé, ou réécrire les commandes pour `sh`.

**Attention :** `localhost` désigne l'environnement de l'agent. Vérifier la configuration réseau, le nom du service `web` et le point de santé dans le projet réel.
