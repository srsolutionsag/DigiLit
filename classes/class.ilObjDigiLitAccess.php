<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

/**
 * Access/Condition checking for DigiLit object
 *
 * Please do not create instances of large application classes (like ilObjDigiLit)
 * Write small methods within this class to determine the status.
 *
 * @author        Fabian Schmid <fs@studer-raimann.ch>
 * @author        Martin Studer <ms@studer-raimann.ch>
 * @author        Gabriel Comte <gc@studer-raimann.ch>
 *
 * @version       1.0.00
 */
class ilObjDigiLitAccess extends ilObjectPluginAccess
{
    public const TXT_PERMISSION_DENIED = 'permission_denied';
    /**
     * @var array
     */
    protected static $cache = [];

    /**
     * @param string $a_cmd
     * @param string $a_permission
     * @param int    $a_ref_id
     * @param int    $a_obj_id
     * @param string $a_user_id
     *
     * @return bool
     */
    public function _checkAccess(string $cmd, string $permission, int $ref_id, int $obj_id, ?int $user_id = null): bool
    {
        // TODO check if this is needed, the old implementation return always true
        return true;
    }

    protected static function redirectNonAccess(): void
    {
        global $DIC;
        $main_tpl = $DIC->ui()->mainTemplate();
        $main_tpl->setOnScreenMessage(
            'failure',
            ilDigiLitPlugin::getInstance()->txt(self::TXT_PERMISSION_DENIED),
            true
        );
        $DIC->ctrl()->redirectByClass(ilRepositoryGUI::class);
    }

    public static function hasAccessToDownload(int $digi_lit_ref_id): bool
    {
        global $ilUser;

        $crs_ref_id = ilObjDigiLit::returnParentCrsRefId($digi_lit_ref_id);
        $p = ilCourseParticipants::getInstanceByObjId(ilObject2::_lookupObjectId($crs_ref_id));
        $a_usr_id = $ilUser->getId();

        $is_member = ($p->isAdmin($a_usr_id) || $p->isTutor($a_usr_id) || $p->isMember($a_usr_id));

        $checkAccess = (new self())->_checkAccess(
            'read',
            'read',
            $digi_lit_ref_id,
            ilObject2::_lookupObjectId($digi_lit_ref_id)
        );

        $not_anonymous = $ilUser->getId() !== ANONYMOUS_USER_ID;

        return $is_member && $checkAccess && $not_anonymous;
    }


    public static function isGlobalAdmin(bool $redirect = false): bool
    {
        global $DIC;
        $assigned = $DIC->rbac()->review()->isAssigned(
            $DIC->user()->getId(),
            2
        );

        if (!$assigned && $redirect) {
            self::redirectNonAccess();
        }

        return $assigned;
    }


    public static function showAllLibraries(): bool
    {
        if (!xdglConfig::getConfigValue(xdglConfig::F_USE_LIBRARIES)) {
            return true;
        }
        if (self::isAdmin()) {
            return true;
        }

        if (self::isGlobalAdmin()) {
            return true;
        }
        return !xdglConfig::getConfigValue(xdglConfig::F_OWN_LIBRARY_ONLY);
    }

 
    public static function isAdmin(bool $redirect = false): bool
    {
        global $DIC;
        $configValue = xdglConfig::getConfigValue(xdglConfig::F_ROLES_ADMIN);
        $configValue = is_array($configValue) ? $configValue : [];
        foreach ($configValue as $role_id) {
            if ($DIC->rbac()->review()->isAssigned(
                $DIC->user()->getId(),
                $role_id
            )) {
                return true;
            }
        }
        if (self::isGlobalAdmin()) {
            return true;
        }
        if ($redirect) {
            self::redirectNonAccess();
        }

        return false;
    }

    public static function isManager(bool $redirect = false): bool
    {
        global $DIC;
        if (ilDigiLitPlugin::getInstance()->isActive()) {
            foreach (xdglConfig::getConfigValue(xdglConfig::F_ROLES_MANAGER) as $role_id) {
                if ($DIC->rbac()->review()->isAssigned(
                    $DIC->user()->getId(),
                    $role_id
                )) {
                    return true;
                }
            }
            if (self::isAdmin()) {
                return true;
            }

            if (self::isGlobalAdmin()) {
                return true;
            }
        }

        if ($redirect) {
            self::redirectNonAccess();
        }

        return false;
    }
    
    public static function checkOnline(int $a_id): bool
    {
        return true;
    }
    
    public static function hasAccessToMainGUI(bool $redirect = false): bool
    {
        if (self::isAdmin()) {
            return true;
        }

        if (self::isManager()) {
            return true;
        }

        if ($redirect) {
            self::redirectNonAccess();
        }

        return false;
    }
}
