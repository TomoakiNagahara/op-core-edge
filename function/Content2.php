<?php
/** op-core:/function/Content2.php
 *
 * @created   2024-09-08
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

/** Content
 *
 */
function Content2()
{
	//	...
	static $_content;

	//	...
	if( $_content ){
		echo $_content;
		$_content = '';
		return;
	}

	//	Execute the end-point.
	try{
		//	Get End-Point.
		if(!$endpoint = OP()->Unit()->Router()->EndPoint() ){
			return;
		}

		//	OB is start.
		ob_start();

		//	Save original directory.
		$_original_directory = getcwd();

		//	Change to the end-point directory.
		chdir( dirname($endpoint) );

		//	Execute the end-point.
		require_once($endpoint);

		//	Recovery original directory.
		chdir($_original_directory);

		//	Get and store content, And finished OB.
		$_content = ob_get_clean();

	}catch( \Throwable $e ){
		OP()->Notice($e);
	};

	//	Execute the Layout.
	try{
		//	...
		if( Env::MIME() === 'text/html' ){
			//	Do Layout.
			OP()->Unit('Layout')->Auto();
		}else{
			//	Do no Layout.
			self::Content();
		}
	}catch( \Throwable $e ){
		OP()->Notice($e);
	};
}
