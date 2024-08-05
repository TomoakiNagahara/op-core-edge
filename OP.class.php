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

	//	...
	use OP_TEMPLATE {
		OP_TEMPLATE::Template insteadof OP_OBJECT;
	}
}

/** OP_OBJECT
 *
 * @created   2022-10-05
 * @version   1.0
 * @package   op-core
 * @author    Tomoaki Nagahara <tomoaki.nagahara@gmail.com>
 * @copyright Tomoaki Nagahara All right reserved.
 */
trait OP_OBJECT
{
	/** Router unit.
	 *
	 * <pre>
	 * 1. Always an already instantiated object used.
	 * OP()->Unit('Router');
	 *
	 * 2. Return normalized the Unit by interface.
	 * OP()->Unit()->Router();
	 * </pre>
	 *
	 * @deprecated 2024-08-07
	 * @created   2022-09-30
	 * @return    UNIT\Router
	 */
	static function Router()
	{
		return Unit('Router');
	}

	/** Template is the closure method.
	 *
	 * <pre>
	 * OP::Template('index.phtml',['foo'=>'bar']);
	 * </pre>
	 *
	 * @created   2022-10-04
	 * @return    mixed
	 */
	static function Template(string $path='', array $args=[])
	{
		//	...
		if( $path ){
			require_once('function/Template.php');
			return Template($path, $args);
		}
	}

	/** Get/Set layout settings.
	 *
	 * <pre>
	 * 1. Stop the execution of the Layout.
	 * OP()->Layout(false);
	 *
	 * 1. Set the name of the Layout to be output.
	 * OP()->Layout('flexbox');
	 *
	 * 1. Returns false if the Layout execution has been stopped.
	 *    If the Layout is execution, the Layout name is returned.
	 * $layout_name = OP()->Layout();
	 * </pre>
	 *
	 * @created   2022-10-04
	 * @return    false|string
	 */
	static function Layout($value=null)
	{
		//	...
		if( $value !== null ){
			require_once('function/Layout.php');
			return Layout($value);
		}

		//	...
		return Unit::Instantiated(__FUNCTION__);
	}

	/** Notice
	 *
	 * @created    2022-10-06
	 * @param      string     $message
	 * @return     \OP\Notice
	 */
	static function Notice($message=null)
	{
		//	...
		static $_notice;

		//	...
		if( $message ){
			return Notice::Set($message);
		}

		//	...
		if(!$_notice ){
			$_notice = new Notice();
		}

		//	...
		return $_notice;
	}

	/** Meta path
	 *
	 * <pre>
	 * // Set meta path.
	 * OP()->MetaPath()->Set('hoge', '/var/www/htdocs/hoge/');
	 *
	 * // Get meta path to full path.
	 * $full_path = OP()->MetaPath('hoge:/foo/bar'); -> /var/www/htdocs/hoge/foo/bar/
	 *
	 * // Get full path to meta path.
	 * $meta_path = OP()->MetaPath('/var/www/htdocs/hoge/foo/bar'); -> hoge:/foo/bar/
	 *
	 * // Get document root path from meta path.
	 * $url_path  = OP()->MetaPath('hoge:/foo/bar?key=value', true); -> /hoge/foo/bar/?key=value
	 * </pre>
	 *
	 * @created    2022-10-16
	 * @param      string     $meta
	 * @param      bool       $url
	 * @throws    \Exception
	 * @return    \OP\MetaPath
	 */
	static function MetaPath(?string $path=null, ?bool $url=null)
	{
		//	...
		static $_MetaPath;

		//	...
		if( $path ){
			$path = trim($path);

			//	Full path to meta path
			if( $path[0] === '/' ){
				//	Full path to URL is not support.
				if( $url ){
					throw new \Exception("Full path to URL is not support. ($path)");
				}
				return MetaPath::Encode($path);
			}

			/*
			//	Meta path to full path
			if( strpos($path, ':/') ){
				//	If URL
				if( $url ){
					return MetaPath::URL($path);
				}
				//	to Full path.
				return MetaPath::Decode($path);
			}
			*/

			//	Decode meta path.
			if( $url ){
				// to URL
				return MetaPath::URL($path);
			}else{
				// to File path.
				return MetaPath::Decode($path);
			}
		}

		//	...
		if(!$_MetaPath ){
			$_MetaPath = new MetaPath();
		}

		//	...
		return $_MetaPath;
	}

	/** Config
	 *
	 * <pre>
	 * // Get config by name. file is "asset:/config/name.php".
	 * $config = OP::Config('name');
	 * // Set config by name.
	 * OP::Config('name', ['key'=>'value']);
	 * </pre>
	 *
	 * @created    2022-11-01
	 * @param      string     $name
	 * @param      array      $config
	 * @return
	 */
	static function Config(?string $name=null, ?array $config=null)
	{
		//	...
		if( $name ){
			if( $config ){
				return Config::Set($name, $config);
			}else{
				return Config::Get($name);
			}
		}else{
			static $_config;
			if(!$_config ){
				$_config = new Config();
			}
			return $_config;
		}
	}

    /** Env
     *
     * @created     2023-04-26
     * @return      Env
     */
    static function Env()
    {
        static $_env;
        if(!$_env ){
            $_env = new Env();
        }
        return $_env;
    }

