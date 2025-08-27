<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

/**
 * GUI-Class xdglRequestGUI
 *
 * @author            Fabian Schmid <fs@studer-raimann.ch>
 * @author            Martin Studer <ms@studer-raimann.ch>
 * @version           1.0.00
 *
 * @ilCtrl_isCalledBy xdglRequestGUI : xdglMainGUI, ilObjComponentSettingsGUI
 */
class xdglRequestGUI
{
    public const XDGL_ID = 'xdgl_id';
    public const CDM_CONFIRM_REFUSE = 'confirmRefuse';
    public const CMD_SELECT_FILE = 'selectFile';
    public const CMD_CANCEL = 'cancel';
    public const CMD_INDEX = 'index';
    public const CMD_UPLOAD = 'upload';
    public const CMD_EDIT = 'edit';
    public const CMD_REPLACE_FILE = 'replaceFile';
    public const CMD_DOWNLOAD_FILE = 'downloadFile';
    public const CMD_DELETE_FILE = 'confirmDeleteFile';
    public const CMD_PERFORM_DELETE_FILE = 'deleteFile';
    public const CMD_DELETE_REQUEST = 'confirmDeleteRequest';
    public const CMD_PERFORM_DELETE_REQUEST = 'deleteRequest';
    public const CMD_SAVE = 'save';
    public const CMD_VIEW = 'view';
    public const CMD_UPDATE = 'update';
    public const CMD_CONFIRM_REFUSE = 'confirmRefuse';
    public const CMD_CHANGE_STATUS_TO_REFUSED = 'changeStatusToRefused';
    public const CMD_CHANGE_STATUS_TO_WIP = 'changeStatusToWip';
    public const CMD_APPLY_FILTER = 'applyFilter';
    public const CMD_RESET_FILTER = 'resetFilter';
    public const CMD_SANDBOX = 'sandbox';
    public const F_REASON = 'reason';
    public const F_COPYRIGHT_ID = 'copyright_id';
    private ilDigiLitPlugin $pl;
    /**
     * @var ilTabsGUI
     */
    protected $ilTabs;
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
    /**
     * @var srObjAlbum
     * TODO: What?
     */
    protected $album;
    /**
     * @var ilObjPhotoGallery
     * TODO: What?
     */
    public $obj_photo_gallery;
    /**
     * @var ilAccessHandler
     */
    protected $access;
    /**
     * @var ilObjPhotoGalleryGUI
     * TODO: What?
     */
    protected $parent_gui;
    protected ?\ActiveRecord $xdglRequest;
    protected \ilObjDigiLitFacadeFactory $ilObjDigiLitFacadeFactory;

    public function __construct()
    {
        global $tpl, $ilCtrl, $ilToolbar, $ilAccess, $ilTabs;
        $this->ilTabs = $ilTabs;
        $this->pl = ilDigiLitPlugin::getInstance();
        $this->tpl = $tpl;
        $this->access = $ilAccess;
        $this->ctrl = $ilCtrl;
        $this->toolbar = $ilToolbar;
        $this->ilObjDigiLitFacadeFactory = new ilObjDigiLitFacadeFactory();
        $this->xdglRequest = xdglRequest::find($_GET[self::XDGL_ID]);
        $this->ctrl->saveParameter($this, self::XDGL_ID);
    }

    public function executeCommand(): void
    {
        ilObjDigiLitAccess::isManager(true);
        $cmd = $this->ctrl->getCmd(self::CMD_RESET_FILTER);
        switch ($cmd) {
            case self::CMD_INDEX:
            case self::CMD_CANCEL:
            case 'configure':
            case '':
                $this->index();
                break;
            case self::CDM_CONFIRM_REFUSE:
            case self::CMD_UPLOAD:
            case self::CMD_EDIT:
            case self::CMD_SAVE:
            case self::CMD_VIEW:
            case self::CMD_UPDATE:
            case self::CMD_CONFIRM_REFUSE:
            case self::CMD_CHANGE_STATUS_TO_REFUSED:
            case self::CMD_CHANGE_STATUS_TO_WIP:
            case self::CMD_APPLY_FILTER:
            case self::CMD_RESET_FILTER:
            case self::CMD_SELECT_FILE:
            case self::CMD_REPLACE_FILE:
            case self::CMD_DELETE_FILE:
            case self::CMD_PERFORM_DELETE_FILE:
            case self::CMD_DELETE_REQUEST:
            case self::CMD_PERFORM_DELETE_REQUEST:
            case self::CMD_SANDBOX:
            case self::CMD_DOWNLOAD_FILE:
                $this->$cmd();
                break;
        }
    }

