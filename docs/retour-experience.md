# Retour d'expérience

## Contexte

Mise en place d'un déploiement automatisé d'une application PHP avec GitHub, Jenkins et Docker Compose, dans un environnement Windows 11 / WSL 2.

## Difficultés rencontrées

- **Configuration Compose** : erreur `services.restart must be a mapping`, liée à une structure YAML à corriger.
- **Sélection de l'agent** : message `Jenkins doesn't have label 'windows'` lorsque le pipeline demandait un label non disponible.
- **Choix du terminal** : distinction entre `powershell` sur un agent Windows, `pwsh` sur Linux avec PowerShell 7, et `sh` pour Bash.
- **Copie du fichier info.php** : j'ai dû effectuer plusieurs builds avant d'intégrer le fichier [info.php](/info.php) dans le build de l'image. Cela comprend notamment la modification du Dockerfile pour y mettre son non dans l'instruction COPY, et l'insertion d'une espace manquante entre les noms de deux fichiers causant l'échec du build.
- **Variables d'environnement** : absence de `.env` dans GitHub ; nécessité de transmettre correctement les variables Jenkins aux conteneurs.
- **Messages de résultat** : textes de succès et d'échec inversés dans le bloc `post` du pipeline.

## Enseignements

1. Valider `docker compose config` avant toute construction.
2. Vérifier le système et les outils **de l'agent Jenkins**, pas seulement ceux du poste de travail.
3. Ne pas versionner les secrets ; privilégier Jenkins Credentials.
4. Distinguer le démarrage réussi des conteneurs du bon fonctionnement de l'application, confirmé par un test HTTP.
5. Vérifier le **statut réel du build** dans Jenkins, indépendamment des messages `echo`.

## Bilan

La procédure est structurée autour de la récupération du code, de la validation, du lancement et des contrôles. Les points à confirmer sur l'installation réelle restent le type d'agent Jenkins, la configuration Compose et la réponse du point `/health.php`.
