<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Contracts;

/**
 * Contrat de tout service qui s'accroche au cycle de vie WordPress.
 *
 * Theme dépend de cette abstraction, pas des classes concrètes
 * (01-poo-solid.md du kit).
 */
interface Hookable {
	public function register(): void;
}
