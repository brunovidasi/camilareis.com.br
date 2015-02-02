<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_articles_category
 *
 * @copyright   Copyright (C) 2005 - 2014 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;


	/*
		- Módulo de listagem dos destaques da home do site.
		- No joomla, está em "Destaques para a Home"
	*/
?>
	
<?php foreach ($list as $group_name => $group) { ?>
	<?php foreach ($list as $item) { ?>

	<?php //print_r($item); ?>

	<article class="item column-1 visible-first visible <?php echo $moduleclass_sfx; ?>">
		
		<div style="font-size: 28px; margin-bottom: 10px; color: #404040;">#<?php echo strip_tags($item->parent_title); ?></div>
		
		
		<figure class="item_img img-intro img-intro__left">
			<?php
				$imagem = json_decode($item->images);
				$img = $imagem->image_intro;
				if(empty($img)) $img = "images/thumb.jpg";
			?>
			<a href="<?php echo $item->link; ?>">
				<span class="lazy_container lazyloaded" style="width: 198px;">
					<img src="<?php echo $img; ?>" width="198" height="210" class="BWFilter BWfade" style="position: absolute; top: 800px; left: 0px; display: none; -webkit-filter: grayscale(100%); width: 198px; height: 210px;">
					<span class="lazy_preloader" style="padding-top: 106.06060606061%;"></span>
					<img src="<?php echo $img; ?>" class="lazy" alt="<?php echo strip_tags($item->displayCategoryTitle).'-'.$item->id; ?>" style="display: block; height:210px;">
				</span>
			</a>
		</figure>
		
		<header class="item_header">
			<h4 class="item_title visible-first visible">
				<a href="<?php echo $item->link; ?>"><?php echo strip_tags($item->title); ?></a>
			</h4>
		</header>

		<div class="item_introtext">
			<p><?php 
				$texto = str_replace("&nbsp;", "", strip_tags($item->displayIntrotext));
				$texto = preg_replace("/^([\s]+)/", "", $texto); 
				echo trim($texto);
			?></p>
		</div>

		<a class="btn btn-info" href="<?php echo $item->link; ?>"><span>Leia mais</span></a>
	</article>

	<?php } break;?>

<?php } ?>