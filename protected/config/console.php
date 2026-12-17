<?php

// This is the configuration for yiic console application.
// Any writable CConsoleApplication properties can be configured here.

// Reuse the web application's database connection and parameters so that
// console commands (e.g. "yiic accuratejournal import") write to the same
// MySQL database as the website.
$mainConfig = require(dirname(__FILE__) . DIRECTORY_SEPARATOR . 'main.php');

return array(
	'basePath'=>dirname(__FILE__).DIRECTORY_SEPARATOR.'..',
	'name'=>'My Console Application',
	'timezone' => 'Asia/Jakarta',

	// preloading 'log' component
	'preload'=>array('log'),

	'import' => array(
		'application.models.*',
		'application.models.base.*',
		'application.components.*',
		'application.modules.accurate.components.*',
		'application.modules.accurate.models.*',
	),

	// application components
	'components'=>array(
		'db' => $mainConfig['components']['db'],
		'log'=>array(
			'class'=>'CLogRouter',
			'routes'=>array(
				array(
					'class'=>'CFileLogRoute',
					'levels'=>'error, warning',
				),
			),
		),
	),

	'params' => $mainConfig['params'],
);
