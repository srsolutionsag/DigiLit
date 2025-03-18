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
 * Class xdglSearchGUI
 *
 * @ilCtrl_isCalledBy xdglSearchGUI: ilRepositoryGUI, ilObjDigiLitGUI
 *
 * @author            : Benjamin Seglias   <bs@studer-raimann.ch>
 */
class xdglSearchGUI
{
    use DICTrait;

    public const CMD_STANDARD = 'searchForm';
    public const CMD_SEARCH = 'search';
    public const CMD_ADD_LITERATURE = 'addLiterature';

    protected \ilObjDigiLitAccess $access;
    protected \ilDigiLitPlugin $pl;
    protected \ilCtrl $ctrl;
    protected \ilObjDigiLitFacadeFactory $ilObjDigiLitFacadeFactory;

    public function __construct()
    {
        $this->access = new ilObjDigiLitAccess();
        $this->pl = ilDigiLitPlugin::getInstance();
        $this->ctrl = self::dic()->ctrl();
        $this->ilObjDigiLitFacadeFactory = new ilObjDigiLitFacadeFactory();
    }

    public function executeCommand(): void
    {
        $nextClass = self::dic()->ctrl()->getNextClass();
        $cmd = self::dic()->ctrl()->getCmd(self::CMD_STANDARD);
        $this->{$cmd}();
    }

    protected function searchForm()
    {
        $xdglSearchFormGUI = new xdglSearchFormGUI($this);
        self::dic()->ui()->mainTemplate()->setContent($xdglSearchFormGUI->getHTML());
        $this->ctrl->setParameter($this, 'new_type', ilDigiLitPlugin::PLUGIN_ID);
        $this->ctrl->setParameterByClass(ilObjDigiLitGUI::class, 'new_type', ilDigiLitPlugin::PLUGIN_ID);
        $this->ctrl->setParameter($this, 'previous_cmd', self::CMD_STANDARD);
        $this->ctrl->saveParameter($this, 'ref_id');
    }

    protected function search()
    {
        $xdglSearchFormGUI = new xdglSearchFormGUI($this);
        $xdglSearchFormGUI->setValuesByPost();
        $xdglSearchTableGUI = new xdglSearchTableGUI($this, self::CMD_STANDARD, "", $_POST['title'], $_POST['author']);
        $ilObjDigiLitGUI = new ilObjDigiLitGUI();
        $this->ctrl->setParameter($this, 'new_type', ilDigiLitPlugin::PLUGIN_ID);
        $this->ctrl->setParameterByClass(ilObjDigiLitGUI::class, 'new_type', ilDigiLitPlugin::PLUGIN_ID);
        $this->ctrl->setParameter($this, 'previous_cmd', self::CMD_SEARCH);
        $this->ctrl->saveParameterByClass(ilObjDigiLitGUI::class, 'ref_id');
        if (!empty($xdglSearchTableGUI->row_data)) {
            self::dic()->ui()->mainTemplate()->setContent($this->getAccordion([$xdglSearchFormGUI,
                                                                               $ilObjDigiLitGUI->initCreateForm('new')
            ], $xdglSearchTableGUI));
        } else {
            self::dic()->ui()->mainTemplate()->setContent($this->getAccordion([$xdglSearchFormGUI,
                                                                               $ilObjDigiLitGUI->initCreateForm('new')
            ]));
        }

    }

    protected function getAccordion($a_forms, xdglSearchTableGUI $a_search_table = null): string
    {
        $acc = new ilAccordionGUI();
        $acc->setBehaviour(ilAccordionGUI::FIRST_OPEN);
        $cnt = 1;
        foreach ($a_forms as $form_type => $cf) {
            $htpl = new ilTemplate("tpl.creation_acc_head.html", true, true, "Services/Object");

            // using custom form titles (used for repository plugins)
            $form_title = "";
            if (method_exists($this, "getCreationFormTitle")) {
                $form_title = $this->getCreationFormTitle($form_type);
            }
            if (!$form_title) {
                $form_title = $cf->getTitle();
            }

            // move title from form to accordion
            $htpl->setVariable(
                "TITLE",
                self::dic()->language()->txt("option") . " " . $cnt . ": " .
                $form_title
            );
            $cf->setTitle(null);
            $cf->setTitleIcon(null);
            $cf->setTableWidth("100%");

            if ($cf instanceof xdglSearchFormGUI && !empty($a_search_table)) {
                $acc->addItem($htpl->get(), $cf->getHTML() . $a_search_table->getHTML());
            } else {
                $acc->addItem($htpl->get(), $cf->getHTML());
            }
            $cnt++;
        }

        return "<div class='ilCreationFormSection'>" . $acc->getHTML() . "</div>";
    }

    protected function addLiterature()
    {
        $oldRequestId = $_POST['chosen_literature'];
        $oldRequest = xdglRequest::find($oldRequestId);
        $ilObjDigiLit = new ilObjDigiLit();
        $ilObjDigiLit->setType('xdgl');
        $ilObjDigiLit->setTitle($oldRequest->getTitle());
        $ilObjDigiLit->create();
        $ilObjectDigiLitGUI = new ilObjDigiLitGUI();
        $ilObjectDigiLitGUI->putObjectInTree($ilObjDigiLit, $ilObjDigiLit::returnParentCrsRefId($_GET['ref_id']));
        //pass $oldRequestId as array to afterSave in order that in afterSave the function function_get_args behaves correctly in this case as well as in the case a new xdlgRequest was created
        $oldRequestIdArray = [$oldRequestId];
        $ilObjectDigiLitGUI->afterSave($ilObjDigiLit);
    }
}
