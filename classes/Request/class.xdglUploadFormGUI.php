<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

/**
 * GUI-Class xdglRequestFormGUI
 *
 * @author            Martin Studer <ms@studer-raimann.ch>
 * @author            Gabriel Comte <gc@studer-raimann.ch>
 * @author            Fabian Schmid <fs@studer-raimann.ch>
 * @version           1.0.00
 *
 */
class xdglUploadFormGUI extends ilPropertyFormGUI
{
    public const F_FILE_UPLOAD = 'file_upload';

    protected bool $replace;
    protected string $upload_name;
    protected string $upload_temp_name;
    protected ?int $copyright_id = null;
    protected xdglRequestCopyrightHandler $copyright_handler;


    public function __construct(protected xdglRequestGUI $parent_gui, protected \xdglRequest $request)
    {
        parent::__construct();
        global $ilCtrl;
        $this->ctrl = $ilCtrl;
        $this->replace = $this->request->fileExists();
        $this->pl = ilDigiLitPlugin::getInstance();
        $this->ctrl->saveParameter($this->parent_gui, xdglRequestGUI::XDGL_ID);
        $this->copyright_handler = new xdglRequestCopyrightHandler($this->request);
        $this->initForm();
    }

    protected function initForm()
    {
        $this->setFormAction($this->ctrl->getFormAction($this->parent_gui));
        if ($this->replace) {
            $this->setTitle($this->pl->txt('replace_title'));
        } else {
            $this->setTitle($this->pl->txt('upload_title'));
        }

        // Add File-Upload
        $in_file = new ilFileInputGUI($this->pl->txt('upload_file'), self::F_FILE_UPLOAD);
        $in_file->setSuffixes(['pdf']);
        $in_file->setRequired(true);
        $this->addItem($in_file);

        // Add Copyright Selection
        if ($this->copyright_handler->isCopyrightEnabled()) {
            $this->addItem($this->copyright_handler->getCopyrightRadioGroupInput());
        }

        if ($this->replace) {
            $this->addCommandButton(xdglRequestGUI::CMD_UPLOAD, $this->pl->txt('upload_replace'));
        } else {
            $this->addCommandButton(xdglRequestGUI::CMD_UPLOAD, $this->pl->txt('upload_save'));
        }

        $this->addCommandButton(xdglRequestGUI::CMD_CANCEL, $this->pl->txt('upload_cancel'));
    }

    protected function readForm(): bool
    {
        if (!$this->checkInput()) {
            return false;
        }
        $this->upload_name = $_FILES[self::F_FILE_UPLOAD]['name'];
        $this->upload_temp_name = $_FILES[self::F_FILE_UPLOAD]['tmp_name'];
        if($this->http->wrapper()->post()->has(xdglRequestCopyrightHandler::F_COPYRIGHT)) {
            $copyright_id = $this->http->wrapper()->post()->retrieve(xdglRequestCopyrightHandler::F_COPYRIGHT, $this->refinery->kindlyTo()->int());
            if ($copyright_id > 0) {
                $this->copyright_id = $copyright_id;
            }
        }
        return true;
    }

    /**
     * @throws Exception
     */
    public function uploadFile(): bool
    {
        $check = $this->readForm();
        if (!$check) {
            return false;
        }
        if ($this->request->uploadFileFromForm($this)) {
            global $ilUser;
            $this->copyright_handler->updateCopyright($this->copyright_id);
            $this->request->setLibrarianId($ilUser->getId());
            $this->request->updateInternal();
            $this->global_tpl->setOnScreenMessage('success', $this->pl->txt('msg_success_upload'), true);
            xdglNotification::sendUploaded($this->request);

            return true;
        }

        return false;
    }


    public function getUploadName(): string
    {
        return $this->upload_name;
    }

    protected function setUploadName(string $upload_name): void
    {
        $this->upload_name = $upload_name;
    }

    public function getUploadTempName(): string
    {
        return $this->upload_temp_name;
    }

    protected function setUploadTempName(string $upload_temp_name): void
    {
        $this->upload_temp_name = $upload_temp_name;
    }

    public function getCopyrightID(): ?int
    {
        return $this->copyright_id;
    }

    protected function setCopyrightID(int $copyright_id): void
    {
        $this->copyright_id = $copyright_id;
    }
}
