<?php
namespace Model\Admin;

register_namespace(__NAMESPACE__);
/**
 * Scoped `admin` model for `a_company` table
 *
 * @version 1.0.0
 *
 * @package Model\Admin
 * @since 1.0.0
 */
class A_Company_Model extends \Model\A_Company_Concern
{

    public function __construct()
    {
        parent::__construct();
    }
}
