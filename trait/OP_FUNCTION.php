<?php
/**	op-core:/trait/OP_FUNCTION.php
 *
 * @created    2025-06-22
 * @version    1.0
 * @package    op-core
 * @author     Tomoaki Nagahara
 * @copyright  Tomoaki Nagahara All right reserved.
 */

/**	namespace
 *
 */
namespace OP;

/**	OP_FUNCTION
 *
 * Wrapper functions. auto load function/*.php.
 *
 * @created   2022-10-05
 * @version   1.0
 * @package   op-core
 * @author    Tomoaki Nagahara
 * @copyright Tomoaki Nagahara All right reserved.
 */
trait OP_FUNCTION
{
	/**	An undefined method was called.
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

	/**	An undefined method was called.
	 *
	 * @created   2022-10-11
	 * @param     string $method_name
	 * @param     array  $args
	 */
	static function __callstatic($method_name, $args)
	{
		return self::_Function($method_name, ...$args);
	}

	/**	_Function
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
			$path = _ROOT_CORE_."/function/{$function}.php";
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

	/**	Encode to html entities.
	 *
	 * @created    2022-11-12
	 * @param      mixed      $value
	 * @return     mixed
	 */
	static function Encode($value)
	{
		return self::_Function(__FUNCTION__, $value);
	}

	/**	Decode from html entities.
	 *
	 * @created    2022-11-12
	 * @param      mixed      $value
	 * @return     mixed
	 */
	static function Decode($value)
	{
		return self::_Function(__FUNCTION__, $value);
	}

	/**	Return already instantiated unit object. (Singleton)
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

	/**	Parse URL
	 *
	 * @created    2022-10-23
	 * @param      string     $string
	 * @return     array
	 */
	static function ParseURL(string $url)
	{
		return include(_ROOT_CORE_.'/include/ParseURL.php');
	}
}
