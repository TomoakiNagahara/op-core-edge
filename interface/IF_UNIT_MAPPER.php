<?php
/** op-core:/interface/IF_UNIT_MAPPER.php
 *
 * @created    2024-06-08
 * @version    1.0
 * @package    op-core
 * @author     Tomoaki Nagahara <tomoaki.nagahara@gmail.com>
 * @copyright  Tomoaki Nagahara All right reserved.
 */

/** namespace
 *
 */
namespace OP;

/** OP_UNIT_MAPPER
 *
 * @created    2024-06-08
 * @version    1.0
 * @package    op-core
 * @author     Tomoaki Nagahara <tomoaki.nagahara@gmail.com>
 * @copyright  Tomoaki Nagahara All right reserved.
 */
interface IF_UNIT_MAPPER
{
	/** App
	 *
	 * @created    2024-06-08
	 * @return     IF_APP
	 */
	static function & App() : IF_APP;

	/** Api
	 *
	 * @created    2024-06-30
	 * @return     IF_API
	 */
	static function & Api() : IF_API;

	/** Router
	 *
	 * @created    2024-06-08
	 * @return     IF_ROUTER
	 */
	static function & Router() : IF_ROUTER;

	/** Layout
	 *
	 * @created    2024-06-08
	 * @return     IF_LAYOUT
	 */
	static function & Layout() : IF_LAYOUT;

	/** WebPack
	 *
	 * @created    2024-06-08
	 * @return     IF_WEBPACK
	 */
	static function & WebPack() : IF_WEBPACK;

	/** Form
	 *
	 * @created    2024-06-08
	 * @return     IF_FORM
	 */
	static function & Form() : IF_FORM;

	/** Validate
	 *
	 * @created    2024-06-08
	 * @return     IF_VALIDATE
	 */
	static function & Validate() : IF_VALIDATE;

	/** Database
	 *
	 * @created    2024-06-08
	 * @return     IF_DATABASE
	 */
	static function & Database() : IF_DATABASE;

	/** ORM
	 *
	 * @created    2024-06-08
	 * @return     IF_ORM
	 */
	static function & ORM() : IF_ORM;

	/** QQL
	 *
	 * @created    2024-07-13
	 * @return     IF_QQL
	 */
	static function & QQL() : IF_QQL;
}
