<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

/**
 * Class xdglConfig
 *
 * @author  Fabian Schmid <fs@studer-raimann.ch>
 * @version 1.0.00
 */
class xdglConfig extends ActiveRecord implements xdglConfigRepository
{
    /**
     * @var array
     */
    protected static $cache = [];
    /**
     * @var array
     */
    protected static $cache_loaded = [];
    /**
     * @var bool
     */
    protected bool $ar_safe_read = false;

    /**
     * @return string
     */
    public function getConnectorContainerName(): string
    {
        return self::TABLE_NAME;
    }

    /**
     * @return string
     * @deprecated
     */
    public static function returnDbTableName(): string
    {
        return self::TABLE_NAME;
    }

    /**
     * @return bool
     */
    public static function isConfigUpToDate(): bool
    {
        return self::getConfigValue(self::F_CONFIG_VERSION) == self::CONFIG_VERSION;
    }

    /**
     * @deprecated
     */
    public static function hasValidRegex(): bool
    {
        static $return;
        if (isset($return)) {
            return $return;
        }
        if (!self::getConfigValue(self::F_USE_REGEX)) {
            return $return = false;
        }

        return $return = self::isRegexValid(self::getConfigValue(self::F_REGEX));
    }

    /**
     * @deprecated
     * @return mixed
     */
    public static function getConfigValue(string $name)
    {
        if (!(self::$cache_loaded[$name] ?? false)) {
            $obj = new self($name);
            try {
                self::$cache[$name] = json_decode($obj->getValue(), null, 512, JSON_THROW_ON_ERROR);
                self::$cache_loaded[$name] = true;
            } catch (Throwable) {
                self::$cache[$name] = null;
            }
        }

        return self::$cache[$name];
    }

    /**
     * @deprecated
     * @param mixed $value
     */
    public static function setConfigValue(string $name, $value): void
    {
        $obj = new self($name);
        $obj->setValue(json_encode($value, JSON_THROW_ON_ERROR));

        if (self::where(['name' => $name])->hasSets()) {
            $obj->update();
        } else {
            $obj->create();
        }
    }

    /**
     * @var string
     *
     * @db_has_field        true
     * @db_is_unique        true
     * @db_is_primary       true
     * @db_is_notnull       true
     * @db_fieldtype        text
     * @db_length           250
     */
    protected $name;
    /**
     * @var string
     *
     * @db_has_field        true
     * @db_fieldtype        text
     * @db_length           4000
     */
    protected $value;

    /**
     * @param string $regex
     *
     * @return bool
     */
    public static function isRegexValid($regex): bool
    {
        return (bool) preg_match("/^\/.+\/[a-z]*$/i", $regex);
    }

    /**
     * @param string $name
     */
    public function setName($name): void
    {
        $this->name = $name;
    }

    /**
     * @return string
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * @param string $value
     */
    public function setValue($value): void
    {
        $this->value = $value;
    }

    /**
     * @return string
     */
    public function getValue()
    {
        return $this->value;
    }
}
