<?php
/* @var $settingsUrl string */
/* @var $snippetId string */
/* @var $galleryUrl string */
/* @var $canWrite boolean */
/* @var $isAdmin boolean */
/* @var $images \humhub\modules\gallery\models\Media[] */

use humhub\helpers\Html;

$extraMenus = ($isAdmin) ? '<li><a href="'.$settingsUrl.'"><i class="ti ti-settings"></i> '. Yii::t('GalleryModule.base', 'Settings') .'</a></li>' : '';
$extraMenus .= '<li><a href="'.$galleryUrl.'"><i class="ti ti-circle-arrow-right-filled"></i> '. Yii::t('GalleryModule.base', 'Open Gallery') .'</a></li>';


?>

<div class="panel panel-default" id="space-gallery-snippet">
    <div class="panel-heading">
        <i class="ti ti-photo"></i> <strong><?= Yii::t('GalleryModule.base', 'Gallery') ?></strong>
        <?= \humhub\widgets\PanelMenu::widget(['id' => 'space-gallery-snippet', 'extraMenus' => $extraMenus]); ?>
    </div>
    <div class="panel-body">
        <?php // Thumbnails that open the media viewer of the core ?>
        <div class="gallery-snippet-images">
            <?php foreach ($images as $media) : ?>
                <?= Html::a(
                    Html::img($media->getSquarePreviewImageUrl(), [
                        'alt' => $media->description ?: $media->getFileName(),
                        'loading' => 'lazy',
                    ]),
                    $media->getFileUrl(),
                    [
                        'data-ui-gallery' => 'gallery-snippet',
                        'data-ui-gallery-src' => $media->getDisplayUrl(),
                        'data-pjax-prevent' => true,
                        'title' => $media->description ?: null,
                    ],
                ) ?>
            <?php endforeach; ?>
        </div>
    </div>

</div>
