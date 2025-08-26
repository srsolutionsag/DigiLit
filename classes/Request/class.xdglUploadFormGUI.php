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
    public const F_COPYRIGHT_ID = 'copyright_id';

    protected bool $replace;
    protected string $upload_name;
    protected string $upload_temp_name;
    protected ?int $copyright_id;


    public function __construct(protected xdglRequestGUI $parent_gui, protected \xdglRequest $request)
    {
        parent::__construct();
        global $ilCtrl;
        $this->ctrl = $ilCtrl;
        $this->replace = $this->request->fileExists();
        $this->pl = ilDigiLitPlugin::getInstance();
        $this->ctrl->saveParameter($this->parent_gui, xdglRequestGUI::XDGL_ID);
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
        $this->lng->loadLanguageModule('file');
        $copyright_selection = new ilRadioGroupInputGUI($this->lng->txt('md_copyright_value'), self::F_COPYRIGHT_ID);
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
        $this->addItem($copyright_selection);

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
        if($this->http->wrapper()->post()->has(self::F_COPYRIGHT_ID)) {
            $copyright_id = $this->http->wrapper()->post()->retrieve(self::F_COPYRIGHT_ID, $this->refinery->kindlyTo()->int());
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
            //TODO: create general copyright storage/update function/s in request class and use it here as well as in metadata editing form
            $this->parent_gui->updateCopyrightOfRequestFile($this->copyright_id, $this->request);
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
