<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

/**
 * Class ilObjDigiLit
 *
 * @author  Fabian Schmid <fs@studer-raimann.ch>
 * @author  Martin Studer <ms@studer-raimann.ch>
 * @author  Gabriel Comte <gc@studer-raimann.ch>
 *
 * @version 1.0.00
 */
class ilObjDigiLit extends ilObjectPlugin
{
    /**
     * @var bool
     */
    protected $object;

    protected function initType(): void
    {
        $this->setType(ilDigiLitPlugin::PLUGIN_ID);
    }

    protected function doCreate(bool $clone_mode = false): void
    {
    }

    protected function doRead(): void
    {
    }

    protected function doUpdate(): void
    {
    }

    protected function doDelete(): void
    {
        $use_search = (bool) xdglConfig::getConfigValue(xdglConfig::F_USE_SEARCH);
        $ilObjDigiLitFacadeFactory = new ilObjDigiLitFacadeFactory();
        $request_usage = $ilObjDigiLitFacadeFactory->requestUsageFactory()->getInstanceByObjectId($this->getId());
        if (!$use_search) {
            $request = xdglRequest::find($request_usage->getRequestId());
            try {
                $request->deleteFile();
            } catch (Throwable) {
            }
            $request->delete();
        }
        $request_usage->delete();
    }

    protected function doCloneObject(ilObject2 $new_obj, int $a_target_id, /*?int*/ $a_copy_id = null): void
    {
        $ilObjDigiLitFacadeFactory = new ilObjDigiLitFacadeFactory();
        $xdglRequestUsage = $ilObjDigiLitFacadeFactory->requestUsageFactory()->getInstanceByObjectId($this->getId());
        $ilObjDigiLitFacadeFactory->requestUsageFactory()->copyRequestUsage($xdglRequestUsage, $new_obj->getId());
    }

    /**
     * @param int $ref_id
     *
     * @return int
     */
    public static function returnParentCrsRefId($ref_id)
    {
        global $DIC;
        global $tree;
        $main_tpl = $DIC->ui()->mainTemplate();
        /**
         * @var ilTree $tree
         */
        $pl = ilDigiLitPlugin::getInstance();
        while (ilObject2::_lookupType($ref_id, true) !== 'crs') {
            if ($ref_id == 1) {
                $main_tpl->setOnScreenMessage('failure', $pl->txt("course_needed"), true);
                ilUtil::redirect('/');
            }
            $ref_id = $tree->getParentId($ref_id);
        }

        return $ref_id;
    }

    public static function getObjectById($obj_id)
    {
        global $ilDB;
        $query = "SELECT * FROM ilias.object_data where obj_id = " . $ilDB->quote($obj_id, "text");
        $obj_set = $ilDB->query($query);
        $obj_rec = $ilDB->fetchAssoc($obj_set);

        return $obj_rec;
    }

    public static function updateObjDigiLitTitle(array $ilObjDigiLit_rec): void
    {
        global $ilDB;
        $ilDB->manipulate(
            "UPDATE object_data SET title = " . $ilDB->quote($ilObjDigiLit_rec['title']) . " WHERE obj_id = "
            . $ilDB->quote($ilObjDigiLit_rec['obj_id'], "integer")
        );
    }
}
