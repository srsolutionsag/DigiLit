<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

namespace srag\Plugins\DigiLit\Interfaces\Facade;

use srag\Plugins\DigiLit\Interfaces\RequestUsage\xdglRequestUsageFactoryInterface;

/**
 * Interface ilObjDigiLitFacadeInterface
 *
 * @package srag\Plugins\DigiLit\Interfaces\Facade
 *
 * @author  : Benjamin Seglias   <bs@studer-raimann.ch>
 */
interface ilObjDigiLitFacadeInterface
{
    /**
     * @return xdglRequestUsageFactoryInterface
     */
    public function requestUsageFactory();

}
