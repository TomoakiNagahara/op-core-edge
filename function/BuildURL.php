<?php
/** op-core:/function/BuildURL.php
 *
 * @created    2024-06-09
 * @version    1.0
 * @package    op-core
 * @author     Tomoaki Nagahara <tomoaki.nagahara@gmail.com>
 * @copyright  Tomoaki Nagahara All right reserved.
 */

/** Declare strict
 *
 */
declare(strict_types=1);

/** namespace
 *
 */
namespace OP;

/** use
 *
 */

/** Build URL
 *
 * @created    2024-06-09
 * @pram       array      $parsed
 * @return     string     $url
 */
function BuildURL(array $parsed) : string
{
	//	scheme
	$scheme = empty($parsed['scheme']) ? 'http://': $parsed['scheme'].'://';
	//	...
	$host = empty($parsed['host']) ? 'localhost': $parsed['host'];
	$path = empty($parsed['path']) ? '': $parsed['path'];
	//	port
	if($parsed['port']){
		if( is_numeric($parsed['port']) ){
			$port = ':'.$parsed['port'];
		}else{
			$port   = null;
			$scheme = $parsed['port'].'://';
		}
	}else{
		$port = null;
	}
	//	...
	$query = empty($parsed['query']) ? '': '?' . ltrim($parsed['query'], '?');
	//	...
	if( !empty($parsed['user']) or !empty($parsed['pass']) ){
		$auth = ($parsed['user'] ?? '').':'.($parsed['user'] ?? '').'@';
	}else{
		$auth = null;
	}
	//	...
	return "{$scheme}{$auth}{$host}{$port}{$path}{$query}";
}
