<?php

$dictionary = array(
	'ZEROTIER_SETTINGS' => 'Настройки',
	'ZEROTIER_NETWORK_KEY' => 'Ключ сети',
	'ZEROTIER_ACTIONS' => 'Действия',
	'ZEROTIER_JOIN' => 'Подключиться к сети',
	'ZEROTIER_LEAVE' => 'Покинуть сеть',
	'ZEROTIER_INSTALL' => 'Установить Zerotier',
	'ZEROTIER_RESET_IDENTITY' => 'Сбросить идентификатор Zerotier',
	'ZEROTIER_STATUS' => 'Статус Zerotier',
	'ZEROTIER_NETWORK_STATUS' => 'Статус сети',
	'ZEROTIER_CONFIRM' => 'Подтвердите действие.',
	'ZEROTIER_MSG_IDENTITY_RESET' => 'Идентификатор сброшен',
	'ZEROTIER_MSG_JOINING' => 'Попытка подключения…',
	'ZEROTIER_MSG_LEAVING' => 'Выход из сети…',
	'ZEROTIER_MSG_INSTALLING' => 'Установка… Дождитесь появления статуса Zerotier в окне справа.',
	'ZEROTIER_NOT_INSTALLED' => 'Пока не установлен :(',
	'ZEROTIER_SYSTEM_TIME' => 'Системное время:',
	'ZEROTIER_LOG_RESET_IDENTITY' => 'Сброс идентификатора',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
