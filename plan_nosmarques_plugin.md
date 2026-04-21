# Plan d'Action - Plugin PrestaShop "Nos Marques"

## Contexte
- **Version PrestaShop** : 9.0.3
- **Données marques** : `ps_manufacturer` + `ps_manufacturer_lang` (id_lang=1)
- **URL page** : `/nos-marques`
- **Webhook** : Token secret dans l'URL (`?token=xxx`)

---

## Structure du Plugin

```
/modules/nosmarques/
├── nosmarques.php              # Classe principale du module
├── config/
│   └── services.yaml           # Services Symfony
├── controllers/
│   ├── front/
│   │   └── brands.php          # Contrôleur page /nos-marques
│   └── admin/
│       └── AdminNosMarquesController.php  # Configuration admin
├── src/
│   ├── Controller/
│   │   └── WebhookController.php  # Webhook mise à jour
│   └── Service/
│       └── BrandService.php      # Logique métier marques
├── views/
│   └── templates/
│       └── front/
│           └── brands.tpl        # Template page marques
└── sql/
    └── install.sql              # Installation BDD
```

---

## Détail des Features à Coder

### 1. Structure du Plugin (dossier, fichier principal)
- [ ] Créer le dossier `modules/nosmarques/`
- [ ] Créer le fichier principal `nosmarques.php` avec la classe `NosMarques`
- [ ] Définir les métadonnées du module (nom, version, author, etc.)
- [ ] Implémenter le constructeur avec installation des hooks

### 2. Contrôleur Frontal pour /nos-marques
- [ ] Créer `controllers/front/brands.php`
- [ ] Hériter de `ModuleFrontController`
- [ ] Définir la route `/nos-marques` via annotation ou route.yaml
- [ ] Implémenter la méthode `initContent()` pour charger les données

### 3. Contrôleur Webhook pour Mise à Jour
- [ ] Créer `src/Controller/WebhookController.php`
- [ ] Implémenter la route `/api/nosmarques/update` (ou autre chemin)
- [ ] Vérifier le token dans l'URL (`?token=xxx`)
- [ ] Implémenter la logique de mise à jour des marques
- [ ] Retourner une réponse JSON (succès/erreur)

### 4. Hook pour le Sitemap XML
- [ ] Implémenter le hook `actionSitemapitemapGeneratorHooks`
- [ ] Ajouter l'URL `/nos-marques` au sitemap
- [ ] Définir la priorité et fréquence

### 5. Template de la Page Nos-Marques
- [ ] Créer `views/templates/front/brands.tpl`
- [ ] Implémenter le sommaire avec ancres (lettres A-Z ou tri alphabétique)
- [ ] Afficher chaque marque avec : nom, logo, description
- [ ] Générer les ancres basées sur les noms de marques

### 6. Service de Récupération des Marques
- [ ] Créer `src/Service/BrandService.php`
- [ ] Requête SQL sur `ps_manufacturer` + `ps_manufacturer_lang`
- [ ] Filtrer sur `id_lang = 1`
- [ ] Retourner un tableau de marques trié alphabétiquement

### 7. Génération du Sommaire avec Ancres
- [ ] Grouper les marques par lettre initiale
- [ ] Générer des ancres URL-safe (slugify du nom)
- [ ] Créer des liens de navigation rapide

### 8. Configuration du Plugin (Token Webhook)
- [ ] Créer `controllers/admin/AdminNosMarquesController.php`
- [ ] Ajouter un champ de configuration pour le token webhook
- [ ] Stocker le token de manière sécurisée (ou via Configuration PrestaShop)

### 9. Fichier d'Installation SQL
- [ ] Créer `sql/install.sql` si nécessaire
- [ ] Aucune table supplémentaire requise (utilise ps_manufacturer)

### 10. Documentation du Plugin
- [ ] Documenter l'installation
- [ ] Documenter l'utilisation du webhook
- [ ] Documenter la configuration

---

## Schéma de Fonctionnement

```mermaid
graph TD
    A[Visiteur] -->|Requête /nos-marques| B[ModuleFrontController]
    B -->|Récupère données| C[BrandService]
    C -->|SQL| D[ps_manufacturer + ps_manufacturer_lang]
    D -->|Retourne marques| C
    C -->|Données| B
    B -->|Affiche| E[Template Twig/brands.tpl]
    
    F[ Système externe ] -->|Webhook /api/nosmarques/update?token=xxx| G[WebhookController]
    G -->|Vérifie token| H{Token valide?}
    H -->|Oui| I[Met à jour le cache/sitemap]
    H -->|Non| J[Erreur 401]
    I -->|Réponse JSON| F
    
    K[Sitemap XML] -->|Hook| L[actionSitemapitemapGeneratorHooks]
    L -->|Ajoute URL| K
```

---

## Points d'Attention

1. **PrestaShop 9.0.3** utilise Symfony, les contrôleurs doivent suivre les conventions PS 9
2. **Sécurité webhook** : Valider le token avant toute opération, logger les tentatives échouées
3. **Performance** : Mettre en cache la liste des marques pour éviter des requêtes SQL à chaque affichage
4. **Compatibilité** : Tester avec le thème actif du site
5. **URL rewriting** : S'assurer que `/nos-marques` fonctionne avec le rewrite URL de PrestaShop