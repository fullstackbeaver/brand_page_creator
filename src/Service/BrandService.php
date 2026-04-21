<?php
/**
 * Service de gestion des marques
 */

namespace NosMarques\Service;

use PrestaShop\PrestaShop\Adapter\Configuration;
use PrestaShop\PrestaShop\Adapter\Cache\Cache;
use PrestaShop\PrestaShop\Adapter\Manufacturer\ManufacturerDataProvider;
use PrestaShop\PrestaShop\Core\Foundation\Database\EntityNotFoundException;
use PrestaShop\PrestaShop\Core\Foundation\Database\Exception\EntityNotFoundException as LegacyEntityNotFoundException;

class BrandService
{
    /** @var \Context */
    private $context;

    /** @var \Db */
    private $db;

    /** @var Cache */
    private $cache;

    /** @var bool */
    private $cacheEnabled;

    /**
     * Clé de cache pour les marques
     */
    const CACHE_KEY = 'NOSMARQUES_BRANDS_LIST';

    /**
     * Durée de cache en secondes (1 heure)
     */
    const CACHE_TTL = 3600;

    public function __construct(\Context $context)
    {
        $this->context = $context;
        $this->db = \Db::getInstance();
        $this->cacheEnabled = (bool) Configuration::get('NOSMARQUES_CACHE_ENABLED');
    }

    /**
     * Récupère toutes les marques actives avec leurs descriptions
     * 
     * @return array
     */
    public function getAllBrands(): array
    {
        // Vérifier si le cache est activé
        if ($this->cacheEnabled) {
            $cached = $this->getFromCache();
            if ($cached !== null) {
                return $cached;
            }
        }

        // Requête SQL pour récupérer les marques
        $brands = $this->fetchBrandsFromDatabase();

        // Mettre en cache si activé
        if ($this->cacheEnabled) {
            $this->saveToCache($brands);
        }

        return $brands;
    }

    /**
     * Exécute la requête SQL pour récupérer les marques
     * 
     * @return array
     */
    private function fetchBrandsFromDatabase(): array
    {
        // ID de langue par défaut (français)
        $idLang = (int) $this->context->language->id;
        
        // Si id_lang=1 forcé comme mentionné
        $idLang = 1;

        $sql = '
            SELECT 
                m.id_manufacturer,
                m.name,
                m.date_add,
                m.date_upd,
                ml.description,
                ml.description_short,
                ml.meta_title,
                ml.meta_description,
                ml.meta_keywords,
                m.active,
                m.logo
            FROM ' . _DB_PREFIX_ . 'manufacturer m
            INNER JOIN ' . _DB_PREFIX_ . 'manufacturer_lang ml 
                ON m.id_manufacturer = ml.id_manufacturer
            WHERE ml.id_lang = ' . $idLang . '
                AND m.active = 1
            ORDER BY m.name ASC
        ';

        $result = $this->db->executeS($sql);

        if (!is_array($result)) {
            return [];
        }

        // Traiter les résultats pour ajouter l'URL du logo
        return array_map(function($brand) {
            return $this->processBrandData($brand);
        }, $result);
    }

    /**
     * Traite les données d'une marque pour ajouter les URLs complètes
     * 
     * @param array $brand
     * @return array
     */
    private function processBrandData(array $brand): array
    {
        // URL complète du logo
        if (!empty($brand['logo'])) {
            $brand['logo_url'] = _THEME_MANU_DIR_ . $brand['logo'];
        } else {
            $brand['logo_url'] = null;
        }

        // Nettoyer les descriptions (supprimer les balises HTML vides)
        $brand['description'] = $this->cleanHtml($brand['description']);
        $brand['description_short'] = $this->cleanHtml($brand['description_short']);

        // Générer l'ancre pour le sommaire
        $brand['anchor'] = $this->generateAnchor($brand['name']);

        return $brand;
    }

    /**
     * Nettoie le HTML en supprimant les balises vides
     * 
     * @param string $html
     * @return string
     */
    private function cleanHtml(string $html): string
    {
        if (empty($html)) {
            return '';
        }

        // Supprimer les balises HTML vides
        $html = preg_replace('/<(\w+)[^>]*>\s*<\/\1>/', '', $html);
        
        return trim($html);
    }

