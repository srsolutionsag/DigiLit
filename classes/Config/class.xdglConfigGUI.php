<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

/**
 * Class xdglConfigGUI
 *
 * @author            Fabian Schmid <fs@studer-raimann.ch>
 * @version           1.0.00
 *
 * @ilCtrl_isCalledBy xdglConfigGUI : xdglMainGUI, ilObjComponentSettingsGUI
 */
class xdglConfigGUI
{
    public const CMD_STANDARD = 'configure';
    public const CMD_INDEX = 'index';
    public const CMD_CANCEL = 'cancel';
    public const CMD_SAVE = 'save';
    public const TAB_SETTINGS = 'settings';
    public const TAB_LIBRARIES = 'libraries';
    private ilDigiLitPlugin $pl;
    /**
     * @var ilTabsGUI
     */
    protected $tabs_gui;
    /**
     * @var ilPropertyFormGUI
     */
    protected $form;
    /**
     * @var ilToolbarGUI
     */
    protected $toolbar;
    /**
     * @var ilCtrl
     */
    protected $ctrl;
    /**
     * @var ilTemplate
     */
    protected $tpl;

    public function __construct()
    {
        global $tpl, $ilCtrl, $ilTabs;
        $this->tpl = $tpl;
        $this->tabs_gui = $ilTabs;
        $this->ctrl = $ilCtrl;
        $this->pl = ilDigiLitPlugin::getInstance();
    }

    public function executeCommand(): void
    {
        $cmd = $this->ctrl->getCmd();
        switch ($cmd) {
            case self::CMD_STANDARD:
            case self::CMD_INDEX:
            case self::CMD_CANCEL:
            case '':
                $this->index();
                break;
            case self::CMD_SAVE:
                $this->$cmd();
                break;
        }
    }

    public function index(): ?bool
    {
        if (!ilObjDigiLitAccess::isAdmin()) {
            return false;
        }
        $form = new xdglConfigFormGUI($this);
        $form->fillForm();
        $this->tpl->setContent($form->getHTML());
        return null;
    }

    protected function save(): ?bool
    {
        if (!ilObjDigiLitAccess::isAdmin()) {
            return false;
        }
        $form = new xdglConfigFormGUI($this);
        $form->setValuesByPost();
        if ($form->saveObject()) {
            $this->tpl->setOnScreenMessage('success', $this->pl->txt('msg_success_add'), true);
            $this->ctrl->redirect($this, self::CMD_INDEX);
        }
        $this->tpl->setContent($form->getHTML());
        return null;
    }
}
