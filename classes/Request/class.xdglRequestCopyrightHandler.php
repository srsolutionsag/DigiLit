<?php

/**
 * This file is part of ILIAS, a powerful learning management system
 * published by ILIAS open source e-Learning e.V.
 *
 * ILIAS is licensed with the GPL-3.0,
 * see https://www.gnu.org/licenses/gpl-3.0.en.html
 * You should have received a copy of said license along with the
 * source code, too.
 *
 * If this is not the case or you just want to try ILIAS, you'll find
 * us at:
 * https://www.ilias.de
 * https://github.com/ILIAS-eLearning
 */

declare(strict_types=1);

/**
 * @author Lukas Zehnder <lukas@sr.solutions>
 */
class xdglRequestCopyrightHandler
{
    public const F_COPYRIGHT = 'copyright';
    private ilDigiLitPlugin $pl;
    private ?int $copyright_id;
    private string $copyright_title;
    private string $copyright_icon;

    public function __construct(private xdglRequest $xdglRequest)
    {
        global $DIC;
        $this->pl = ilDigiLitPlugin::getInstance();
        $this->readCopyrightData();
    }

    public function isCopyrightEnabled(): bool
    {
        return ilMDSettings::_getInstance()->isCopyrightSelectionActive();
    }

    public function hasFile(): bool
    {
        return $this->xdglRequest->fileExists();
    }

    public function getCopyrightID(): ?int
    {
        return $this->copyright_id;
    }

    public function getCopyrightTitle(): string
    {
        return $this->copyright_title;
    }

    public function getCopyrightIcon(): string
    {
        return $this->copyright_icon;
    }

    private function readCopyrightData(): void
    {
        $this->copyright_id = null;
        $copyright_description = null;
        $ilObjDigiLitFacadeFactory = new ilObjDigiLitFacadeFactory();
        $request_usages = $ilObjDigiLitFacadeFactory->requestUsageFactory()->getRequestUsagesByRequestId($this->xdglRequest->getId());
        foreach ($request_usages as $request_usage) {
            $md_obj = new ilMD($request_usage->getObjId(), 0, ilDigiLitPlugin::PLUGIN_ID);
            $rights = $md_obj->getRights();
            if ($rights !== null) {
                $entry_description = $rights->getDescription();
                $entry_id = ilMDCopyrightSelectionEntry::_extractEntryId($entry_description);
                if ($entry_id >= $this->copyright_id) {
                    $this->copyright_id = $entry_id;
                    $copyright_description = $entry_description;
                }
            }
        }
        if ($this->copyright_id === null) {
            $this->copyright_id = ilMDCopyrightSelectionEntry::getDefault();
        }
        if ($copyright_description !== null) {
            $this->copyright_icon = ilMDUtils::_parseCopyright($copyright_description);
        } else {
            $this->copyright_icon = ilMDUtils::_getDefaultCopyright();
        }
        $this->copyright_title = (new ilMDCopyrightSelectionEntry($this->copyright_id))->getTitle();
    }

    public function getCopyrightRadioGroupInput(): ilRadioGroupInputGUI
    {
        $copyright_selection = new ilRadioGroupInputGUI($this->pl->txt('request_' . self::F_COPYRIGHT) , self::F_COPYRIGHT);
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
                $copyright_selection->setValue((string) $entry_id);
            }
        }
        return $copyright_selection;
    }

    public function updateCopyright(?int $copyright_id): void
    {
        if ($copyright_id === null || !$this->isCopyrightEnabled()) {
            return;
        }

        $ilObjDigiLitFacadeFactory = new ilObjDigiLitFacadeFactory();
        $request_usages = $ilObjDigiLitFacadeFactory->requestUsageFactory()->getRequestUsagesByRequestId($this->xdglRequest->getId());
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
            $this->readCopyrightData();
        }
    }

    public function deleteCopyright(): void
    {
        if (!$this->isCopyrightEnabled()) {
            return;
        }

        $ilObjDigiLitFacadeFactory = new ilObjDigiLitFacadeFactory();
        $request_usages = $ilObjDigiLitFacadeFactory->requestUsageFactory()->getRequestUsagesByRequestId($this->xdglRequest->getId());
        foreach ($request_usages as $request_usage) {
            $md_obj = new ilMD($request_usage->getObjId(), 0, ilDigiLitPlugin::PLUGIN_ID);
            $rights = $md_obj->getRights();
            if ($rights === null) {
                continue;
            }
            $rights->delete();
        }
        $this->readCopyrightData();
    }
}
