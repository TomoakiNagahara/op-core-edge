<?php
/** op-core:/ci/QQL.php
 *
 * @created    2024-07-12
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

//	...
if(!Unit::isInstalled('QQL') ){
	return;
}

//	...
foreach( glob(__DIR__.'/qql/*.php') as $path ){
	require_once($path);
}
