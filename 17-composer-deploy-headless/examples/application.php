<?php
/**
 * Lesson 17 — Configuración compartida estilo Bedrock (config/application.php).
 *
 * Lee el .env con phpdotenv, define las constantes de WP a partir del entorno,
 * mueve wp-content a web/app y endurece producción.
 *
 * @package Acme\WpSite
 */

declare( strict_types=1 );

use Dotenv\Dotenv;

$root_dir = dirname( __DIR__ );

/*
 * Carga del .env. En producción las variables pueden venir del entorno real
 * (variables de sistema / secret manager), por eso el archivo es opcional.
 */
if ( file_exists( $root_dir . '/.env' ) ) {
	$dotenv = Dotenv::createImmutable( $root_dir );
	$dotenv->load();
	$dotenv->required( array( 'WP_HOME', 'WP_SITEURL', 'DB_NAME', 'DB_USER' ) );
}

define( 'WP_ENV', $_ENV['WP_ENV'] ?? 'production' );

// URLs.
define( 'WP_HOME', $_ENV['WP_HOME'] );
define( 'WP_SITEURL', $_ENV['WP_SITEURL'] );

// Base de datos.
define( 'DB_NAME', $_ENV['DB_NAME'] );
define( 'DB_USER', $_ENV['DB_USER'] );
define( 'DB_PASSWORD', $_ENV['DB_PASSWORD'] ?? '' );
define( 'DB_HOST', $_ENV['DB_HOST'] ?? 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

$table_prefix = $_ENV['DB_PREFIX'] ?? 'wp_'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited

// wp-content renombrado y movido bajo el webroot, fuera del core.
define( 'CONTENT_DIR', '/app' );
define( 'WP_CONTENT_DIR', $root_dir . '/web/app' );
define( 'WP_CONTENT_URL', WP_HOME . CONTENT_DIR );

// Salts (cada uno desde el .env).
foreach ( array(
	'AUTH_KEY',
	'SECURE_AUTH_KEY',
	'LOGGED_IN_KEY',
	'NONCE_KEY',
	'AUTH_SALT',
	'SECURE_AUTH_SALT',
	'LOGGED_IN_SALT',
	'NONCE_SALT',
) as $salt ) {
	if ( isset( $_ENV[ $salt ] ) ) {
		define( $salt, $_ENV[ $salt ] );
	}
}

// Endurecimiento por entorno: no editar/instalar en producción.
if ( 'production' === WP_ENV ) {
	define( 'DISALLOW_FILE_EDIT', true );
	define( 'DISALLOW_FILE_MODS', true );
	define( 'WP_DEBUG', false );
	define( 'WP_DEBUG_DISPLAY', false );
} else {
	define( 'WP_DEBUG', true );
	define( 'WP_DEBUG_LOG', true );
	define( 'WP_DEBUG_DISPLAY', false );
	define( 'SCRIPT_DEBUG', true );
}

// Define ABSPATH apuntando al core dentro de web/wp.
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', $root_dir . '/web/wp/' );
}
