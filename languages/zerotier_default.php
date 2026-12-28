<?php

$dictionary = array(
	'ZEROTIER_SETTINGS' => 'Settings',
	'ZEROTIER_NETWORK_KEY' => 'Network key',
	'ZEROTIER_ACTIONS' => 'Actions',
	'ZEROTIER_JOIN' => 'Join Network',
	'ZEROTIER_LEAVE' => 'Leave Network',
	'ZEROTIER_INSTALL' => 'Install Zerotier App',
	'ZEROTIER_RESET_IDENTITY' => 'Reset Zerotier Identity',
	'ZEROTIER_STATUS' => 'Zerotier status',
	'ZEROTIER_NETWORK_STATUS' => 'Network status',
	'ZEROTIER_CONFIRM' => 'Please confirm.',
	'ZEROTIER_MSG_IDENTITY_RESET' => 'Identity reseted',
	'ZEROTIER_MSG_JOINING' => 'Trying to join...',
	'ZEROTIER_MSG_LEAVING' => 'Leaving...',
	'ZEROTIER_MSG_INSTALLING' => 'Installing... Please wait it to be working in Zerotier status window.',
	'ZEROTIER_NOT_INSTALLED' => 'Not installed yet :(',
	'ZEROTIER_SYSTEM_TIME' => 'System time:',
	'ZEROTIER_LOG_RESET_IDENTITY' => 'Resetting identity',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
