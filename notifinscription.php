<?php
/**
* 2007-2023 PrestaShop
*
* NOTICE OF LICENSE
*
* This source file is subject to the Academic Free License (AFL 3.0)
* that is bundled with this package in the file LICENSE.txt.
* It is also available through the world-wide-web at this URL:
* http://opensource.org/licenses/afl-3.0.php
* If you did not receive a copy of the license and are unable to
* obtain it through the world-wide-web, please send an email
* to license@prestashop.com so we can send you a copy immediately.
*
* DISCLAIMER
*
* Do not edit or add to this file if you wish to upgrade PrestaShop to newer
* versions in the future. If you wish to customize PrestaShop for your
* needs please refer to http://www.prestashop.com for more information.
*
*  @author    PrestaShop SA <contact@prestashop.com>
*  @copyright 2007-2023 PrestaShop SA
*  @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
*  International Registered Trademark & Property of PrestaShop SA
*/

if (!defined('_PS_VERSION_')) {
    exit;
}

class Notifinscription extends Module
{
    protected $config_form = false;

    public function __construct()
    {
        $this->name = 'notifinscription';
        $this->tab = 'front_office_features';
        $this->version = '1.0.0';
        $this->author = 'Prestakira';
        $this->need_instance = 0;

        /**
         * Set $this->bootstrap to true if your module is compliant with bootstrap (PrestaShop 1.6)
         */
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('Notification d\'inscription par mail');
        $this->description = $this->l('Simple module de notification des inscriptions par mail');

        $this->ps_versions_compliancy = array('min' => '1.6', 'max' => _PS_VERSION_);
    }

    /**
     * Don't forget to create update methods if needed:
     * http://doc.prestashop.com/display/PS16/Enabling+the+Auto-Update
     */
    public function install()
    {
        Configuration::updateValue('NOTIFINSCRIPTION_LIVE_MODE', false);

        return parent::install() &&
            $this->registerHook('header') &&
            $this->registerHook('displayBackOfficeHeader') && 
            $this->registerHook('actionCustomerAccountAdd');
    }

    public function uninstall()
    {
        Configuration::deleteByName('NOTIFINSCRIPTION_LIVE_MODE');

        return parent::uninstall();
    }

    public function getContent()
    {
        $this->_html = '<h2>'.$this->displayName.'</h2>';
        $this->_displayForm();

        return $this->_html;
    }

    private function _displayForm()
    {
        global $cookie;
        /* Language */
        $defaultLanguage = (int)(Configuration::get('PS_LANG_DEFAULT'));
        $languages = Language::getLanguages(false);
        $divLangName = 'text¤title';

        $this->_html .= '';
    }

    public function hookActionCustomerAccountAdd($params) {
        $customer = $params['newCustomer'];
        $emailsVars = array( 'customerName' => $customer->firstname.' '.$customer->lastname,
        'customerEmail' => $customer->email);
        $id_lang = $this->context->language->id;

        Mail::Send($id_lang, 'account', 'Nouveau compte', $emailsVars, 'mail@mail.test',null,null, null,null, null,dirname(__FILE__).'/mails/');

    }
}

