<?php
/**
 * Compares a value against a condition. Pure logic, no WordPress output.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Zakiadworks_Display_Rules_Evaluator {

	/**
	 * @param mixed  $actual   Value read from the page (string, number or array of strings).
	 * @param string $operator One of: empty, not_empty, equal, not_equal, contains, not_contains,
	 *                         less, greater, between, in_list.
	 * @param string $expected First comparison value.
	 * @param string $expected2 Second comparison value (only for "between").
	 * @param string $type     text, number or date.
	 */
	public static function matches( $actual, $operator, $expected = '', $expected2 = '', $type = 'text' ) {
		$values = self::to_list( $actual );

		switch ( $operator ) {
			case 'empty':
				return 0 === count( $values );

			case 'not_empty':
				return count( $values ) > 0;

			case 'not_equal':
				return ! self::any( $values, 'equal', $expected, $expected2, $type );

			case 'not_contains':
				return ! self::any( $values, 'contains', $expected, $expected2, $type );

			case 'equal':
			case 'contains':
			case 'less':
			case 'greater':
			case 'between':
			case 'in_list':
				return self::any( $values, $operator, $expected, $expected2, $type );
		}

		return false;
	}

	private static function any( array $values, $operator, $expected, $expected2, $type ) {
		foreach ( $values as $value ) {
			if ( self::compare_one( $value, $operator, $expected, $expected2, $type ) ) {
				return true;
			}
		}
		return false;
	}

	private static function compare_one( $value, $operator, $expected, $expected2, $type ) {
		if ( 'contains' === $operator ) {
			return '' !== (string) $expected && false !== mb_stripos( $value, (string) $expected );
		}

		if ( 'in_list' === $operator ) {
			$list = array_filter( array_map( 'trim', explode( ',', (string) $expected ) ), 'strlen' );
			foreach ( $list as $item ) {
				if ( 0 === strcasecmp( $item, $value ) ) {
					return true;
				}
			}
			return false;
		}

		$a = self::normalize( $value, $type );
		$b = self::normalize( $expected, $type );

		if ( null === $a || null === $b ) {
			return false;
		}

		switch ( $operator ) {
			case 'equal':
				return 'text' === $type ? 0 === strcasecmp( $a, $b ) : $a == $b; // phpcs:ignore Universal.Operators.StrictComparisons
			case 'less':
				return $a < $b;
			case 'greater':
				return $a > $b;
			case 'between':
				$c = self::normalize( $expected2, $type );
				return null !== $c && $a >= $b && $a <= $c;
		}

		return false;
	}

	/**
	 * @return string|float|int|null Null when the value cannot be read as the requested type.
	 */
	private static function normalize( $value, $type ) {
		$value = trim( (string) $value );

		if ( 'number' === $type ) {
			return is_numeric( $value ) ? (float) $value : null;
		}

		if ( 'date' === $type ) {
			if ( '' === $value ) {
				return null;
			}
			if ( ctype_digit( $value ) && strlen( $value ) >= 9 ) {
				return (int) $value;
			}
			$time = strtotime( $value, current_time( 'timestamp' ) ); // phpcs:ignore WordPress.DateTime.CurrentTimeTimestamp
			return false === $time ? null : $time;
		}

		return $value;
	}

	/**
	 * Turns any value into a flat list of non-empty strings.
	 */
	private static function to_list( $actual ) {
		if ( is_array( $actual ) ) {
			$flat = array();
			array_walk_recursive(
				$actual,
				static function ( $item ) use ( &$flat ) {
					if ( is_scalar( $item ) ) {
						$flat[] = $item;
					}
				}
			);
			$actual = $flat;
		} elseif ( is_scalar( $actual ) ) {
			$actual = array( $actual );
		} else {
			$actual = array();
		}

		$list = array();
		foreach ( $actual as $item ) {
			$item = trim( wp_strip_all_tags( (string) $item ) );
			if ( '' !== $item ) {
				$list[] = $item;
			}
		}
		return $list;
	}
}
