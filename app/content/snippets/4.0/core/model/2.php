<?php
class JI_Model extends SENE_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Generates encryption command
     * @param  [type] $val [description]
     * @return [type]      [description]
     */
    protected function __encrypt($val)
    {
        return 'AES_ENCRYPT('.$this->db->esc($val).',"'.$this->db->enckey.'")';
    }

    /**
     * Generates decryption command
     * @param  [type] $key [description]
     * @return [type]      [description]
     */
    protected function __decrypt($key)
    {
        return 'AES_DECRYPT('.$key.',"'.$this->db->enckey.'")';
    }
}
