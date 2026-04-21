# Plugin PrestaShop - Nos Marques

Plugin pour PrestaShop 9.0.3 qui crée une page "/nos-marques" listant toutes les marques avec un sommaire à ancres.

## Fonctionnalités

- **Page /nos-marques** : Affiche toutes les marques triées alphabétiquement avec un sommaire interactif
- **Ancres** : Chaque lettre du sommaire pointe vers la section correspondante
- **Sitemap** : La page est automatiquement ajoutée au sitemap XML
- **Cache intelligent** : Mise en cache automatique des marques (1h) avec invalidation automatique

## Installation

1. Copiez le dossier `nosmarques` dans le répertoire `/modules/` de votre installation PrestaShop
2. Connectez-vous à l'administration PrestaShop
3. Allez dans **Modules > Modules et Services**
4. Recherchez "Nos Marques" et cliquez sur **Installer**
5. C'est tout prêt !

## Configuration

Dans la page de configuration du module, vous pouvez :

- **Activer le cache** : Activer/désactiver la mise en cache des marques

## Utilisation

### Page des marques

Accédez à la page : `https://votre-site.com/nos-marques`

La page affiche :
- Un sommaire avec les lettres A-Z présentes dans vos marques
- Chaque marque avec son logo, nom et description
- Des liens vers les pages produits de chaque marque

## Structure des fichiers

```
nosmarques/
├── nosmarques.php              # Classe principale du module
├── config/
│   ├── routes.yml              # Configuration des routes
│   └── services.yml            # Services Symfony
├── controllers/
│   └── front/
│       └── brands.php           # Contrôleur page /nos-marques
├── src/
│   └── Service/
│       └── BrandService.php    # Logique métier
├── views/
│   ├── templates/
│   │   └── front/
│   │       └── brands.tpl      # Template de la page
│   ├── css/
│   │   └── nosmarques.css     # Styles CSS
│   └── js/
│       └── nosmarques.js      # Scripts JavaScript
├── translations/
│   └── fr.php                 # Traductions françaises
├── img/
│   └── logo.svg               # Logo du module
└── README.md                  # Ce fichier
```

## Compatibilité

- **PrestaShop** : 9.0.3
- **PHP** : 8.1+

## Licence

Copyright © 2024 Naturellement - Tous droits réservés