    /**
     * Génère une ancre URL-safe à partir d'un nom
     * 
     * @param string $name
     * @return string
     */
    public function generateAnchor(string $name): string
    {
        // Convertir en minuscules
        $anchor = Tools::strtolower($name);
        
        // Remplacer les caractères spéciaux par des tirets
        $anchor = preg_replace('/[^a-z0-9]+/', '-', $anchor);
        
        // Supprimer les tirets au début et à la fin
        $anchor = trim($anchor, '-');
        
        return $anchor;
    }

    /**
     * Récupère les marques groupées par lettre initiale
     * 
     * @return array
     */
    public function getBrandsGroupedByLetter(): array
    {
        $brands = $this->getAllBrands();
        $grouped = [];

        foreach ($brands as $brand) {
            $firstLetter = Tools::substr($brand['name'], 0, 1);
            $firstLetter = Tools::strtoupper($firstLetter);

            if (!isset($grouped[$firstLetter])) {
                $grouped[$firstLetter] = [];
            }

            $grouped[$firstLetter][] = $brand;
        }

        ksort($grouped);

        return $grouped;
    }

    /**
     * Récupère une marque par son ID
     * 
     * @param int $idManufacturer
     * @return array|null
     */
    public function getBrandById(int $idManufacturer): ?array
    {
        $idLang = 1; // Force français

        $sql = '
            SELECT 
                m.id_manufacturer,
                m.name,
                m.date_add,
                m.date_upd,
                ml.description,
                ml.description_short,
                ml.meta_title,
                ml.meta_description,
                ml.meta_keywords,
                m.active,
                m.logo
            FROM ' . _DB_PREFIX_ . 'manufacturer m
            INNER JOIN ' . _DB_PREFIX_ . 'manufacturer_lang ml 
                ON m.id_manufacturer = ml.id_manufacturer
            WHERE m.id_manufacturer = ' . $idManufacturer . '
                AND ml.id_lang = ' . $idLang . '
        ';

        $result = $this->db->executeS($sql);

        if (empty($result)) {
            return null;
        }

        return $this->processBrandData($result[0]);
    }

    /**
     * Invalide le cache des marques
     */
    public function invalidateCache(): bool
    {
        if (!$this->cacheEnabled) {
            return true;
        }

        // Supprimer le cache via PrestaShop
        return \Cache::clean(self::CACHE_KEY);
    }

    /**
     * Récupère les données depuis le cache
     * 
     * @return mixed
     */
    private function getFromCache()
    {
        try {
            $cached = \Cache::retrieve(self::CACHE_KEY);
            if ($cached !== false) {
                return $cached;
            }
        } catch (\Exception $e) {
            // Si le cache échoue, continuer sans cache
        }

        return null;
    }

    /**
     * Sauvegarde les données dans le cache
     * 
     * @param array $data
     * @return bool
     */
    private function saveToCache(array $data): bool
    {
        try {
            return \Cache::store(self::CACHE_KEY, $data);
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Met à jour les données d'une marque via le webhook
     * 
     * @param int $idManufacturer
     * @param array $data
     * @return bool
     */
    public function updateBrand(int $idManufacturer, array $data): bool
    {
        $idLang = 1;

        // Préparer les champs à mettre à jour
        $updateFields = [];
        
        if (isset($data['name'])) {
            $updateFields['name'] = pSQL($data['name']);
        }
        
        if (isset($data['description'])) {
            // Mise à jour dans manufacturer_lang
            $sql = '
                UPDATE ' . _DB_PREFIX_ . 'manufacturer_lang 
                SET description = "' . pSQL($data['description']) . '"
                WHERE id_manufacturer = ' . $idManufacturer . '
                    AND id_lang = ' . $idLang . '
            ';
            
            $this->db->execute($sql);
        }
        
        if (isset($data['description_short'])) {
            $sql = '
                UPDATE ' . _DB_PREFIX_ . 'manufacturer_lang 
                SET description_short = "' . pSQL($data['description_short']) . '"
                WHERE id_manufacturer = ' . $idManufacturer . '
                    AND id_lang = ' . $idLang . '
            ';
            
            $this->db->execute($sql);
        }

        // Mettre à jour la date de modification
        $sql = '
            UPDATE ' . _DB_PREFIX_ . 'manufacturer 
            SET date_upd = NOW()
            WHERE id_manufacturer = ' . $idManufacturer . '
        ';
        
        $this->db->execute($sql);

        // Invalider le cache
        $this->invalidateCache();

        return true;
    }
}