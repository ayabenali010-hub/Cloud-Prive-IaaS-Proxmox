# Guide d'installation et de déploiement

## 1. Présentation

Ce document décrit les étapes nécessaires pour installer, configurer et déployer le projet de cloud privé IaaS avec Proxmox VE 9.2.

L'infrastructure repose sur une plateforme Proxmox VE hébergée dans VMware Workstation et trois machines virtuelles Ubuntu Server 22.04 assurant les services Web, base de données et partage de fichiers.

## 2. Architecture réseau

L'environnement utilise un réseau NAT VMware (VMnet8) avec les paramètres suivants :

| Composant | Adresse IP | Rôle |
|---|---|---|
| Proxmox VE | 192.168.78.50 | Plateforme de virtualisation |
| VM-Web | 192.168.78.51 | Serveur Apache et PHP |
| VM-DB | 192.168.78.52 | Serveur MariaDB |
| VM-Fichiers | 192.168.78.53 | Serveur Samba |
| Passerelle | 192.168.78.2 | Passerelle réseau |
| DNS | 192.168.78.2 | Résolution DNS |

Masque réseau : `255.255.255.0`

## 3. Installation de Proxmox VE

1. Installer VMware Workstation sur la machine hôte.
2. Créer une machine virtuelle destinée à héberger Proxmox VE.
3. Configurer les ressources matérielles nécessaires (processeur, mémoire RAM et stockage).
4. Activer la prise en charge de la virtualisation imbriquée si nécessaire.
5. Monter l'image ISO de Proxmox VE 9.2.
6. Démarrer la machine virtuelle et suivre l'assistant d'installation.
7. Configurer le réseau avec l'adresse IP `192.168.78.50`.
8. Redémarrer la machine après l'installation.

L'interface Web d'administration est accessible depuis le navigateur :

`https://192.168.78.50:8006`

## 4. Création des machines virtuelles

Depuis l'interface Web Proxmox :

1. Se connecter à l'interface d'administration.
2. Sélectionner le nœud Proxmox.
3. Cliquer sur **Create VM**.
4. Définir le nom de la machine virtuelle.
5. Sélectionner l'image ISO Ubuntu Server 22.04.
6. Configurer le processeur, la mémoire RAM et le disque.
7. Configurer l'interface réseau.
8. Démarrer la machine virtuelle et installer Ubuntu Server.

Créer les trois machines virtuelles suivantes :

- **VM-Web** : hébergement de l'application Web.
- **VM-DB** : gestion de la base de données.
- **VM-Fichiers** : stockage et partage des fichiers.

La VM-Fichiers est également obtenue par clonage de VM-Web dans le cadre du projet.

## 5. Configuration du réseau

Chaque machine virtuelle doit disposer d'une adresse IP fixe.

Les fichiers de configuration Netplan utilisés sont disponibles dans :

`configuration/reseau/`

Les adresses à configurer sont :

- VM-Web : `192.168.78.51`
- VM-DB : `192.168.78.52`
- VM-Fichiers : `192.168.78.53`

Passerelle : `192.168.78.2`

DNS : `192.168.78.2`

Après configuration, vérifier la connectivité entre les machines avec la commande :

```bash
ping 192.168.78.52
```

Adapter l'adresse IP selon la machine que l'on souhaite tester.

## 6. Installation et configuration du serveur Web

Sur VM-Web, installer Apache et PHP.

Mettre à jour les paquets :

```bash
sudo apt update
sudo apt upgrade -y
```

Installer Apache et PHP :

```bash
sudo apt install apache2 php libapache2-mod-php php-mysql -y
```

Vérifier le fonctionnement du serveur Apache :

```bash
sudo systemctl status apache2
```

Les fichiers de l'application Web sont placés dans :

`/var/www/html/`

L'application est accessible depuis le navigateur à l'adresse :

`http://192.168.78.51`

## 7. Installation et configuration de MariaDB

Sur VM-DB, installer MariaDB :

```bash
sudo apt update
sudo apt install mariadb-server -y
```

Vérifier le service :

```bash
sudo systemctl status mariadb
```

Créer ou importer la base de données du projet à partir du script SQL fourni dans :

`database/database.sql`

Pour importer le script SQL après avoir transféré le fichier sur VM-DB :

```bash
sudo mariadb < database.sql
```

Le script SQL permet de créer la base de données `projet_db` et la table `clients`.

Configurer ensuite l'accès distant à MariaDB afin que VM-Web puisse communiquer avec VM-DB. Autoriser uniquement l'accès nécessaire depuis VM-Web et adapter les règles de pare-feu en conséquence.

Les paramètres de connexion de l'application doivent correspondre à la configuration réelle de MariaDB. Ne jamais publier les mots de passe dans le dépôt GitHub.

## 8. Installation et configuration de Samba

Sur VM-Fichiers, installer Samba :

```bash
sudo apt update
sudo apt install samba -y
```

Créer le répertoire de partage :

```bash
sudo mkdir -p /srv/partage
```

Créer l'utilisateur de partage selon la configuration du projet :

```bash
sudo useradd -M -s /usr/sbin/nologin smbuser
sudo smbpasswd -a smbuser
```

Configurer Samba à partir du fichier fourni :

`configuration/smb-partage.conf`

Reporter la configuration validée dans le fichier système :

`/etc/samba/smb.conf`

Redémarrer Samba :

```bash
sudo systemctl restart smbd
```

Vérifier le service :

```bash
sudo systemctl status smbd
```

## 9. Montage du partage sur VM-Web

Sur VM-Web, installer le client CIFS :

```bash
sudo apt install cifs-utils -y
```

Créer le point de montage :

```bash
sudo mkdir -p /mnt/partage
```

Monter le partage Samba :

```bash
sudo mount -t cifs //192.168.78.53/partage /mnt/partage -o username=smbuser
```

Saisir le mot de passe Samba lorsqu'il est demandé.

Le répertoire `/mnt/partage` permet à VM-Web d'accéder aux fichiers partagés hébergés sur VM-Fichiers.

## 10. Déploiement de l'application Web

Sur VM-Web :

1. Copier les fichiers PHP du projet dans `/var/www/html/`.
2. Configurer les paramètres de connexion à MariaDB.
3. Vérifier la connexion entre VM-Web et VM-DB.
4. Vérifier l'accès au partage Samba monté dans `/mnt/partage`.
5. Vérifier les droits d'accès aux fichiers et répertoires nécessaires.
6. Redémarrer Apache si une modification de configuration le nécessite.

Accéder ensuite à l'application :

`http://192.168.78.51`

## 11. Vérification et tests

Effectuer les tests suivants pour vérifier le fonctionnement de l'infrastructure :

- Accéder à l'interface Web de Proxmox.
- Vérifier l'état des trois machines virtuelles.
- Vérifier l'accès à l'application Web.
- Tester l'ajout et la suppression de clients dans MariaDB.
- Tester le téléversement et la consultation de fichiers.
- Vérifier la communication entre les machines virtuelles.
- Tester le clonage et les snapshots.
- Effectuer une sauvegarde et une restauration avec Proxmox.
- Vérifier la gestion des ressources CPU et RAM.

## 12. Accès aux services

| Service | Adresse |
|---|---|
| Interface Proxmox | https://192.168.78.50:8006 |
| Application Web | http://192.168.78.51 |
| Base de données | 192.168.78.52 |
| Partage Samba | //192.168.78.53/partage |
