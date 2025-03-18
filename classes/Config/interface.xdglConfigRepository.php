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
interface xdglConfigRepository
{
    public const TABLE_NAME = 'xdgl_config';
    public const CONFIG_VERSION = 2;
    public const F_ROLES_ADMIN = 'permission';
    public const F_ROLES_MANAGER = 'permission_manager';
    public const F_MAIL_NEW_REQUEST = 'mail_new_request';
    public const F_MAIL_REJECTED = 'mail_rejected';
    public const F_MAIL_UPLOADED = 'mail_uploaded';
    public const F_MAIL_MOVED = 'mail_moved';
    public const F_MAIL = 'mail';
    public const F_CONFIG_VERSION = 'config_version';
    public const F_MAX_DIGILITS = 'max_digilits';
    public const F_EULA_TEXT = 'eula_text';
    public const F_USE_LIBRARIES = 'use_libraries';
    public const F_USE_SEARCH = 'use_search';
    public const F_OWN_LIBRARY_ONLY = 'own_library_only';
    public const F_USE_REGEX = 'use_regex';
    public const F_MAX_REQ_TEXT = 'max_requests_text';
    public const F_REGEX = 'regex';

    public static function isConfigUpToDate(): bool;

    public static function hasValidRegex(): bool;

    /**
     * @return mixed
     */
    public static function getConfigValue(string $name);

    /**
     * @param mixed $value
     */
    public static function setConfigValue(string $name, $value);

    public static function isRegexValid(string $regex): bool;

}
