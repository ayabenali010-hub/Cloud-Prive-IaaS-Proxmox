# Conception et déploiement d’un cloud privé IaaS avec Proxmox VE

**Année universitaire :** 2026–2027  
**Filière :** Robotique et Objets Connectés (ROC3)  
**Établissement :** ENIAD Berkane

**Réalisé par :**
- Wafae MAAROF
- Smahane MIZAB
- Aya BENALI

**Encadré par :** Pr. Mohamed FARTITCHOU

---

## 1. Présentation du projet

Ce projet consiste à concevoir et déployer un environnement de cloud privé de type IaaS (*Infrastructure as a Service*) à l’aide de Proxmox VE.

La solution repose sur la virtualisation et la mise en place de plusieurs machines virtuelles Ubuntu Server afin de fournir différents services : hébergement Web, gestion de base de données et partage de fichiers.

Le projet est réalisé dans un environnement de laboratoire avec VMware Workstation, sur un seul ordinateur.

## 2. Contexte

Le cloud computing permet de mettre à disposition des ressources informatiques telles que des serveurs, du stockage et des réseaux à la demande.

Dans ce contexte, un cloud privé IaaS permet de gérer une infrastructure virtualisée tout en conservant le contrôle sur les ressources et les machines virtuelles.

Nous avons choisi Proxmox VE comme plateforme de virtualisation pour mettre en place et administrer cette infrastructure.

## 3. Problématique

Comment concevoir et déployer une infrastructure de cloud privé IaaS permettant de créer, gérer et administrer plusieurs machines virtuelles, tout en assurant la communication entre elles et la disponibilité de différents services informatiques ?

## 4. Objectifs

Les principaux objectifs de ce projet sont :

- Installer et configurer Proxmox VE.
- Créer et administrer plusieurs machines virtuelles.
- Configurer le réseau et la communication entre les machines.
- Déployer un serveur Web avec Apache et PHP.
- Installer et configurer une base de données MariaDB.
- Mettre en place un serveur de partage de fichiers avec Samba.
- Développer une interface Web pour gérer les services.
- Expérimenter les fonctionnalités de Proxmox : clonage, snapshots, sauvegarde et restauration.
- Surveiller et gérer les ressources des machines virtuelles.

## 5. Solution proposée

La solution proposée consiste à déployer Proxmox VE 9.2 dans une machine virtuelle VMware Workstation.

Trois machines virtuelles Ubuntu Server 22.04 sont ensuite créées pour assurer les différents services :

| Machine virtuelle | Adresse IP | Rôle |
|---|---|---|
| VM-Web | 192.168.78.51 | Serveur Web Apache/PHP |
| VM-DB | 192.168.78.52 | Serveur de base de données MariaDB |
| VM-Fichiers | 192.168.78.53 | Serveur de partage de fichiers Samba |

L'infrastructure permet à l'application Web d'interagir avec la base de données et le serveur de fichiers à travers le réseau local du laboratoire.

## 6. Architecture du projet

L'architecture repose sur les composants suivants :

- **VMware Workstation :** environnement de virtualisation hôte.
- **Proxmox VE :** plateforme de gestion des machines virtuelles.
- **VM-Web :** hébergement de l'application Web.
- **VM-DB :** stockage et gestion des données.
- **VM-Fichiers :** stockage et partage des fichiers.

## 7. Fonctionnalités réalisées

- Gestion des services depuis une interface Web.
- Ajout et suppression de clients dans la base de données.
- Téléversement et consultation de fichiers.
- Communication entre les différentes machines virtuelles.
- Clonage et création de snapshots.
- Sauvegarde et restauration des machines virtuelles.
- Gestion des ressources CPU et RAM.

## 8. Technologies utilisées

- VMware Workstation
- Proxmox VE 9.2
- Ubuntu Server 22.04
- Apache
- PHP
- MariaDB 10.6
- Samba
- SSH
- Netplan
- CIFS

## 9. Installation et exécution

Les instructions détaillées d'installation et de configuration sont disponibles dans le dossier [`installation/`](installation/).

Les fichiers de l'application Web sont disponibles dans [`application/`](application/), et le script SQL de création de la base de données dans [`database/`](database/).

Pour accéder à l'application Web dans l'environnement de laboratoire :

```text
http://192.168.78.51
```

Pour accéder à l'interface d'administration Proxmox :

```text
https://192.168.78.50:8006
```

Ces adresses sont valables dans le réseau de laboratoire configuré.

## 10. Structure du dépôt

```text
Cloud-Prive-IaaS-Proxmox/
│
├── README.md
├── application/
├── database/
├── configuration/
├── installation/
├── scripts/
└── docs/
    └── rapport.pdf
```

## 11. Limites du projet

Ce projet est réalisé dans un environnement de laboratoire avec virtualisation imbriquée sur un seul ordinateur. Il constitue une démonstration pédagogique des principes d'un cloud privé IaaS et ne représente pas une infrastructure de production hautement disponible.

## 12. Auteurs

- Wafae MAAROF
- Smahane MIZAB
- Aya BENALI

**Encadrant :** Pr. Mohamed FARTITCHOU  
**Année universitaire :** 2026–2027
