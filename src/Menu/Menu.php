<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

namespace srag\Plugins\DigiLit\Menu;

use ilDigiLitPlugin;
use ILIAS\GlobalScreen\Scope\MainMenu\Factory\AbstractBaseItem;
use ILIAS\GlobalScreen\Scope\MainMenu\Provider\AbstractStaticPluginMainMenuProvider;
use ILIAS\UI\Component\Symbol\Icon\Standard;
use ilObjDigiLitAccess;
use ilUIPluginRouterGUI;
use xdglMainGUI;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class Menu extends AbstractStaticPluginMainMenuProvider
{
    public const PLUGIN_CLASS_NAME = ilDigiLitPlugin::class;
    
    public function getStaticTopItems(): array
    {
        return [
            $this->symbol(
                $this->mainmenu->topParentItem($this->if->identifier(ilDigiLitPlugin::PLUGIN_ID . "_top"))
                               ->withTitle(ilDigiLitPlugin::PLUGIN_NAME)
                               ->withAvailableCallable(fn(): bool => true)
                               ->withVisibilityCallable(fn(): bool => ilObjDigiLitAccess::hasAccessToMainGUI())
            )
        ];
    }

    public function getStaticSubItems(): array
    {
        $parent = $this->getStaticTopItems()[0];

        $plugin = ilDigiLitPlugin::getInstance();

        return [
            $this->symbol(
                $this->mainmenu->link($this->if->identifier(ilDigiLitPlugin::PLUGIN_ID . "_main"))
                               ->withParent($parent->getProviderIdentification())
                               ->withTitle($plugin->txt("main_menu_button"))
                               ->withAction(
                                   $this->dic->ctrl()->getLinkTargetByClass([
                                       ilUIPluginRouterGUI::class,
                                       xdglMainGUI::class
                                   ])
                               )
                               ->withAvailableCallable(fn(): bool => true)
                               ->withVisibilityCallable(fn(): bool => ilObjDigiLitAccess::hasAccessToMainGUI())
            )
        ];
    }

    protected function symbol(AbstractBaseItem $entry): AbstractBaseItem
    {

        return $entry->withSymbol(
            $this->dic->ui()->factory()->symbol()->icon()->standard(
                Standard::FILE,
                ilDigiLitPlugin::PLUGIN_NAME
            )
        );

    }
}
