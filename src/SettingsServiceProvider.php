<?php

namespace Plover\Nest\Settings;

use Plover\Nest\Support\ServiceProvider;

/**
 * Settings service provider
 * 
 * @since 1.0.0
 */
class SettingsServiceProvider extends ServiceProvider {
    
	/**
	 * @var array
	 */
	public $singletons = [
		\Plover\Nest\Settings\Settings::class,
	];

	/**
	 * @var string[]
	 */
	public $aliases = [
		'settings' => \Plover\Nest\Settings\Settings::class,
	];

	/**
	 * After current service is registered
	 * 
	 * @return void
	 */
	public function register() {
		// Load default settings config after all services is registered
		$this->nest->registered( function () {
			\Plover\Nest\Config\Facades\Config::addPath(
				__DIR__ . '/../config'
			);
		}, 5 );
	}

	/**
	 * Bootstrap settings rest_api
	 * 
	 * @return void
	 */
	public function boot() {
		if ( \Plover\Nest\Config\Facades\Config::get( 'settings.api.enabled' ) ) {
			// Register REST API for managing settings
			$this->nest->make( \Plover\Nest\Settings\SettingsApi::class );
		}
	}
}
