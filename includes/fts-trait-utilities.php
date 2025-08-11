<?php
if (!defined('ABSPATH')) exit;

trait FTS_Utilities
{
    /**
     * Generate kode tracking acak
     */
    private function generate_tracking_code()
    {
        $prefix = 'TRK';
        $random = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));
        return $prefix . '-' . $random;
    }

    /**
     * Generate kode tracking acak untuk keberatan
     */
    private function generate_objection_tracking_code()
    {
        $prefix = 'OBJ';
        $random = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));
        return $prefix . '-' . $random;
    }
}