    public function index(): void
    {
        ilObjDigiLitAccess::isManager(true);
        $xdglRequestTableGUI = new xdglRequestTableGUI($this, $this->ctrl->getCmd());
        $xdglRequestTableGUI->parseData();
        $this->tpl->setContent($xdglRequestTableGUI->getHTML());
    }

    protected function applyFilter()
    {
        ilObjDigiLitAccess::isManager(true);
        $tableGui = new xdglRequestTableGUI($this, self::CMD_INDEX);
        $tableGui->resetOffset(true);
        $tableGui->writeFilterToSession();
        $this->ctrl->redirect($this, self::CMD_INDEX);
    }

    protected function resetFilter()
    {
        ilObjDigiLitAccess::isManager(true);
        $tableGui = new xdglRequestTableGUI($this, self::CMD_INDEX);
        $tableGui->resetOffset();
        $tableGui->resetFilter();
        $this->ctrl->redirect($this, self::CMD_INDEX);
    }

    public function view(): void
    {
        ilObjDigiLitAccess::isManager(true);
        $xdglRequestFormGUI = new xdglRequestFormGUI($this, $this->xdglRequest, true, false, false);
        $xdglRequestFormGUI->fillForm();
        $this->tpl->setContent($xdglRequestFormGUI->getHTML());
    }

    public function edit(): void
    {
        ilObjDigiLitAccess::isManager(true);
        $xdglRequestFormGUI = new xdglRequestFormGUI($this, $this->xdglRequest, false, false, false);
        $xdglRequestFormGUI->fillForm();
        $this->tpl->setContent($xdglRequestFormGUI->getHTML());
    }

    public function update(): void
    {
        ilObjDigiLitAccess::isManager(true);
        $xdglRequestFormGUI = new xdglRequestFormGUI($this, $this->xdglRequest, false, false, false);
        $xdglRequestFormGUI->setValuesByPost();
        if ($xdglRequestFormGUI->saveObject(null)) {
            $this->tpl->setOnScreenMessage('success', $this->pl->txt('msg_success_edit'), true);
            $this->ctrl->setParameter($this, self::XDGL_ID, null);
            $this->ctrl->redirect($this, self::CMD_INDEX);
        } else {
            $this->tpl->setContent($xdglRequestFormGUI->getHTML());
        }
    }

    protected function save()
    {
        ilObjDigiLitAccess::isManager(true);
        $xdglRequestFormGUI = new xdglRequestFormGUI($this, $this->xdglRequest);
        $xdglRequestFormGUI->setValuesByPost();
        if ($xdglRequestFormGUI->saveObject(null)) {
            $this->tpl->setOnScreenMessage('success', $this->pl->txt('msg_success_add'), true);
            $this->ctrl->setParameter($this, self::XDGL_ID, null);
            $this->ctrl->redirect($this, self::CMD_INDEX);
        } else {
            $this->tpl->setContent($xdglRequestFormGUI->getHTML());
        }
    }

    protected function confirmRefuse()
    {
        ilObjDigiLitAccess::isManager(true);
        $form = $this->initRefuseForm();
        $this->tpl->setContent($form->getHTML());
    }

