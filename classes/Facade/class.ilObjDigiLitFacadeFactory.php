<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

use srag\Plugins\DigiLit\Interfaces\Facade\ilObjDigiLitFacadeInterface;

/**
 * Class ilObjDigiLitFacadeFactory
 *
 * @author: Benjamin Seglias   <bs@studer-raimann.ch>
 */
class ilObjDigiLitFacadeFactory implements ilObjDigiLitFacadeInterface
{
    protected \xdglRequestUsageFactory $request_usage_factory;

    /**
     * ilObjDigiLitFacadeFactory constructor.
     */
    public function __construct()
    {
        $this->request_usage_factory = new xdglRequestUsageFactory();
    }

    /**
     * @inheritdoc
     */
    public function requestUsageFactory(): \xdglRequestUsageFactory
    {
        return $this->request_usage_factory;
    }
}
