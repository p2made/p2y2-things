<?php
/**
 * P2SimpleDatatablesAsset.php
 *
 * Yii2 asset for Simple Datatables
 * https: https://github.com/fiduswriter/simple-datatables/
 * Docs: https://fiduswriter.github.io/simple-datatables/documentation/
 * Demos: https://fiduswriter.github.io/simple-datatables/demos/
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2025
 * @link https://github.com/p2made
 * @license MIT
 *
 * @package p2made/p2y2-things
 * @class \p2m\assets\P2SimpleDatatablesAsset
 */

/**
 * Load this asset with...
 * p2m\assets\P2SimpleDatatablesAsset::register($this);
 *
 * or specify as a dependency with...
 *      'p2m\assets\P2SimpleDatatablesAsset',
 */

namespace p2m\assets;

use yii\web\AssetBundle;

class P2SimpleDatatablesAsset extends AssetBundle
{
	public $sourcePath = null;

	public $baseUrl = 'https://cdn.jsdelivr.net/npm/simple-datatables@10.4.0/dist';

	public $css = [
		'style.min.css',
	];

	public $js = [
		'umd/simple-datatables.min.js',
	];

	public $depends = [
		'p2m\assets\P2CoreAsset',
	];
}