    protected function changeStatusToRefused()
    {
        ilObjDigiLitAccess::isManager(true);
        $form = $this->initRefuseForm();
        if ($form->checkInput()) {
            global $ilUser;
            $this->xdglRequest->setRejectionReason($form->getInput(self::F_REASON));
            $this->xdglRequest->setStatus(xdglRequest::STATUS_REFUSED);
            $this->xdglRequest->setLibrarianId($ilUser->getId());
            $this->xdglRequest->updateInternal();
            xdglNotification::sendRejected($this->xdglRequest);
            $this->ctrl->setParameter($this, self::XDGL_ID, null);
            $this->ctrl->redirect($this, self::CMD_INDEX);
        } else {
            $form->setValuesByPost();
            $this->tpl->setContent($form->getHTML());
        }
    }

    protected function changeStatusToWip()
    {
        global $ilUser;
        ilObjDigiLitAccess::isManager(true);
        $this->xdglRequest->setStatus(xdglRequest::STATUS_IN_PROGRRESS);
        $this->xdglRequest->setLibrarianId($ilUser->getId());
        $this->xdglRequest->updateInternal();
        $this->ctrl->setParameter($this, self::XDGL_ID, null);
        $this->ctrl->redirect($this, self::CMD_INDEX);
    }

    protected function selectFile()
    {
        ilObjDigiLitAccess::isManager(true);
        $upload_form = new xdglUploadFormGUI($this, $this->xdglRequest);
        $this->tpl->setContent($upload_form->getHTML());
    }

    protected function replaceFile()
    {
        ilObjDigiLitAccess::isManager(true);
        $upload_form = new xdglUploadFormGUI($this, $this->xdglRequest);
        $this->tpl->setContent($upload_form->getHTML());
    }

    protected function upload()
    {
        ilObjDigiLitAccess::isManager(true);
        $upload_form = new xdglUploadFormGUI($this, $this->xdglRequest);
        if (!$upload_form->uploadFile()) {
            $this->tpl->setContent($upload_form->getHTML());
            return;
        }

        $this->ctrl->setParameter($this, self::XDGL_ID, null);
        $this->ctrl->redirect($this, self::CMD_INDEX);
    }

    protected function confirmDeleteFile()
    {
        ilObjDigiLitAccess::isManager(true);
        $ilConfirmationGUI = new ilConfirmationGUI();
        $ilConfirmationGUI->setFormAction($this->ctrl->getFormAction($this));
        $ilConfirmationGUI->setHeaderText($this->pl->txt('msg_request_delete_file'));
        $ilConfirmationGUI->setCancel($this->pl->txt('request_cancel'), self::CMD_CANCEL);
        $ilConfirmationGUI->setConfirm($this->pl->txt('request_delete_file'), self::CMD_PERFORM_DELETE_FILE);
        $ilConfirmationGUI->addItem(self::XDGL_ID, $this->xdglRequest->getId(), $this->xdglRequest->getTitle());
        $this->tpl->setContent($ilConfirmationGUI->getHTML());
    }

    /**
     * @throws Exception
     */
    protected function deleteFile()
    {
        ilObjDigiLitAccess::isManager(true);
        try {
            $this->xdglRequest->deleteFile();
            $this->deleteCopyrightOfRequestFile($this->xdglRequest);
            global $ilUser;
            $this->xdglRequest->setLibrarianId($ilUser->getId());
            $this->tpl->setOnScreenMessage('success', $this->pl->txt('msg_request_file_deleted'), true);
        } catch (Exception $e) {
            $this->tpl->setOnScreenMessage('failure', $e->getMessage(), true);
        }
        $this->ctrl->redirect($this, self::CMD_INDEX);
    }

