<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_articles_category
 *
 * @copyright   Copyright (C) 2005 - 2014 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

?>
<div id="content-bottom-row" class="row-fluid <?php echo $moduleclass_sfx; ?>">
	<div id="content-bottom">
		<div class="moduletable center  span12">
			<header>
				<h3 class="moduleTitle visible-first visible">
					<span class="item_title_part0 item_title_part_odd item_title_part_first_half item_title_part_first">Você também poderá gostar de:</span> 
					<span class="item_title_part1 item_title_part_even item_title_part_second_half item_title_part_last"></span> 
				</h3>
			</header>

			<div class="mod-newsflash-adv mod-newsflash-adv__center cols-4" id="module_107">
				<div class="row-fluid">

					<?php foreach ($list as $item){ ?>

					<article class="span3 item item_num0 item__module visible-first relacionado_<?php echo $item->id; ?>">

						<figure class="item_img img-intro img-intro__intro">
							<a href="<?php echo $item->link; ?>">
								<span class="lazy_container lazyloaded" style="width: 238px;">

									<?php
										$imagem = json_decode($item->images); 
										$img = $imagem->image_intro;
										if(empty($img)) $img = "images/thumb.jpg";
									?>

									<img src="<?php echo $img; ?>" width="238" height="210" class="BWFilter BWfade" style="position: absolute; top: 800px; left: 0px; display: none; -webkit-filter: grayscale(100%); width: 238px; height: 210px;">

									<span class="lazy_preloader" style="padding-top: 106.06060606061%;"></span>

									<img src="<?php echo $img; ?>" class="lazy" alt="" style="display: block;height: 210px;">
								</span>
							</a>
						</figure>

						<div class="item_content">

							<h4 class="item_title item_title__center visible-first">
								<a href="<?php echo $item->link; ?>"><?php echo $item->title; ?></a>
							</h4>

						</div>

						<div class="clearfix"></div> 

					</article>

					<?php } ?>

				</div>
			</div>
		</div>
	</div>
</div>