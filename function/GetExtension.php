<?php
/** op-core:/function/GetExtension.php
 *
 * @created   2020-05-08
 * @package   op-core
 * @version   1.0
 * @author    Tomoaki Nagahara <tomoaki.nagahara@gmail.com>
 * @copyright Tomoaki Nagahara All right reserved.
 */

/** namespace
 *
 */
namespace OP;

/** Get extension.
 *
 * @param  string $file
 * @return string $extension
 */
function GetExtension(string $file):string
{
	/*
	return pathinfo($file, PATHINFO_EXTENSION);
	*/

	//	...
	if( $pos  = strpos($file, '?') ){
		$file = substr($file, 0, $pos);
	}

	//	Tail is slash.
	if( '/' === $file[ strlen($file) - 1 ] ){
		return false;
	}

	/*
	//	...
	if(!$pos = strrpos($file, '.') ){
		return false;
	}

	//	...
	return substr($file, $pos+1);
	*/

	/* @var $match array */
	if(!preg_match('/\.([a-z0-9]{2,5})$/i', $file, $match) ){
		return false;
	}

	//	...
	return $match[1];
}
