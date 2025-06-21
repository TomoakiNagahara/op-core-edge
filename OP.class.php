<?php
/** op-core:/OP.class.php
 *
 * @created   2022-09-30
 * @version   1.0
 * @package   op-core
 * @author    Tomoaki Nagahara <tomoaki.nagahara@gmail.com>
 * @copyright Tomoaki Nagahara All right reserved.
 */

/** Declare strict
 *
 */
declare(strict_types=1);

/** namespace
 *
 */
namespace OP;

/** OP
 *
 * @created   2018-04-04
 * @version   1.0
 * @package   op-core
 * @author    Tomoaki Nagahara <tomoaki.nagahara@gmail.com>
 * @copyright Tomoaki Nagahara All right reserved.
 */
class OP implements IF_OP
{
	/** trait.
	 *
	 */
	use OP_CORE, OP_OBJECT, OP_FUNCTION, OP_ENV, OP_CI {
		OP_FUNCTION::__call       insteadof OP_CORE;
		OP_FUNCTION::__callstatic insteadof OP_CORE;
	}

	/** OP_TEMPLATE
	 *
	 *  @created    2024-06-28
	 */
	use OP_TEMPLATE {
		OP_TEMPLATE::Template insteadof OP_OBJECT;
	}
}

/** OP_FUNCTION
 *
 *  Wrapper functions. auto load function/*.php.
 *
 * @created   2022-10-05
 * @version   1.0
 * @package   op-core
 * @author    Tomoaki Nagahara <tomoaki.nagahara@gmail.com>
 * @copyright Tomoaki Nagahara All right reserved.
 */
trait OP_FUNCTION
{
    /** An undefined method was called.
     *
     * @created     2022-11-12
     * @param       string      $method_name
     * @param       array       $args
     * @return      mixed
     */
    function __call($method_name, $args)
    {
        return self::_Function($method_name, ...$args);
    }

	/** An undefined method was called.
	 *
	 * @created   2022-10-11
	 * @param     string $method_name
	 * @param     array  $args
	 */
	static function __callstatic($method_name, $args)
	{
		return self::_Function($method_name, ...$args);
	}

	/** _Function
	 *
	 * @created   2022-10-05
	 * @param     string     $function
	 * @param     variable variable
	 * @return    null|boolean|string|array|object
	 */
	static private function _Function(string $function, ...$args)
	{
		//	...
		if(!function_exists('OP\\'.$function) ){
			$path = __DIR__."/function/{$function}.php";
			if( file_exists( $path) ){
				require_once($path);
			}else{
				Notice("This function is not implemented. ($function)");
				return;
			}
		}

		//	...
		$function = 'OP\\'.$function;

		//	...
		return $function( ...$args );
	}

	/** Encode to html entities.
	 *
	 * @created    2022-11-12
	 * @param      mixed      $value
	 * @return     mixed
	 */
	static function Encode($value)
	{
		return self::_Function(__FUNCTION__, $value);
	}

	/** Decode from html entities.
	 *
	 * @created    2022-11-12
	 * @param      mixed      $value
	 * @return     mixed
	 */
	static function Decode($value)
	{
		return self::_Function(__FUNCTION__, $value);
	}

	/** Return already instantiated unit object. (Singleton)
	 *
	 * This method that I thought of seems to be called the singleton pattern in the world.
	 *
	 * <pre>
	 * OP()->Unit()->UnitName()->MethodName();
	 * </pre>
	 *
	 * @created   2022-10-07
	 * @param     string     $name
	 * @return    OP_UNIT_MAPPER
	 */
	static function & Unit(string $name='')
	{
		/*
		return Unit($unit_name);
		*/

		/*
		//	...
		static $_unit;

		//	...
		if( empty($_unit[$name]) ){
			$_unit[$name] = Unit::Instantiate($name);
		}

		//	...
		return $_unit[$name];
		*/

		//	...
		if( $name ){
			return Unit::Instantiated($name);
		}

		//	...
		static $_unit;
		//	...
		if(!$_unit ){
			$_unit = new Unit();
		}
		//	...
		return $_unit;
	}

	/** Parse URL
	 *
	 * @created    2022-10-23
	 * @param      string     $string
	 * @return     array
	 */
	static function ParseURL(string $url)
	{
		return include(__DIR__.'/include/ParseURL.php');
	}
} // OP_FUNCTION
