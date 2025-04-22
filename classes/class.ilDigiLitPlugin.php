<?php

use ILIAS\DI\Container;

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

/**
 * @noRector
 */
require_once __DIR__ . '/../vendor/autoload.php';

use srag\DIC\DigiLit\DICTrait;
use srag\Plugins\DigiLit\Menu\Menu;

/**
 * DigiLit repository object plugin
 *
 * @author  Fabian Schmid <fs@studer-raimann.ch>
 * @author  Martin Studer <ms@studer-raimann.ch>
 * @author  Gabriel Comte <gc@studer-raimann.ch>
 *
 * @version 1.0.00
 *
 */
class ilDigiLitPlugin extends ilRepositoryObjectPlugin
{
    use DICTrait;

    public const PLUGIN_ID = 'xdgl';
    public const PLUGIN_NAME = 'DigiLit';

    private static ?ilDigiLitPlugin $instance = null;

    /**
     * @deprecated
     */
    public static function getInstance(): self
    {
        if (!self::$instance instanceof self) {
            global $DIC;
            $component_factory = $DIC['component.factory'];
            self::$instance = $component_factory->getPlugin(self::PLUGIN_ID);
        }

        return self::$instance;
    }

    /**
     * @internal This is a workaround: ILIAS 9 creates an instance of the plugin before the globalscreen has been initialized.
     * this only happens for RepositoryObject plugins. tehrefore we cannot set the MainBarProvider in the constructor.
     */
    public function exchangeUIFactoryAfterInitialization(string $dic_key, Container $dic): Closure
    {
        global $DIC;
        static $initialized;
        if (isset($DIC['global_screen']) && !$initialized) {
            $this->provider_collection->setMainBarProvider(
                new Menu($DIC, $this)
            );
            $initialized = true;
        }
        return parent::exchangeUIFactoryAfterInitialization($dic_key, $dic);
    }

    public function getPluginName(): string
    {
        return self::PLUGIN_NAME;
    }

    protected function uninstallCustom(): void
    {
        $this->db->dropTable(xdglConfig::TABLE_NAME, false);
        $this->db->dropTable(xdglLibrarian::TABLE_NAME, false);
        $this->db->dropTable(xdglLibrary::TABLE_NAME, false);
        $this->db->dropTable(xdglRequest::TABLE_NAME, false);
        $this->db->dropTable(xdglRequestUsage::TABLE_NAME, false);
    }

    public function allowCopy(): bool
    {
        return false;
    }
}
