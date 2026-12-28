<?php

$dictionary = array(
	'ZEROTIER_SETTINGS' => 'Налаштування',
	'ZEROTIER_NETWORK_KEY' => 'Ключ мережі',
	'ZEROTIER_ACTIONS' => 'Дії',
	'ZEROTIER_JOIN' => 'Приєднатися до мережі',
	'ZEROTIER_LEAVE' => 'Покинути мережу',
	'ZEROTIER_INSTALL' => 'Встановити Zerotier',
	'ZEROTIER_RESET_IDENTITY' => 'Скинути ідентифікатор Zerotier',
	'ZEROTIER_STATUS' => 'Статус Zerotier',
	'ZEROTIER_NETWORK_STATUS' => 'Статус мережі',
	'ZEROTIER_CONFIRM' => 'Підтвердіть дію.',
	'ZEROTIER_MSG_IDENTITY_RESET' => 'Ідентифікатор скинуто',
	'ZEROTIER_MSG_JOINING' => 'Спроба приєднання…',
	'ZEROTIER_MSG_LEAVING' => 'Вихід із мережі…',
	'ZEROTIER_MSG_INSTALLING' => 'Встановлення… Дочекайтеся появи статусу Zerotier у вікні праворуч.',
	'ZEROTIER_NOT_INSTALLED' => 'Ще не встановлено :(',
	'ZEROTIER_SYSTEM_TIME' => 'Системний час:',
	'ZEROTIER_LOG_RESET_IDENTITY' => 'Скидання ідентифікатора',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
