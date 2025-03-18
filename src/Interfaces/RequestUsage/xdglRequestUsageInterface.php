<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

namespace srag\Plugins\DigiLit\Interfaces\RequestUsage;

/**
 * Interface xdglRequestUsageInterface
 *
 * @package srag\Plugins\DigiLit\Interfaces\RequestUsage
 *
 * @author  : Benjamin Seglias   <bs@studer-raimann.ch>
 */
interface xdglRequestUsageInterface
{
    public const TABLE_NAME = 'xdgl_request_usage';

    /**
     * @return int
     */
    public function getId();

    /**
     * @param int $id
     */
    public function setId($id);

    /**
     * @return int
     */
    public function getRequestId();

    /**
     * @param int $request_id
     */
    public function setRequestId($request_id);

    /**
     * @return string
     */
    public function getCrsRefId();

    /**
     * @param string $crs_ref_id
     */
    public function setCrsRefId($crs_ref_id);

    /**
     * @return int
     */
    public function getObjId();

    /**
     * @param int $obj_id
     */
    public function setObjId($obj_id);
}
