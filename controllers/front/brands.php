<?php
/**
 * Contrôleur frontal pour la page /nos-marques
 */

class NosMarquesBrandsModuleFrontController extends ModuleFrontController
{
    /** @var NosMarques */
    protected $module;

    /**
     * Route de la page : /nos-marques
     */
    public $php_self = 'brands';

    /**
     * Initialisation du contrôleur
     */
    public function init()
    {
        parent::init();

        // Définir le canonical URL
        $this->context->smarty->assign([
            'canonical_url' => $this->context->link->getModuleLink(
                $this->module->name,
                'brands',
                [],
                true
            )
        ]);
    }

    /**
     * Initialisation du contenu de la page
     */
    public function initContent()
    {
        parent::initContent();

        // Récupérer les marques via le service
        $brandService = new \NosMarques\Service\BrandService($this->context);
        $brands = $brandService->getAllBrands();

        // Générer le sommaire avec ancres
        $toc = $this->generateTableOfContents($brands);

        // Préparer les données pour le template
        $this->context->smarty->assign([
            'brands' => $brands,
            'toc' => $toc,
            'brandsCount' => count($brands),
            'pageTitle' => $this->l('Nos Marques'),
            'pageDescription' => $this->l('Découvrez toutes les marques disponibles sur ') . Configuration::get('PS_SHOP_NAME')
        ]);

        // Définir le meta titre
        $this->context->controller->registerMetadata([
            'title' => $this->l('Nos Marques') . ' - ' . Configuration::get('PS_SHOP_NAME'),
            'description' => $this->l('Découvrez toutes les marques disponibles sur ') . Configuration::get('PS_SHOP_NAME')
        ]);

        // Afficher le template
        $this->setTemplate('module:nosmarques/views/templates/front/brands.tpl');
    }

    /**
     * Génère le sommaire avec ancres basé sur les marques
     * 
     * @param array $brands
     * @return array
     */
    protected function generateTableOfContents(array $brands): array
    {
        $toc = [];
        
        foreach ($brands as $brand) {
            $firstLetter = Tools::substr($brand['name'], 0, 1);
            $firstLetter = Tools::strtoupper($firstLetter);
            
            // Générer l'ancre URL-safe
            $anchor = $this->generateAnchor($brand['name']);
            
            if (!isset($toc[$firstLetter])) {
                $toc[$firstLetter] = [
                    'letter' => $firstLetter,
                    'anchor' => $anchor,
                    'brands' => []
                ];
            }
            
            $toc[$firstLetter]['brands'][] = [
                'id' => $brand['id_manufacturer'],
                'name' => $brand['name'],
                'anchor' => $anchor,
                'link' => $this->context->link->getManufacturerLink($brand['id_manufacturer'])
            ];
        }

        // Trier les lettres alphabétiquement
        ksort($toc);

        return $toc;
    }

    /**
     * Génère une ancre URL-safe à partir d'un nom
     * 
     * @param string $name
     * @return string
     */
    protected function generateAnchor(string $name): string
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
     * Définir les breadcrumbs
     */
    public function setBreadcrumbLinks()
    {
        $breadcrumbs = $this->context->smarty->getTemplateVars('breadcrumb');
        
        if (!is_array($breadcrumbs)) {
            $breadcrumbs = [];
        }

        $breadcrumbs['links'][] = [
            'title' => $this->l('Accueil'),
            'url' => $this->context->link->getPageLink('index', true)
        ];

        $breadcrumbs['links'][] = [
            'title' => $this->l('Nos Marques'),
            'url' => $this->context->link->getModuleLink($this->module->name, 'brands', [], true)
        ];

        $this->context->smarty->assign('breadcrumb', $breadcrumbs);
    }
}