	/** App
	 *
	 * <pre>
	 * 1. Always an already instantiated object used.
	 * OP()->Unit('App');
	 *
	 * 2. Return normalized the Unit by interface.
	 * OP()->Unit()->App();
	 * </pre>
	 *
	 * @deprecated 2024-08-07
	 * @return \OP\UNIT\App
	 */
	static function & App()
	{
		return self::Unit('App');
	}

	/** WebPack
	 *
	 * <pre>
	 * 1. Always an already instantiated object used.
	 * OP()->Unit('WebPack');
	 *
	 * 2. Return normalized the Unit by interface.
	 * OP()->Unit()->WebPack();
	 * </pre>
	 *
	 * @deprecated 2024-08-07
	 * @return IF_WEBPACK
	 */
	static function & WebPack(?string $file='') : IF_WEBPACK
	{
		//	...
		if( $file ){
			self::Unit('WebPack')->Auto($file);
		}

		//	...
		return self::Unit('WebPack');
	}

	/** Form unit already instantiated return.
	 *
	 * <pre>
	 * 1. Always an already instantiated object used.
	 * OP()->Unit('Form');
	 *
	 * 2. Return normalized the Unit by interface.
	 * OP()->Unit()->Form();
	 * </pre>
	 *
	 * @deprecated 2024-08-07
	 * @created    2024-04-24
	 * @return     IF_FORM
	 */
	static function & Form() : IF_FORM
	{
		//	For CI
		if( Env::isCI() ){
			return null;
		}

		//	Installed check
		if(!Unit::isInstalled('Form') ){
			throw new \Exception("Form unit is not installed.");
		}

		//	...
		return self::Unit('Form');
	}
} // OP_OBJECT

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
	 * @return    IF_UNIT_MAPPER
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

	/** Set / Get meta root path.
	 *
	 * <pre>
	 * OP()->MetaPath()->Set('label', __DIR__)
	 * </pre>
	 *
	 * @deprecated 2024-06-08 OP()->MetaPath()->Set('label', __DIR__)
	 * @created    2022-10-10
	 * @param      string     $meta_label
	 * @return     string     $full_path
	 */
	static function MetaRoot(string $meta_label='', string $full_path='')
	{
		return self::_Function('RootPath', $meta_label, $full_path);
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

/** OP_ENV
 *
 *  Move from Env.
 *
 * @created   2022-10-05
 * @version   1.0
 * @package   op-core
 * @author    Tomoaki Nagahara <tomoaki.nagahara@gmail.com>
 * @copyright Tomoaki Nagahara All right reserved.
 */
trait OP_ENV
{
	/** Return GET/POST method or
	 *
	 * <pre>
	 * OP::Request(){
	 *   return Env::Request();
	 * }
	 * </pre>
	 *
	 * @created    2022-10-28
	 * @param      string     $key
	 * @param      mixed      $default
	 * @return
	 */
	static function Request(?string $key=null, $default=null)
	{
		return Env::Request($key, $default);
	}

	/** Get AppID and Can set AppID only 1st time.
	 *
	 * <pre>
	 * $app_id = OP()->Env()->AppID();
	 * </pre>
	 *
	 * @deprecated 2024-06-08
	 * @created    2022-11-14
	 * @param      string     $app_id
	 * @return     string
	 */
	static function AppID(?string $app_id=null)
	{
		return Env::AppID($app_id);
	}

    /** Get/Set frozen unix time.
     *
	 * <pre>
	 * // Get local unix time
	 * $local_unit_time = OP()->Env()->Time();
	 *
	 * // Get UTC unix time
	 * $utc_unit_time = OP()->Env()->Time(true);
	 *
	 * // Set local unix time
	 * OP()->Env()->Time(false, strtotime('2024-01-01'));
	 * </pre>
     *
     * @deprecated 2024-05-16
     * @created  ????-??-??
     * @moved    2023-03-29  \OP\Env::Time()
     * @param    boolean     $utc
     * @param    string      $time
     * @return   integer     $time
     */
    static function Time(?bool $utc=false, ?string $time=''):int
    {
		return Env::Time($utc, $time);
    }

    /** Get local timezone timestamp.
     *
	 * <pre>
	 * // Local time timestamp
	 * $local_timestamp = OP()->Env()->Timestamp();
	 *
	 * // UTC time timestamp
	 * $utc       = OP()->Env()->Timestamp(true);
	 *
	 * // 1 month ago timestamp
	 * $offset    = OP()->Env()->Timestamp(true, '-1 month');
	 * </pre>
     *
     * @deprecated 2024-05-16
     * @created  2019-09-24
     * @moved    2023-03-29  \OP\Env::Timestamp()
     * @param    boolean     $utc
     * @param    string      $offset
     * @return   string      $timestamp
     */
    static function Timestamp(?bool $utc=false, $offset=null):string
    {
		return Env::Timestamp($utc, $offset);
    }

    /** Get / Set MIME
     *
     * @deprecated  2024-04-08  OP()->Env()->MIME();
     * @created     2023-04-15
     * @param      ?string      $mime
     * @return      string
     */
    static function MIME(?string $mime=null) : string
    {
        return Env::MIME($mime);
    }
} // OP_ENV
