<?php
/* @var $settingsUrl string */
/* @var $snippetId string */
/* @var $galleryUrl string */
/* @var $canWrite boolean */
/* @var $isAdmin boolean */
/* @var $images \humhub\modules\gallery\models\Media[] */

use humhub\helpers\Html;
    use humhub\widgets\menu\MenuLink;
use humhub\widgets\SidebarCard;

$menu = [];
if ($isAdmin) {
    $menu[] = new MenuLink([
        'label' => Yii::t('GalleryModule.base', 'Settings'),
        'icon' => 'settings',
        'url' => $settingsUrl,
        'sortOrder' => 100,
    ]);
}
$menu[] = new MenuLink([
    'label' => Yii::t('GalleryModule.base', 'Open Gallery'),
    'icon' => 'circle-arrow-right-filled',
    'url' => $galleryUrl,
    'sortOrder' => 200,
]);
?>

<?php SidebarCard::begin([
    'title' => Yii::t('GalleryModule.base', 'Gallery'),
    'menu' => $menu,
    'options' => ['id' => 'space-gallery-snippet'],
]) ?>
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
<?php SidebarCard::end() ?>
