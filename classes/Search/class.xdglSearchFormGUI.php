<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

use srag\DIC\DigiLit\DICTrait;

/**
 * Class xdglSearchFormGUI
 *
 * @author: Benjamin Seglias   <bs@studer-raimann.ch>
 */
class xdglSearchFormGUI extends ilPropertyFormGUI
{
    use DICTrait;
    protected \ilObjDigiLitAccess $access;
    protected \ilDigiLitPlugin $pl;

    /**
     * xdglSearchFormGUI constructor.
     *
     * @param xdglSearchGUI $parent_gui
     */
    public function __construct(protected \xdglSearchGUI $parent_gui)
    {

        $this->access = new ilObjDigiLitAccess();
        $this->pl = ilDigiLitPlugin::getInstance();
        parent::__construct();
        $this->setFormAction(self::dic()->ctrl()->getFormAction($this->parent_gui));
        $this->initForm();
    }

    public function initForm(): void
    {
        $this->setTarget('_top');
        $this->setTitle($this->pl->txt('search_literature'));

        $ti = new ilTextInputGUI($this->pl->txt('author'), 'author');
        $this->addItem($ti);

        $ti = new ilTextInputGUI($this->pl->txt('title'), 'title');
        $this->addItem($ti);

        $this->addCommandButton(xdglSearchGUI::CMD_SEARCH, $this->pl->txt('search'));
    }

}
