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

	/**	OP_ONEPIECE
	 *
	 * Connected to op-core-8:/OP.class.php
	 *
	 * @created    2025-06-22
	 */
	use OP_ONEPIECE;

	/**	OP_DEPRECATE
	 *
	 * @created    2025-07-14
	 */
	use OP_DEPRECATE;

	/**	This constant is copy from Env.
	 *
	 * @var string
	 */
	const _ADMIN_IP_	 = _OP_DEVELOPER_IP_;
	const _ADMIN_MAIL_	 = _OP_DEVELOPER_MAIL_;
	const _ADMIN_FROM_	 = 'mail-from';
}