    protected function confirmDeleteRequest()
    {
        ilObjDigiLitAccess::isManager(true);
        $ilConfirmationGUI = new ilConfirmationGUI();
        $ilConfirmationGUI->setFormAction($this->ctrl->getFormAction($this));
        $xdglRequestUsageArray = $this->ilObjDigiLitFacadeFactory->requestUsageFactory()->getRequestUsagesByRequestId(
            $this->xdglRequest->getId()
        );
        $crs_titles_array = $this->ilObjDigiLitFacadeFactory->requestUsageFactory()->getAllCoursTitlesWithRequestUsages(
            $xdglRequestUsageArray
        );
        $ilConfirmationGUI->setCancel($this->pl->txt('request_cancel'), self::CMD_CANCEL);
        if (!empty($crs_titles_array)) {
            $ilConfirmationGUI->setHeaderText(
                $this->pl->txt('msg_request_delete_with_usages') . "<pre>" . implode(
                    PHP_EOL,
                    $crs_titles_array
                )
                . "</pre>"
            );
            $ilConfirmationGUI->setConfirm($this->pl->txt('delete_request'), self::CMD_PERFORM_DELETE_REQUEST);
        } else {
            $ilConfirmationGUI->setHeaderText($this->pl->txt('msg_request_delete'));
            $ilConfirmationGUI->setConfirm($this->pl->txt('delete_request'), self::CMD_PERFORM_DELETE_REQUEST);
        }
        $ilConfirmationGUI->addItem(self::XDGL_ID, $this->xdglRequest->getId(), $this->xdglRequest->getTitle());
        $this->tpl->setContent($ilConfirmationGUI->getHTML());
    }

    /**
     * @throws Exception
     */
    protected function deleteRequest(): void
    {
        ilObjDigiLitAccess::isManager(true);
        try {
            $this->ilObjDigiLitFacadeFactory->requestUsageFactory()->deleteUsagesAndDigiLitObjectsByRequestId(
                $this->xdglRequest->getId()
            );
            $this->deleteCopyrightOfRequestFile($this->xdglRequest);
            $this->xdglRequest->setStatus(xdglRequest::STATUS_DELETED);
            $this->xdglRequest->updateInternal();
            $this->tpl->setOnScreenMessage('success', $this->pl->txt('msg_request_deleted'), true);
        } catch (Exception $e) {
            $this->tpl->setOnScreenMessage('failure', $e->getMessage(), true);
        }
        $this->ctrl->redirect($this, self::CMD_INDEX);
    }

    protected function downloadFile(): void
    {
        ilObjDigiLitAccess::isManager(true);
        $this->xdglRequest->deliverFile();
    }

    protected function initRefuseForm(): \ilPropertyFormGUI
    {
        $form = new ilPropertyFormGUI();
        $form->setFormAction($this->ctrl->getFormAction($this));
        $form->setTitle($this->pl->txt('request_refuse'));

        $te = new ilTextAreaInputGUI($this->pl->txt('request_refuse_reason'), self::F_REASON);
        $te->setCols(100);
        $te->setRequired(true);
        $te->setRows(10);
        $form->addItem($te);

        $form->addCommandButton(self::CMD_CHANGE_STATUS_TO_REFUSED, $this->pl->txt('request_refuse'));
        $form->addCommandButton(self::CMD_CANCEL, $this->pl->txt('request_cancel'));

        return $form;
    }

    public static function updateCopyrightOfRequestFile(?int $copyright_id, xdglRequest $xdgl_request): void
    {
        if (!ilMDSettings::_getInstance()->isCopyrightSelectionActive() || $copyright_id === null) {
            return;
        }

        $ilObjDigiLitFacadeFactory = new ilObjDigiLitFacadeFactory();
        $request_usages = $ilObjDigiLitFacadeFactory->requestUsageFactory()->getRequestUsagesByRequestId($xdgl_request->getId());
        foreach ($request_usages as $request_usage) {
            $md_obj = new ilMD($request_usage->getObjId(), 0, ilDigiLitPlugin::PLUGIN_ID);
            $rights = $md_obj->getRights();
            if ($rights === null) {
                $rights = $md_obj->addRights();
                $rights->save();
            }

            $rights->setCopyrightAndOtherRestrictions("Yes");
            $rights->setDescription('il_copyright_entry__' . IL_INST_ID . '__' . $copyright_id);
            $rights->update();
            $md_obj->update();
        }
    }

