<?php
/*
 +--------------------------------------------------------------------+
 | Copyright CiviCRM LLC. All rights reserved.                        |
 |                                                                    |
 | This work is published under the GNU AGPLv3 license with some      |
 | permitted exceptions and without any warranty. For full license    |
 | and copyright information, see https://civicrm.org/licensing       |
 +--------------------------------------------------------------------+
 */

/**
 *
 * @package CRM
 * @copyright CiviCRM LLC https://civicrm.org/licensing
 */

/**
 * This class generates form components for Error Handling and Debugging.
 */
class CRM_Admin_Form_Setting_Debugging extends CRM_Admin_Form_Generic {

  public function preProcess(): void {
    parent::preProcess();
    $this->sections = [
      'checks' => [
        'title' => ts('System Checks'),
        'icon' => 'fa-bolt',
        'weight' => 10,
      ],
      'asset_loading' => [
        'title' => ts('Asset Loading'),
        'icon' => 'fa-file-zipper',
        'weight' => 30,
      ],
      'debugging' => [
        'title' => ts('Debugging'),
        'icon' => 'fa-gauge',
        'weight' => 20,
      ],
    ];
  }

}
