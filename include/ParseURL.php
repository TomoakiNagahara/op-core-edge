<?php
/** op-core:/include/ParseURL.php
 *
 * @created   2022-12-30
 * @version   1.0
 * @package   op-core
 * @author    Tomoaki Nagahara <tomoaki.nagahara@gmail.com>
 * @copyright Tomoaki Nagahara All right reserved.
 */

//	...
declare(strict_types=1);

//	...
namespace OP;

//	Determines the order of the array keys.
foreach(['scheme','host','port','path','dir','file','ext','query'] as $key){
	$parsed[$key] = null;
}

/* @var $url string */

//	...
if( empty($url) ){
	return $parsed;
}

//	Check domain name
if( strpos($url, '://') ){
	//	Had scheme
}else if( strpos($url, '//') === 0 ){
	//	Scheme less
}else if( strpos($url, '/') === 0 ){
	//	Empty domain name
}else{
	//	Add scheme less
	$url = '//'.$url;
}

//	PHP parse_url function.
if( $temp   = parse_url($url) ){
	$parsed = array_merge($parsed, $temp);
}

//	...
if( $parsed['query'] ){
	$parsed['query'] = '?' . ltrim($parsed['query'], '?');
}

//	...
$path = $parsed['path'] ?? '';

//	...
if( $parsed['query'] ){
	$parsed['query'] = '?' . ltrim($parsed['query'], '?');
}

//	...
$len = $path ? strlen($path): 0;

//	...
if( $len and $path[$len-1] !== '/' ){
	//	...
	$parsed['path'] = str_replace('//', '/', $parsed['path']);

	//	...
	$parsed['path'] = str_replace('//', '/', $parsed['path']);

	//	...
	$dir  =  dirname($parsed['path']);
	$file = basename($parsed['path']);
	$ext  = null;

	//	...
	if( $pos = strrpos($file, '.') ){
		//	is file.
		$dir = rtrim($dir, '/').'/';
		$ext = substr( $file, $pos+1 );
	}else{
		//	is not file.
		$dir = null;
		$file= null;
	}

	//	...
	$parsed['dir']  = $dir;
	$parsed['file'] = $file;
	$parsed['ext']  = $ext;
}

//	...
return $parsed;