    protected function deleteCopyrightOfRequestFile(xdglRequest $xdgl_request): void
    {
        if (!ilMDSettings::_getInstance()->isCopyrightSelectionActive()) {
            return;
        }

        $ilObjDigiLitFacadeFactory = new ilObjDigiLitFacadeFactory();
        $request_usages = $ilObjDigiLitFacadeFactory->requestUsageFactory()->getRequestUsagesByRequestId($xdgl_request->getId());
        foreach ($request_usages as $request_usage) {
            $md_obj = new ilMD($request_usage->getObjId(), 0, ilDigiLitPlugin::PLUGIN_ID);
            $rights = $md_obj->getRights();
            if ($rights === null) {
                continue;
            }
            $rights->delete();
        }
    }

    public static function getCopyrightTextOfRequest(xdglRequest $xdgl_request): string
    {
        $copyright_id = self::getCopyrightIdentifierOfRequest($xdgl_request);
        if ($copyright_id === null) {
            $copyright_id = ilMDCopyrightSelectionEntry::getDefault();
        }
        return (new ilMDCopyrightSelectionEntry($copyright_id))->getTitle();
    }


    public static function getCopyrightIconOfRequest(xdglRequest $xdgl_request): string
    {
        if (!ilMDSettings::_getInstance()->isCopyrightSelectionActive()) {
            return "";
        }

        $copyright_id = null;
        $copyright_description = null;
        $ilObjDigiLitFacadeFactory = new ilObjDigiLitFacadeFactory();
        $request_usages = $ilObjDigiLitFacadeFactory->requestUsageFactory()->getRequestUsagesByRequestId($xdgl_request->getId());
        foreach ($request_usages as $request_usage) {
            $md_obj = new ilMD($request_usage->getObjId(), 0, ilDigiLitPlugin::PLUGIN_ID);
            $rights = $md_obj->getRights();
            if ($rights !== null) {
                $cpr_desc = $rights->getDescription();
                $cpr_id = ilMDCopyrightSelectionEntry::_extractEntryId($cpr_desc);
                if ($cpr_id >= $copyright_id) {
                    $copyright_id = $cpr_id;
                    $copyright_description = $cpr_desc;
                }
            }
        }
        if ($copyright_description === null) {
            return ilMDUtils::_getDefaultCopyright();
        }
        return ilMDUtils::_parseCopyright($copyright_description);
    }


    public static function getCopyrightIdentifierOfRequest(xdglRequest $xdgl_request): ?int
    {
        if (!ilMDSettings::_getInstance()->isCopyrightSelectionActive()) {
            return null;
        }

        $copyright_id = null;
        $ilObjDigiLitFacadeFactory = new ilObjDigiLitFacadeFactory();
        $request_usages = $ilObjDigiLitFacadeFactory->requestUsageFactory()->getRequestUsagesByRequestId($xdgl_request->getId());
        foreach ($request_usages as $request_usage) {
            $md_obj = new ilMD($request_usage->getObjId(), 0, ilDigiLitPlugin::PLUGIN_ID);
            $rights = $md_obj->getRights();
            if ($rights !== null) {
                $copyright_description = $rights->getDescription();
                $cpr_id = ilMDCopyrightSelectionEntry::_extractEntryId($copyright_description);
                if ($cpr_id >= $copyright_id) {
                    $copyright_id = $cpr_id;
                }
            }
        }
        return $copyright_id;
    }


    public static function getCopyrightInputItem(): ilRadioGroupInputGUI
    {
        global $DIC;
        $DIC->language()->loadLanguageModule('file');
        $copyright_selection = new ilRadioGroupInputGUI($DIC->language()->txt('md_copyright_value'), self::F_COPYRIGHT_ID);
        $copyright_options = ilMDCopyrightSelectionEntry::_getEntries();
        $default_entry_id = ilMDCopyrightSelectionEntry::getDefault();
        foreach ($copyright_options as $copyright_option) {
            if ($copyright_option->getOutdated()) {
                continue;
            }
            $entry_id = $copyright_option->getEntryId();
            $copyright_selection->addOption(new ilRadioOption(
                $copyright_option->getTitle(),
                (string) $entry_id,
                $copyright_option->getDescription()
            ));
            if ($entry_id === $default_entry_id) {
                $copyright_selection->setValue($entry_id);
            }
        }
        return $copyright_selection;
    }
}
