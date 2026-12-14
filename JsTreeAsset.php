<?php 
/**
 * Publishes all JsTree Assets, more Informations on https://www.jstree.com/
 * @link http://www.studio255.de/
 * @author studio255
 * @since 1.0
 * @see http://jstree.com
 */

namespace studio255\jstree;
use Yii;
use yii\web\AssetBundle;


class JsTreeAsset extends AssetBundle
{
    
    public $sourcePath = '@bower/jstree/dist';
    
    public $js = [
        'jstree.min.js',
    ];
    public $css = [
        'themes/default/style.min.css',
    ];
    public function init()
    {
        // composer.json requires bower-asset/jstree. Older installations
        // still have vakata/jstree; use it when the bower copy is missing.
        if (!is_dir(\Yii::getAlias($this->sourcePath, false) ?: '')
            && is_dir(\Yii::getAlias('@vendor/vakata/jstree/dist')))
            $this->sourcePath = '@vendor/vakata/jstree/dist';
        parent::init();
    }

    public $depends = [
        'yii\web\JqueryAsset',
        'studio255\jstree\JsTreeBridgeAsset'
    ];
}