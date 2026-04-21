<?php
/**
 * Plugin Name: Nos Marques
 * Description: Affiche une page "/nos-marques" avec toutes les marques triées alphabétiquement, sommaire avec ancres, sitemap et webhook de mise à jour.
 * Version: 1.0.0
 * Author: Naturellement
 * Author URI: https://naturellement.com
 * Text Domain: nosmarques
 * Domain Path: /translations
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

use PrestaShop\PrestaShop\Core\Module\WidgetInterface;

class NosMarques extends Module implements WidgetInterface
{
    public function __construct()
    {
        $this->name = 'nosmarques';
        $this->tab = 'front_office_features';
        $this->version = '1.0.0';
        $this->author = 'Naturellement';
        $this->author_uri = 'https://boutiquenaturellement.com';
        $this->need_instance = 1;
        $this->ps_versions_compliancy = [
            'min' => '9.0.0',
            'max' => _PS_VERSION_
        ];
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('Nos Marques');
        $this->description = $this->l('Affiche une page "/nos-marques" avec toutes les marques.');
        $this->confirmUninstall = $this->l('Êtes-vous sûr de vouloir désinstaller ce module ?');
    }

    public function install()
    {
        return parent::install()
            && $this->registerHook('actionFrontControllerSetMedia')
            && $this->registerHook('displayHome')
            && $this->registerHook('actionSitemapitemapGeneratorHooks')
            && $this->installConfiguration();
    }

    public function uninstall()
    {
        return parent::uninstall()
            && $this->uninstallConfiguration();
    }

    private function installConfiguration()
    {
        return Configuration::updateValue('NOSMARQUES_WEBHOOK_TOKEN', $this->generateSecureToken())
            && Configuration::updateValue('NOSMARQUES_CACHE_ENABLED', true);
    }

    private function uninstallConfiguration()
    {
        return Configuration::deleteByName('NOSMARQUES_WEBHOOK_TOKEN')
            && Configuration::deleteByName('NOSMARQUES_CACHE_ENABLED');
    }

    private function generateSecureToken()
    {
        return bin2hex(random_bytes(32));
    }

    /**
     * Hook pour ajouter des assets CSS/JS
     */
    public function hookActionFrontControllerSetMedia()
    {
        $this->context->controller->registerStylesheet(
            'nosmarques-style',
            'modules/' . $this->name . '/views/css/nosmarques.css',
            [
                'media' => 'all',
                'priority' => 100
            ]
        );

        $this->context->controller->registerJavascript(
            'nosmarques-script',
            'modules/' . $this->name . '/views/js/nosmarques.js',
            [
                'media' => 'all',
                'priority' => 100,
                'position' => 'bottom'
            ]
        );
    }

    /**
     * Hook pour le sitemap XML
     */
    public function hookActionSitemapitemapGeneratorHooks($params)
    {
        /** @var PrestaShop\PrestaShop\Core\Module\itemapGenerator $sitemap */
        if (isset($params['sitemap']) && method_exists($params['sitemap'], 'addUrl')) {
            $params['sitemap']->addUrl(
                Context::getContext()->link->getModuleLink(
                    $this->name,
                    'brands',
                    [],
                    true
                ),
                date('Y-m-d'),
                'weekly',
                0.8
            );
        }
    }

    /**
     * Implémentation de WidgetInterface
     */
    public function renderWidget($hookName, array $configuration)
    {
        return $this->renderTemplate('brands.tpl', $configuration);
    }

    public function getWidgetVariables($hookName, array $configuration)
    {
        return [];
    }

    /**
     * Méthode helper pour rendre un template avec des variables
     */
    protected function renderTemplate($template, $params = [])
    {
        $this->smarty->assign($params);
        return $this->display(__FILE__, 'views/templates/front/' . $template);
    }

    /**
     * Configuration du module (page d'administration)
     */
    public function getContent()
    {
        $output = '';
        
        if (Tools::isSubmit('submitNosMarquesConfig')) {
            $webhookToken = Tools::getValue('NOSMARQUES_WEBHOOK_TOKEN');
            $cacheEnabled = Tools::getValue('NOSMARQUES_CACHE_ENABLED');
            
            if (!empty($webhookToken)) {
                Configuration::updateValue('NOSMARQUES_WEBHOOK_TOKEN', $webhookToken);
                $output .= $this->displayConfirmation($this->l('Token webhook mis à jour.'));
            }
            
            Configuration::updateValue('NOSMARQUES_CACHE_ENABLED', $cacheEnabled ? 1 : 0);
            $output .= $this->displayConfirmation($this->l('Configuration sauvegardée.'));
        }

        return $output . $this->renderConfigForm();
    }

    protected function renderConfigForm()
    {
        $fieldsForm = [
            'form' => [
                'legend' => [
                    'title' => $this->l('Configuration'),
                    'icon' => 'icon-cogs'
                ],
                'input' => [
                    [
                        'type' => 'text',
                        'label' => $this->l('Token Webhook'),
                        'name' => 'NOSMARQUES_WEBHOOK_TOKEN',
                        'desc' => $this->l('Token secret pour le webhook de mise à jour. Gardez-le secret !')
                    ],
                    [
                        'type' => 'switch',
                        'label' => $this->l('Activer le cache'),
                        'name' => 'NOSMARQUES_CACHE_ENABLED',
                        'desc' => $this->l('Mettre en cache la liste des marques pour améliorer les performances.'),
                        'values' => [
                            [
                                'id' => 'active_on',
                                'value' => 1,
                                'label' => $this->l('Oui')
                            ],
                            [
                                'id' => 'active_off',
                                'value' => 0,
                                'label' => $this->l('Non')
                            ]
                        ]
                    ]
                ],
                'submit' => [
                    'title' => $this->l('Sauvegarder'),
                    'class' => 'btn btn-default pull-right'
                ]
            ]
        ];

        $helper = new HelperForm();
        $helper->module = $this;
        $helper->name_controller = 'nosmarques';
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->currentIndex = AdminController::$currentIndex . '&configure=' . $this->name;
        $helper->title = $this->displayName;
        $helper->submit_action = 'submitNosMarquesConfig';
        $helper->fields_value = [
            'NOSMARQUES_WEBHOOK_TOKEN' => Configuration::get('NOSMARQUES_WEBHOOK_TOKEN'),
            'NOSMARQUES_CACHE_ENABLED' => Configuration::get('NOSMARQUES_CACHE_ENABLED')
        ];

        return $helper->generateForm([$fieldsForm]);
    }
}