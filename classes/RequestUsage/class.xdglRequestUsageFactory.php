<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

use srag\Plugins\DigiLit\Interfaces\RequestUsage\xdglRequestUsageFactoryInterface;

/**
 * Class xdglRequestUsageFactory
 *
 * @author: Benjamin Seglias   <bs@studer-raimann.ch>
 */
class xdglRequestUsageFactory implements xdglRequestUsageFactoryInterface
{
    /**
     * @inheritdoc
     * @return \xdglRequestUsage|\ActiveRecord
     */
    public function getInstanceByObjectId($obj_id): \xdglRequestUsage|\ActiveRecord
    {
        $xdglRequestUsage = xdglRequestUsage::where(['obj_id' => $obj_id])->first();
        if (empty($xdglRequestUsage)) {
            return new xdglRequestUsage();
        }
        return $xdglRequestUsage;
    }

    /**
     * @inheritdoc
     */
    public function createRequestUsageFromRequestAndDigiLitObject(xdglRequest $xdglRequest, ilObjDigiLit $ilObjDigiLit): \xdglRequestUsage
    {
        $xdglRequestUsage = new xdglRequestUsage();
        $xdglRequestUsage->setObjId($ilObjDigiLit->getId());
        $xdglRequestUsage->setCrsRefId(ilObjDigiLit::returnParentCrsRefId($ilObjDigiLit->getRefId()));
        $xdglRequestUsage->setRequestId($xdglRequest->getId());
        $xdglRequestUsage->create();
        return $xdglRequestUsage;
    }

    /**
     * @inheritdoc
     * @return mixed[]
     */
    public function getRequestUsagesByRequestId($request_id): array
    {
        $xdglRequestUsagesArray = xdglRequestUsage::where(['request_id' => $request_id])->get();
        return $xdglRequestUsagesArray;
    }

    /**
     * @inheritdoc
     * @return string[]
     */
    public function getAllCoursTitlesWithRequestUsages($request_usages_array): array
    {
        $crs_titles_array = [];
        foreach ($request_usages_array as $key => $data) {
            $crs_obj_id = ilObject2::_lookupObjectId($data->getCrsRefId());
            $crs_titles_array[] = ilObject2::_lookupTitle($crs_obj_id);
        }
        return $crs_titles_array;
    }

    /**
     * @inheritdoc
     */
    public function deleteUsagesAndDigiLitObjectsByRequestId($request_id): void
    {
        global $ilDB;
        $xdglRequestUsageArray = $this->getRequestUsagesByRequestId($request_id);
        foreach ($xdglRequestUsageArray as $key => $data) {
            $ilDB->manipulate("DELETE FROM object_data WHERE obj_id = " . $ilDB->quote($data->getObjId(), 'integer'));
        }
        $ilDB->manipulate(
            "DELETE FROM " . xdglRequest::TABLE_NAME . " WHERE request_id = " . $ilDB->quote(
                $request_id,
                'integer'
            )
        );
    }

    /**
     * @inheritdoc
     */
    public function deleteRequestUsageAndDigiLitByObjId($obj_id): void
    {
        global $ilDB;
        $ilDB->manipulate(
            "DELETE FROM " . xdglRequestUsage::TABLE_NAME . " WHERE obj_id = " . $ilDB->quote(
                $obj_id,
                'integer'
            )
        );
        $ilDB->manipulate("DELETE FROM object_data WHERE obj_id = " . $ilDB->quote($obj_id, 'integer'));
    }

    public function deleteRequestUsageByObjId($obj_id): void
    {
        global $ilDB;
        $ilDB->manipulate(
            "DELETE FROM " . xdglRequestUsage::TABLE_NAME . " WHERE obj_id = " . $ilDB->quote(
                $obj_id,
                'integer'
            )
        );
    }

    /**
     * @inheritdoc
     */
    public function copyRequestUsage(xdglRequestUsage $old_request_usage, $obj_id = null)
    {
        $new_request_usage = clone($old_request_usage);
        $new_request_usage->setObjId($obj_id);
        $new_request_usage->setRequestId($old_request_usage->getRequestId());
        $new_request_usage->setCrsRefId($old_request_usage->getCrsRefId());
        $new_request_usage->create();

        return $new_request_usage;
    }
}
